<?php

namespace App\Services;

use App\Hospede;
use App\Horario;
use Carbon\Carbon;
use RuntimeException;

class CalculoHospedagemService
{
    public function calcular(Hospede $hospedagem)
    {
        return $this->calcularInterno($hospedagem, null);
    }

    /**
     * Calcula o valor devido até o momento da solicitação de pagamento restante,
     * sem registrar checkout nem alterar o estado da hospedagem.
     */
    public function calcularParaPagamentoRestante(
        Hospede $hospedagem,
        ?Carbon $momentoReferencia = null
    ) {
        return $this->calcularInterno(
            $hospedagem,
            ($momentoReferencia ?: Carbon::now('America/Sao_Paulo'))
                ->copy()
                ->setTimezone('America/Sao_Paulo')
        );
    }

    private function calcularInterno(Hospede $hospedagem, ?Carbon $momentoPagamento)
    {
        $timezone = 'America/Sao_Paulo';

        $horarios = Horario::first();

        if (!$horarios) {
            throw new RuntimeException(
                'Os horários de entrada, saída e tolerância não estão configurados.'
            );
        }

        $valorTarifa = (float) $hospedagem->valorTarifaComDesconto();
        $tolerancia = (int) $horarios->tolerancia;

        /*
         * Datas oficiais da reserva.
         *
         * Estas datas determinam a quantidade mínima de
         * diárias contratadas.
         */
        $dataInicio = Carbon::parse(
            $hospedagem->data_inicio,
            $timezone
        )->startOfDay();

        $dataTermino = Carbon::parse(
            $hospedagem->data_termino,
            $timezone
        )->startOfDay();

        /*
         * 05/07 até 07/07 = 2 diárias.
         *
         * Não utiliza checkin_at aqui, porque chegar atrasado
         * não reduz as diárias contratadas.
         */
        /*
         * No checkout antecipado, a data efetiva de saída passa a ser
         * o limite do período cobrado. Sem checkout registrado, continua
         * valendo integralmente o período contratado.
         *
         * Exemplo: reserva de 20 a 25, checkout no dia 24:
         * são 4 diárias (20, 21, 22 e 23), antes de eventuais extras.
         */
        $checkoutAt = $hospedagem->checkout_at
            ? Carbon::parse($hospedagem->checkout_at, $timezone)
            : null;

        $dataInicioCalculo = $dataInicio->copy();
        $dataTerminoCalculo = $dataTermino->copy();
        $checkinAt = $hospedagem->checkin_at
            ? Carbon::parse($hospedagem->checkin_at, $timezone)
            : null;

        /*
         * Quando a hospedagem foi efetivamente encerrada, cobra somente
         * o intervalo entre o check-in e o checkout reais. A chegada após
         * o início contratado não gera cobrança pelos dias não utilizados.
         *
         * Sem checkout registrado, preserva o período contratado, pois
         * a hospedagem ainda está em andamento.
         */
        if ($checkoutAt || $momentoPagamento) {
            if (
                $checkinAt &&
                $checkinAt->copy()->startOfDay()->gt($dataInicioCalculo)
            ) {
                $dataInicioCalculo = $checkinAt->copy()->startOfDay();
            }

            // No pagamento restante, considera o período utilizado até agora.
            // O momento é apenas uma referência de cálculo: checkout_at não é gravado.
            $limitePeriodo = $checkoutAt ?: $momentoPagamento;

            if ($limitePeriodo->copy()->startOfDay()->lt($dataTerminoCalculo)) {
                $dataTerminoCalculo = $limitePeriodo->copy()->startOfDay();
            }
        }

        // Se as datas reais coincidirem ou estiverem inconsistentes,
        // aplica a diária mínima em vez de calcular diferença absoluta.
        if ($dataTerminoCalculo->lte($dataInicioCalculo)) {
            $diariasContratadas = 1;
        } else {
            $diariasContratadas = $dataInicioCalculo->diffInDays($dataTerminoCalculo);
        }

        $extraEntrada = 0;
        $extraSaida = 0;

        $checkinAntecipado = false;
        $checkoutAtrasado = false;

        /*
         * ----------------------------------------------------
         * ENTRADA ANTECIPADA
         * ----------------------------------------------------
         */

        if ($checkinAt) {
            /*
             * Exemplo:
             *
             * Entrada normal: 15:00
             * Tolerância: 2 horas
             * Entrada permitida: a partir das 13:00
             */
            $limiteEntrada = $dataInicio
                ->copy()
                ->setTimeFromTimeString($horarios->entrada)
                ->subHours($tolerancia);

            /*
             * Caso 1:
             * entrou em uma data anterior à data da reserva.
             *
             * Exemplo:
             * reserva começa em 05/07;
             * entrou em 04/07;
             * cobra 1 diária adicional.
             */
            if ($checkinAt->copy()->startOfDay()->lt($dataInicio)) {
                $extraEntrada = $checkinAt
                    ->copy()
                    ->startOfDay()
                    ->diffInDays($dataInicio);

                $checkinAntecipado = true;
            }

            /*
             * Caso 2:
             * entrou no mesmo dia da reserva, mas antes do
             * horário permitido com tolerância.
             *
             * Exemplo:
             * limite de entrada: 13:00;
             * entrou às 10:56;
             * cobra 1 diária adicional.
             */
            elseif (
                $checkinAt->isSameDay($dataInicio) &&
                $checkinAt->lt($limiteEntrada)
            ) {
                $extraEntrada = 1;
                $checkinAntecipado = true;
            }

            /*
             * Caso 3:
             * reserva começou em 05/07 e entrou em 06/07.
             *
             * Isso é chegada atrasada.
             * Não adiciona e não remove diárias.
             */
        }

        /*
         * ----------------------------------------------------
         * SAÍDA ATRASADA
         * ----------------------------------------------------
         */

        /*
         * Quando houver checkout realizado, usa checkout_at.
         * Enquanto a hospedagem estiver aberta, usa o horário atual.
         */
        $momentoFinal = $checkoutAt
            ?: ($momentoPagamento ?: Carbon::now($timezone));

        /*
         * Exemplo:
         *
         * Saída normal: 12:00
         * Tolerância: 2 horas
         * Limite final: 14:00
         */
        /*
         * No checkout real, mantém a regra histórica: a tolerância é
         * calculada sobre a data efetiva de saída.
         *
         * No pagamento restante sem checkout, a referência continua
         * sendo a data final contratada. O momento do pagamento não
         * pode ser interpretado como checkout atrasado.
         */
        $dataReferenciaCheckout = $checkoutAt
            ? $dataTerminoCalculo
            : ($momentoPagamento
                ? $momentoPagamento->copy()->startOfDay()
                : $dataTermino);

        $limiteCheckoutReserva = $dataReferenciaCheckout
            ->copy()
            ->setTimeFromTimeString($horarios->saida)
            ->addHours($tolerancia);

        /*
         * No mesmo dia de entrada e saída, a diária mínima já cobre
         * a utilização. Não acrescentar outra diária por horário.
         */
        $checkoutNoMesmoDiaDoCheckin = $checkinAt
            && $momentoFinal->isSameDay($checkinAt);

        $checkoutAposLimite = ($momentoPagamento && !$checkoutAt)
            ? (
                $momentoFinal->copy()->startOfDay()->gt($dataTermino) ||
                $momentoFinal->gt($limiteCheckoutReserva)
            )
            : $momentoFinal->gt($limiteCheckoutReserva);

        if (!$checkoutNoMesmoDiaDoCheckin && $checkoutAposLimite) {
            $checkoutAtrasado = true;

            /*
             * Conta quantas datas foram ultrapassadas.
             *
             * Saída prevista: 07/07
             * Continua até 08/07 antes das 14h
             * = 1 diária adicional.
             */
            if ($momentoPagamento && !$checkoutAt) {
                // No pagamento restante, a saída após o limite diário gera
                // extra mesmo que ainda esteja dentro do período contratado.
                // Dias posteriores ao término contratado também são acumulados.
                $diaReferencia = $momentoFinal->copy()->startOfDay();
                $diasAposTermino = $diaReferencia->gt($dataTermino)
                    ? $dataTermino->diffInDays($diaReferencia)
                    : 0;

                $extraSaida = $diasAposTermino;
            } else {
                $extraSaida = $dataReferenciaCheckout->diffInDays(
                    $momentoFinal->copy()->startOfDay()
                );
            }

            /*
             * Se também passou das 14h no dia atual,
             * acrescenta mais uma diária.
             *
             * 07/07 às 14:01 = 1 extra
             * 08/07 às 13:00 = 1 extra
             * 08/07 às 14:01 = 2 extras
             */
            // A segunda tolerância é sempre avaliada no dia real
            // em que ocorreu o checkout (ou no dia do pagamento, se
            // ainda não houve checkout).
            $limiteCheckoutDoDia = $momentoFinal
                ->copy()
                ->startOfDay()
                ->setTimeFromTimeString($horarios->saida)
                ->addHours($tolerancia);

            if ($momentoFinal->gt($limiteCheckoutDoDia)) {
                $extraSaida++;
            }
        }

        /*
         * Resultado final.
         */
        $dias = $diariasContratadas + $extraEntrada + $extraSaida;

        $valorTotal = round($valorTarifa * $dias, 2);

        $valorPago = (float) ($hospedagem->valor_pago ?? 0);

        $valorRestante = round($valorTotal - $valorPago, 2);

        if ($valorRestante < 0) {
            $valorRestante = 0;
        }

        $percentualDesconto = $hospedagem->user
            ? (float) $hospedagem->user->percentual_desconto
            : 0;
        $tarifaBruta = $percentualDesconto > 0
            ? round($valorTarifa / (1 - $percentualDesconto / 100), 2)
            : $valorTarifa;

        return [
            'percentual_desconto' => $percentualDesconto,
            'tarifa_bruta' => $tarifaBruta,
            'desconto_diaria' => round($tarifaBruta - $valorTarifa, 2),
            'desconto_total' => round(($tarifaBruta * $dias) - $valorTotal, 2),
            'dias' => $dias,
            'diarias_contratadas' => $diariasContratadas,
            'diarias_extra_entrada' => $extraEntrada,
            'diarias_extra_saida' => $extraSaida,
            'valor_tarifa' => $valorTarifa,
            'valor_total' => $valorTotal,
            'valor_pago' => $valorPago,
            'valor_restante' => $valorRestante,
            'checkin_antecipado' => $checkinAntecipado,
            'checkout_atrasado' => $checkoutAtrasado,
        ];
    }
}