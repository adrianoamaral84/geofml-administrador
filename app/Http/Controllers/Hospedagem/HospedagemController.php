<?php

namespace App\Http\Controllers\Hospedagem;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Crypt;
use Carbon\Carbon;
use App\Http\Controllers\Mail\MailController;
use Illuminate\Support\Facades\DB;


class HospedagemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index(){

    	$consulta = \App\Hospede::where('status', 4)
        ->with('user')->get()->sortBy('user.postograd_id');

    	return view('hospedagem.aguardandoliberacao', compact('consulta'));
    }



    public function distribuicaoGen(){

        session(['link' => url()->current()]);

        $ontem = Carbon::now()->subday(1);
        $ontem = $ontem->format('Y-m-d');
        $umMes = Carbon::now()->addmonths(1)->endOfMonth()->format('Y-m-d');
        
        
        $genAtiva = new \stdClass;    
        $genAtiva = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status 
        WHERE h.status IN (0,7) AND u.postograd_id IN (1,2,3) AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $genReservaPttc = new \stdClass;    
        $genReservaPttc = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status 
        WHERE h.status IN (0,7) AND u.postograd_id IN (27,28,29) AND u.pttc = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        
        
        $genReserva = new \stdClass;    
        $genReserva = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status 
        WHERE h.status IN (0,7) AND u.postograd_id IN (27,28,29) AND u.pttc = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        
        
        $genPensionista = new \stdClass;    
        $genPensionista = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status 
        WHERE h.status IN (0,7) AND u.postograd_id IN (40,41,42) AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        return view('hospedagem.distribuicao.gen', compact('genAtiva', 'genReserva', 'genPensionista', 'genReservaPttc'));

    }
    

    public function distribuicaoOfSup(){

        session(['link' => url()->current()]);

        $ontem = Carbon::now()->subday(1);
        $ontem = $ontem->format('Y-m-d');
        $umMes = Carbon::now()->addmonths(1)->endOfMonth()->format('Y-m-d');
        

        // MILITARES DA ATIVA
        $ofSupAtivaCMS = new \stdClass;    
        $ofSupAtivaCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (4,5,6) AND c.uf_id IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        


        $ofSupAtivaNOCMS = new \stdClass;    
        $ofSupAtivaNOCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (4,5,6) AND c.uf_id NOT IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        


        $ofSupAtivaForcaAerea = new \stdClass;    
        $ofSupAtivaForcaAerea = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (4,5,6) AND g.forca_id = 5 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");

        

        $ofSupAtivaMarinha = new \stdClass;    
        $ofSupAtivaMarinha = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (4,5,6) AND g.forca_id = 4 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        


        // MILITARES DA RESERVA PTTC
        $ofSupReservaPttcCMS = new \stdClass;    
        $ofSupReservaPttcCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (30,31,32) AND u.pttc = 1 AND c.uf_id IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $ofSupReservaPttcNOCMS = new \stdClass;    
        $ofSupReservaPttcNOCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (30,31,32) AND u.pttc = 1 AND c.uf_id NOT IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $ofSupReservaPttcForcaAerea = new \stdClass;    
        $ofSupReservaPttcForcaAerea = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (30,31,32) AND g.forca_id = 5 AND u.pttc = 1 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $ofSupReservaPttcMarinha = new \stdClass;    
        $ofSupReservaPttcMarinha = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (30,31,32) AND g.forca_id = 4 AND u.pttc = 1 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

       
        // MILITARES DA RESERVA
        $ofSupReserva = new \stdClass;    
        $ofSupReserva = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (30,31,32) AND c.uf_id IN (18,23,24) AND u.pttc = 0 AND g.forca_id NOT IN (5,4) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        


        $ofSupReservaNOCMSR1 = new \stdClass;    
        $ofSupReservaNOCMSR1 = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (30,31,32) AND c.uf_id NOT IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        


        $ofSupReservaMARINHAR1 = new \stdClass;    
        $ofSupReservaMARINHAR1 = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (30,31,32) AND g.forca_id = 4 AND u.pttc = 0 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $ofSupReservaFORCAR1 = new \stdClass;    
        $ofSupReservaFORCAR1 = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (30,31,32) AND g.forca_id = 5 AND u.pttc = 0 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        //
        $ofSupPensionista = new \stdClass;    
        $ofSupPensionista = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status 
         LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (43,44,45)  AND c.uf_id IN (18,23,24) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");

        $ofSupPensionistaNOCMS = new \stdClass;    
        $ofSupPensionistaNOCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status 
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (43,44,45) AND c.uf_id NOT IN (18,23,24) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        //PET
        $ofSupAtivaCMSPET = new \stdClass;    
        $ofSupAtivaCMSPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (4,5,6) AND c.uf_id IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $ofSupAtivaNOCMSPET = new \stdClass;    
        $ofSupAtivaNOCMSPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (4,5,6) AND c.uf_id NOT IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $ofSupAtivaForcaAereaPET = new \stdClass;    
        $ofSupAtivaForcaAereaPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (4,5,6) AND g.forca_id = 5 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $ofSupAtivaMarinhaPET = new \stdClass;    
        $ofSupAtivaMarinhaPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (4,5,6) AND g.forca_id = 4 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        
      
        $ofSupReservaPttcCMSPET = new \stdClass;    
        $ofSupReservaPttcCMSPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (30,31,32) AND u.pttc = 1 AND c.uf_id IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $ofSupReservaPttcNOCMSPET = new \stdClass;    
        $ofSupReservaPttcNOCMSPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (30,31,32) AND u.pttc = 1 AND c.uf_id NOT IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $ofSupReservaPttcForcaAereaPET = new \stdClass;    
        $ofSupReservaPttcForcaAereaPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (30,31,32) AND g.forca_id = 5 AND u.pttc = 1 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");

        $ofSupReservaForcaAereaPET = new \stdClass;    
        $ofSupReservaForcaAereaPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (30,31,32) AND g.forca_id = 5 AND u.pttc = 0 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $ofSupReservaPttcMarinhaPET = new \stdClass;    
        $ofSupReservaPttcMarinhaPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (30,31,32) AND g.forca_id = 4 AND u.pttc = 1 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $ofSupReservaPET = new \stdClass;    
        $ofSupReservaPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (30,31,32) AND g.forca_id NOT IN (4,5) AND u.pttc = 0 AND c.uf_id IN (18,23,24) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");

        $ofSupReservaMARINHAPET = new \stdClass;    
        $ofSupReservaMARINHAPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (30,31,32) AND g.forca_id = 4 AND u.pttc = 0 AND c.uf_id IN (18,23,24) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");


        $ofSupReservaMARINHAPETPTTC = new \stdClass;    
        $ofSupReservaMARINHAPETPTTC = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (30,31,32) AND g.forca_id = 4 AND u.pttc = 1 AND c.uf_id IN (18,23,24) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");






        $ofSupReservaPETNOCMS = new \stdClass;    
        $ofSupReservaPETNOCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (30,31,32) AND u.pttc = 0 AND c.uf_id NOT IN (18,23,24) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $ofSupPensionistaPET = new \stdClass;    
        $ofSupPensionistaPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status 
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (43,44,45) AND g.forca_id NOT IN (4,5) AND c.uf_id IN (18,23,24) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");

        $ofSupPensionistaPETNOCMS = new \stdClass;    
        $ofSupPensionistaPETNOCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (43,44,45) AND c.uf_id NOT IN (18,23,24) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        




        return view('hospedagem.distribuicao.gen_of_sup', compact('ofSupReservaFORCAR1','ofSupReservaMARINHAR1','ofSupReservaNOCMSR1','ofSupReserva', 'ofSupPensionista', 'ofSupAtivaCMS', 'ofSupAtivaNOCMS', 'ofSupReservaPttcCMS', 'ofSupReservaPttcNOCMS', 'ofSupAtivaMarinha', 'ofSupAtivaForcaAerea', 'ofSupReservaPttcForcaAerea', 'ofSupReservaPttcMarinha', 'ofSupAtivaCMSPET', 'ofSupAtivaNOCMSPET', 'ofSupAtivaForcaAereaPET', 'ofSupAtivaMarinhaPET', 'ofSupReservaPttcCMSPET', 'ofSupReservaPttcNOCMSPET', 'ofSupReservaPttcForcaAereaPET', 'ofSupReservaPttcMarinhaPET', 'ofSupReservaPET', 'ofSupPensionistaPET', 'ofSupReservaPETNOCMS', 'ofSupPensionistaPETNOCMS', 'ofSupReservaMARINHAPET', 'ofSupReservaMARINHAPETPTTC', 'ofSupReservaForcaAereaPET', 'ofSupPensionistaNOCMS'));

    }
    public function distribuicaoCapTen(){

        session(['link' => url()->current()]);

        $ontem = Carbon::now()->subday(1);
        $ontem = $ontem->format('Y-m-d');
        $umMes = Carbon::now()->addmonths(1)->endOfMonth()->format('Y-m-d');
        


        // MILITARES ATIVA
        $tenCapCMS = new \stdClass;    
        $tenCapCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (7,8,9,10) AND c.uf_id IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $tenCapNOCMS = new \stdClass;    
        $tenCapNOCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (7,8,9,10) AND c.uf_id NOT IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $tenCapForcaAerea = new \stdClass;    
        $tenCapForcaAerea = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (7,8,9,10) AND g.forca_id = 5 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $tenCapMarinha = new \stdClass;    
        $tenCapMarinha = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (7,8,9,10) AND g.forca_id = 4 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        // MILITARES PTTC
        $tenCapPttcCMS = new \stdClass;    
        $tenCapPttcCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (33,34,35) AND c.uf_id IN (18,23,24) AND u.pttc = 1 AND g.forca_id NOT IN (4,5) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        


        $tenCapPttcNOCMS = new \stdClass;    
        $tenCapPttcNOCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (33,34,35) AND c.uf_id NOT IN (18,23,24) AND u.pttc = 1 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $tenCapReservaForcaAereaPTTC = new \stdClass;    
        $tenCapReservaForcaAereaPTTC = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (33,34,35) AND g.forca_id = 5 AND u.pttc = 1 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $tenCapReservaMarinhaPTTC = new \stdClass;    
        $tenCapReservaMarinhaPTTC = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (33,34,35) AND g.forca_id = 4 AND u.pttc = 1 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        


        // MILITARES DA RESERVA
        $tenCapReserva = new \stdClass;    
        $tenCapReserva = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (33,34,35) AND c.uf_id IN (18,23,24) AND u.pttc = 0 AND g.forca_id NOT IN (5,4) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");


        
        $tenCapReservaNOCMSR1 = new \stdClass;    
        $tenCapReservaNOCMSR1 = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (33,34,35) AND u.pttc = 0 AND c.uf_id NOT IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        
       
        $tenCapReservaFORCAAEREAR1 = new \stdClass;    
        $tenCapReservaFORCAAEREAR1 = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (33,34,35) AND g.forca_id = 5 AND u.pttc = 0 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $tenCapReservaMARINHAR1 = new \stdClass;    
        $tenCapReservaMARINHAR1 = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (33,34,35) AND g.forca_id = 4 AND u.pttc = 0 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        
        // SERVIDOR CIVIL
        $ServidorCivilNS = new \stdClass;    
        $ServidorCivilNS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status 
        WHERE h.status IN (0,7) AND u.postograd_id IN (54,57) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");

        $tenCapPensionista = new \stdClass;    
        $tenCapPensionista = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status 
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (46,47,48,49) AND h.pet = 0 AND c.uf_id IN (18,23,24) AND g.forca_id NOT IN (5,4) AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");

        $tenCapPensionistaNOCMS = new \stdClass;    
        $tenCapPensionistaNOCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status 
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (46,47,48,49) AND h.pet = 0 AND c.uf_id NOT IN (18,23,24) AND g.forca_id NOT IN (5,4) AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        
        // PET
        $tenCapCMSPET = new \stdClass;    
        $tenCapCMSPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (7,8,9,10) AND c.uf_id IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        
        
        $tenCapNOCMSPET = new \stdClass;    
        $tenCapNOCMSPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (7,8,9,10) AND c.uf_id NOT IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $tenCapForcaAereaPET = new \stdClass;    
        $tenCapForcaAereaPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (7,8,9,10) AND g.forca_id = 5 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $tenCapMarinhaPET = new \stdClass;    
        $tenCapMarinhaPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (7,8,9,10) AND g.forca_id = 4 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        //dd($tenCapMarinhaPET);

        $tenCapPttcCMSPET = new \stdClass;    
        $tenCapPttcCMSPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (33,34,35) AND c.uf_id IN (18,23,24) AND u.pttc = 1 AND g.forca_id NOT IN (4,5) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $tenCapPttcNOCMSPET = new \stdClass;    
        $tenCapPttcNOCMSPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (33,34,35) AND c.uf_id NOT IN (18,23,24) AND u.pttc = 1 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        
        $tenCapReservaForcaAereaPTTCPET = new \stdClass;    
        $tenCapReservaForcaAereaPTTCPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (33,34,35) AND g.forca_id = 5 AND u.pttc = 1 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $tenCapReservaMarinhaPTTCPET = new \stdClass;    
        $tenCapReservaMarinhaPTTCPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (33,34,35) AND g.forca_id = 4 AND u.pttc = 1 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");


        $tenCapReservaPET = new \stdClass;    
        $tenCapReservaPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (33,34,35) AND u.pttc = 0 AND c.uf_id IN (18,23,24) AND g.forca_id NOT IN (5,4) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");


        $tenCapReservaPETNOCMS = new \stdClass;    
        $tenCapReservaPETNOCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (33,34,35) AND u.pttc = 0 AND c.uf_id NOT IN (18,23,24) AND g.forca_id NOT IN (5,4) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");

       
        $tenCapReservaFORCAPET = new \stdClass;    
        $tenCapReservaFORCAPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (33,34,35) AND g.forca_id IN (5) AND u.pttc = 0 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");


        $tenCapReservaMARINHAPET = new \stdClass;    
        $tenCapReservaMARINHAPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (33,34,35) AND g.forca_id IN (4) AND u.pttc = 0 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");

        //dd($tenCapReservaFORCAPET);
    
   
        $ServidorCivilNSPET = new \stdClass;    
        $ServidorCivilNSPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status 
        WHERE h.status IN (0,7) AND u.postograd_id IN (54,57) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $tenCapPensionistaPET = new \stdClass;    
        $tenCapPensionistaPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status 
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (46,47,48,49) AND h.pet = 1 AND g.forca_id NOT IN (5,4) AND c.uf_id IN (18,23,24) AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        
        /*
        $tenCapMarinhaPET = new \stdClass;    
        $tenCapMarinhaPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (46,47,48,49) AND g.forca_id = 4 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        dd($tenCapMarinhaPET);
        */
        
        $tenCapPensionistaPETNOCMS = new \stdClass;    
        $tenCapPensionistaPETNOCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status 
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (46,47,48,49) AND h.pet = 1 AND c.uf_id NOT IN (18,23,24) AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        


        return view('hospedagem.distribuicao.cap_ten', compact('tenCapReservaMARINHAR1','tenCapReservaFORCAAEREAR1','tenCapReservaNOCMSR1','tenCapCMS', 'tenCapNOCMS', 'tenCapPttcCMS', 'tenCapPttcNOCMS', 'tenCapReserva', 'tenCapPensionista', 'ServidorCivilNS', 'tenCapForcaAerea', 'tenCapMarinha','tenCapReservaMarinhaPTTC', 'tenCapReservaForcaAereaPTTC', 'tenCapCMSPET', 'tenCapNOCMSPET', 'tenCapForcaAereaPET', 'tenCapMarinhaPET', 'tenCapPttcCMSPET', 'tenCapPttcNOCMSPET', 'tenCapReservaForcaAereaPTTCPET', 'tenCapReservaMarinhaPTTCPET', 'tenCapReservaPET', 'tenCapReservaFORCAPET', 'ServidorCivilNSPET', 'tenCapPensionistaPET', 'tenCapReservaPETNOCMS', 'tenCapPensionistaPETNOCMS', 'tenCapPensionistaNOCMS', 'tenCapReservaMARINHAPET'));


    }



    public function distribuicaoSubSgt(){

        session(['link' => url()->current()]);
               
        $ontem = Carbon::now()->subday(1);
        $ontem = $ontem->format('Y-m-d');
        $umMes = Carbon::now()->addmonths(1)->endOfMonth()->format('Y-m-d');
        

        // MILITARES ATIVA
        $StSgtAtivaCMS = new \stdClass;    
        $StSgtAtivaCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (11,24,25,26) AND c.uf_id IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
     
        $StSgtAtivaNOCMS = new \stdClass;    
        $StSgtAtivaNOCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (11,24,25,26) AND c.uf_id NOT IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");

        $StSgtAtivaCMSFORCAAEREA = new \stdClass;    
        $StSgtAtivaCMSFORCAAEREA = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (11,24,25,26) AND g.forca_id = 5 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");


        $StSgtAtivaMarinha = new \stdClass;    
        $StSgtAtivaMarinha = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (11,24,25,26) AND g.forca_id = 4 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
       

        // MILITARES DA RESERVA PTTC
        $StSgtReservaPttcCMS = new \stdClass;    
        $StSgtReservaPttcCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (36,37,38,39) AND c.uf_id IN (18,23,24) AND u.pttc = 1 AND g.forca_id = 3 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $StSgtReservaPttcNOCMS = new \stdClass;    
        $StSgtReservaPttcNOCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (36,37,38,39) AND c.uf_id NOT IN (18,23,24) AND u.pttc = 1 AND g.forca_id = 3 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        


        $StSgtReservaPttcFORCAAEREA = new \stdClass;    
        $StSgtReservaPttcFORCAAEREA = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (36,37,38,39) AND u.pttc = 1 AND g.forca_id = 5 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $StSgtReservaPttcMARINHA = new \stdClass;    
        $StSgtReservaPttcMARINHA = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (36,37,38,39) AND u.pttc = 1 AND g.forca_id = 4 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");


       
        $StSgtReservaPttc = new \stdClass;    
        $StSgtReservaPttc = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status 
        WHERE h.status IN (0,7) AND u.postograd_id IN (36,37,38,39) AND u.pttc = 1 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        
        // MILITARES DA RESERVA 
        $StSgtReserva = new \stdClass;    
        $StSgtReserva = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (36,37,38,39) AND c.uf_id IN (18,23,24) AND g.forca_id NOT IN (4,5) AND u.pttc = 0 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");


        $StSgtReservaNOCMSR1 = new \stdClass;    
        $StSgtReservaNOCMSR1 = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (36,37,38,39) AND u.pttc = 0 AND c.uf_id NOT IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $StSgtReservaFORCAAEREAR1 = new \stdClass;    
        $StSgtReservaFORCAAEREAR1 = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (36,37,38,39) AND g.forca_id = 5 AND u.pttc = 0 AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $StSgtReservaMARINHAR1 = new \stdClass;    
        $StSgtReservaMARINHAR1 = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (36,37,38,39) AND g.forca_id = 4 AND h.pet = 0 AND u.pttc = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
      
        
        // SERVIDOR CIVIL
        $ServidorCivilNM = new \stdClass;    
        $ServidorCivilNM = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status 
        WHERE h.status IN (0,7) AND u.postograd_id IN (55,58) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        // PENSONISTAS
        $PensionistaSTSgt = new \stdClass;    
        $PensionistaSTSgt = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h

        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status 
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (50,51,52,53)  AND c.uf_id IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");

        
        $PensionistaSTSgtNOMCS = new \stdClass;    
        $PensionistaSTSgtNOMCS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (50,51,52,53) AND c.uf_id NOT IN (18,23,24) AND h.pet = 0 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");

        //dd($PensionistaSTSgt);

        // PET
        $StSgtAtivaCMSPET = new \stdClass;    
        $StSgtAtivaCMSPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (11,24,25,26) AND c.uf_id IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $StSgtAtivaNOCMSPET = new \stdClass;    
        $StSgtAtivaNOCMSPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (11,24,25,26) AND c.uf_id NOT IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");



        $StSgtReservaPETCMS = new \stdClass;    
        $StSgtReservaPETCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (36,37,38,39) AND c.uf_id IN (18,23,24) AND g.forca_id NOT IN (4,5) AND u.pttc = 0 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");


        $StSgtReservaPETNOCMS = new \stdClass;    
        $StSgtReservaPETNOCMS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (36,37,38,39) AND c.uf_id NOT IN (18,23,24) AND g.forca_id NOT IN (4,5) AND u.pttc = 0 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");















        $StSgtReservaR1CMSPET = new \stdClass;    
        $StSgtReservaR1CMSPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (11,24,25,26) AND c.uf_id NOT IN (18,23,24) AND g.forca_id NOT IN (4,5) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
                

        $StSgtAtivaCMSFORCAAEREAPET = new \stdClass;    
        $StSgtAtivaCMSFORCAAEREAPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (11,24,25,26) AND g.forca_id = 5 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");



        $StSgtAtivaNOCMSMARINHAPET = new \stdClass;    
        $StSgtAtivaNOCMSMARINHAPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (11,24,25,26) AND c.uf_id NOT IN (18,23,24) AND g.forca_id = 4 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");

        

        $StSgtAtivaMarinhaPET = new \stdClass;    
        $StSgtAtivaMarinhaPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (11,24,25,26) AND g.forca_id = 4 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $StSgtReservaPttcCMSPET = new \stdClass;    
        $StSgtReservaPttcCMSPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (36,37,38,39) AND c.uf_id IN (18,23,24) AND u.pttc = 1 AND g.forca_id = 3 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $StSgtReservaPttcNOCMSPET = new \stdClass;    
        $StSgtReservaPttcNOCMSPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND u.postograd_id IN (36,37,38,39) AND c.uf_id NOT IN (18,23,24) AND u.pttc = 1 AND g.forca_id = 3 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");

        
        $StSgtReservaPttcFORCAAEREAPET = new \stdClass;    
        $StSgtReservaPttcFORCAAEREAPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (36,37,38,39) AND u.pttc = 1 AND g.forca_id = 5 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $StSgtReservaPttcMARINHAPET = new \stdClass;    
        $StSgtReservaPttcMARINHAPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (36,37,38,39) AND u.pttc = 1 AND g.forca_id = 4 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");


        $StSgtReservaMarinhaPET = new \stdClass;    
        $StSgtReservaMarinhaPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (36,37,38,39) AND u.pttc = 0 AND g.forca_id = 4 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $StSgtReservaForcaPET = new \stdClass;    
        $StSgtReservaForcaPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (36,37,38,39) AND u.pttc = 0 AND g.forca_id = 5 AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");

        $ServidorCivilNMPET = new \stdClass;    
        $ServidorCivilNMPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status 
        WHERE h.status IN (0,7) AND u.postograd_id IN (55,58) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        $PensionistaSTSgtPET = new \stdClass;    
        $PensionistaSTSgtPET = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        

        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 

        WHERE h.status IN (0,7) AND u.postograd_id IN (50,51,52,53) AND c.uf_id IN (18,23,24) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");


        $PensionistaSTSgtPETNOMCS = new \stdClass;    
        $PensionistaSTSgtPETNOMCS = DB::select("SELECT h.*, u.name, p.sigla, t.descricao, s.status FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        left JOIN tipoundhab t ON t.id = h.tipo_und_id
        left JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id 
        WHERE h.status IN (0,7) AND u.postograd_id IN (50,51,52,53) AND c.uf_id NOT IN (18,23,24) AND h.pet = 1 AND h.tipo_und_id NOT IN (11,12) AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

        //dd($PensionistaSTSgt);

       




        $anoAtual = Carbon::now();
        $proximoAno = Carbon::now()->addYears(1);
        $anoAtual = $anoAtual->year;
        $proximoAno = $proximoAno->year;
               
        return view('hospedagem.distribuicao.sub_sgt', compact('StSgtReservaMARINHAR1','StSgtReservaFORCAAEREAR1','StSgtReservaNOCMSR1','StSgtAtivaCMS', 'StSgtAtivaNOCMS', 'StSgtAtivaCMSFORCAAEREA', 'StSgtReservaPttcCMS', 'StSgtReservaPttcNOCMS', 'StSgtReserva', 'ServidorCivilNM', 'PensionistaSTSgt', 'StSgtReservaPttcFORCAAEREA', 'StSgtReservaPttcMARINHA', 'StSgtAtivaMarinha', 'StSgtAtivaCMSPET', 'StSgtAtivaNOCMSPET', 'StSgtAtivaCMSFORCAAEREAPET', 'StSgtAtivaMarinhaPET', 'StSgtReservaPttcCMSPET', 'StSgtReservaPttcNOCMSPET', 'StSgtReservaPttcFORCAAEREAPET', 'StSgtReservaPttcMARINHAPET', 'StSgtReservaMarinhaPET', 'StSgtReservaForcaPET', 'ServidorCivilNMPET', 'PensionistaSTSgtPET', 'anoAtual', 'proximoAno', 'StSgtAtivaNOCMSMARINHAPET', 'StSgtReservaPETCMS', 'StSgtReservaPETNOCMS', 'PensionistaSTSgtPETNOMCS', 'PensionistaSTSgtNOMCS'));

    }

    public function distribuicaoMotorhomeCamping(){

        session(['link' => url()->current()]);

        $ontem = Carbon::now()->subday(1);
        $ontem = $ontem->format('Y-m-d');
        $umMes = Carbon::now()->addmonths(1)->endOfMonth()->format('Y-m-d');
        

        $Motorhome = new \stdClass;    
        $Motorhome = DB::select("SELECT h.*, u.name, p.sigla, t.id as ID_TUH, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND t.id  = 12 AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        
        return view('hospedagem.distribuicao.motorhomecamping', compact('Motorhome'));

    }

    public function distribuicaoCamping(){

        session(['link' => url()->current()]);

        $ontem = Carbon::now()->subday(1);
        $ontem = $ontem->format('Y-m-d');
        $umMes = Carbon::now()->addmonths(1)->endOfMonth()->format('Y-m-d');
        
        

        $Camping = new \stdClass;    
        $Camping = DB::select("SELECT h.*, u.name, p.sigla, t.id as ID_TUH, t.descricao, s.status, g.forca_id, g.id as ID_OM, g.cidade_id, f.id as ID_UF, g.sigla as FORCA  FROM hospedagem h 
        INNER JOIN user u ON u.id = h.user_id 
        LEFT JOIN tipoundhab t ON t.id = h.tipo_und_id
        LEFT JOIN posto_graduacao p ON p.id = u.postograd_id
        LEFT JOIN status_hospedagem s ON s.id = h.status
        LEFT JOIN gerenciar_oms g ON g.id = u.om_id
        LEFT JOIN cidade c ON c.id = g.cidade_id
        LEFT JOIN uf f ON f.id = c.uf_id
        WHERE h.status IN (0,7) AND t.id  = 11 AND h.data_inicio >= '$ontem' AND h.data_inicio <= '$umMes'
        ORDER BY u.postograd_id, u.dtUltPromo ASC");
        

       

        return view('hospedagem.distribuicao.camping', compact('Camping'));
 

    }



    public function aguardando_liberacao(){

        $consulta = \App\Hospede::where('status', 4)
         ->with('user')->get()->sortBy('user.postograd_id');
     

        return view('hospedagem.aguardandoliberacao', compact('consulta'));
    }
/////////////////////////////////////////////////////////////////////////////////////
















public function dividirInscricaoForm($id)
{
    if (
        !auth()->user()->hasRole('administrador_geral') &&
        !auth()->user()->hasRole('auxiliar_administrador_geral')
    ) {
        abort(403);
    }

    try {
        $hospedagemId = Crypt::decrypt($id);
    } catch (\Throwable $e) {
        abort(404);
    }

    $hospedagem = \App\Hospede::with(['user', 'tipouh'])
        ->findOrFail($hospedagemId);

    if (
        !is_null($hospedagem->und_habitacionais_id) ||
        !in_array((int) $hospedagem->status, [0, 7], true)
    ) {
        \Session::flash('message', [
            'msg' => 'Somente inscrições ainda não distribuídas podem ser divididas.',
            'class' => 'danger',
        ]);

        return redirect()->route(
            'hospedagem.verdados',
            ['id' => Crypt::encrypt($hospedagem->id)]
        );
    }

    $grupoTarifaIds = \App\GrupoTarifaPostoGraduacao::where(
            'posto_id',
            $hospedagem->user->postograd_id
        )
        ->pluck('grupotarifa_id')
        ->unique()
        ->values();

    $tiposPermitidosIds = \App\GrupoTarifa::whereIn(
            'id',
            $grupoTarifaIds
        )
        ->pluck('unidade_habitacional_id')
        ->unique()
        ->values();

    $capacidades = \App\UnidadeHabitacional::select(
            'tipo_und_hab_id',
            DB::raw('MAX(CAST(capacidade_ocupacao AS UNSIGNED)) AS capacidade_maxima')
        )
        ->whereIn('tipo_und_hab_id', $tiposPermitidosIds)
        ->whereNotNull('capacidade_ocupacao')
        ->groupBy('tipo_und_hab_id')
        ->pluck('capacidade_maxima', 'tipo_und_hab_id');

    $tipos = \App\TipoUndHab::whereIn('id', $tiposPermitidosIds)
        ->orderBy('descricao')
        ->get()
        ->map(function ($tipo) use ($capacidades) {
            $tipo->capacidade_maxima = (int) $capacidades->get($tipo->id, 0);
            return $tipo;
        })
        ->filter(function ($tipo) {
            return $tipo->capacidade_maxima > 0;
        })
        ->values();

    $capacidadeOriginal = (int) $capacidades->get(
        $hospedagem->tipo_und_id,
        0
    );

    return view('hospedagem.dividir_inscricao', compact(
        'hospedagem',
        'tipos',
        'capacidadeOriginal'
    ));
}

public function dividirInscricao(Request $request, $id)
{
    if (
        !auth()->user()->hasRole('administrador_geral') &&
        !auth()->user()->hasRole('auxiliar_administrador_geral')
    ) {
        abort(403);
    }

    try {
        $hospedagemId = Crypt::decrypt($id);
    } catch (\Throwable $e) {
        abort(404);
    }

    $validated = $request->validate([
        'adultos_original' => 'required|integer|min:0',
        'criancas_original' => 'required|integer|min:0',
        'tipo_espelho_id' => 'required|integer',
        'confirmacao_usuario' => 'accepted',
        'observacao_auditoria' => 'nullable|string|max:1000',
    ], [
        'confirmacao_usuario.accepted' =>
            'Confirme que o ajuste foi realizado após contato com o usuário.',
    ]);

    try {
        DB::beginTransaction();

        $hospedagem = \App\Hospede::with('user')
            ->where('id', $hospedagemId)
            ->lockForUpdate()
            ->firstOrFail();

        if (
            !is_null($hospedagem->und_habitacionais_id) ||
            !in_array((int) $hospedagem->status, [0, 7], true)
        ) {
            throw new \RuntimeException(
                'Somente inscrições ainda não distribuídas podem ser divididas.'
            );
        }

        $adultosAtuais = (int) $hospedagem->adulto;
        $criancasAtuais = (int) $hospedagem->crianca;

        $adultosOriginal = (int) $validated['adultos_original'];
        $criancasOriginal = (int) $validated['criancas_original'];

        if (
            $adultosOriginal > $adultosAtuais ||
            $criancasOriginal > $criancasAtuais
        ) {
            throw new \RuntimeException(
                'A quantidade mantida na inscrição original não pode ser maior que a quantidade atual.'
            );
        }

        $adultosEspelho = $adultosAtuais - $adultosOriginal;
        $criancasEspelho = $criancasAtuais - $criancasOriginal;

        $totalOriginal = $adultosOriginal + $criancasOriginal;
        $totalEspelho = $adultosEspelho + $criancasEspelho;

        if ($totalOriginal < 1 || $totalEspelho < 1) {
            throw new \RuntimeException(
                'A divisão deve deixar pelo menos uma pessoa em cada inscrição.'
            );
        }

        $capacidadeOriginalRegistro = DB::table('unidades_habitacionais')
            ->selectRaw('MAX(CAST(capacidade_ocupacao AS UNSIGNED)) AS capacidade_maxima')
            ->where('tipo_und_hab_id', (int) $hospedagem->tipo_und_id)
            ->first();

        $capacidadeOriginal = $capacidadeOriginalRegistro
            ? (int) $capacidadeOriginalRegistro->capacidade_maxima
            : 0;

        if ($capacidadeOriginal <= 0 || $adultosOriginal > $capacidadeOriginal || $totalOriginal > $capacidadeOriginal + min($criancasOriginal, 2)) {
            throw new \RuntimeException(
                'A quantidade mantida na inscrição original excede a capacidade da UH atual.'
            );
        }

        $tipoEspelhoId = (int) $validated['tipo_espelho_id'];

        $grupoTarifaIds = \App\GrupoTarifaPostoGraduacao::where(
                'posto_id',
                $hospedagem->user->postograd_id
            )
            ->pluck('grupotarifa_id')
            ->unique()
            ->values();

        $tipoPermitido = \App\GrupoTarifa::whereIn('id', $grupoTarifaIds)
            ->where('unidade_habitacional_id', $tipoEspelhoId)
            ->exists();

        if (!$tipoPermitido) {
            throw new \RuntimeException(
                'O tipo de UH escolhido para a inscrição espelho não é permitido para o posto/graduação do usuário.'
            );
        }

        $capacidadeEspelhoRegistro = DB::table('unidades_habitacionais')
            ->selectRaw('MAX(CAST(capacidade_ocupacao AS UNSIGNED)) AS capacidade_maxima')
            ->where('tipo_und_hab_id', $tipoEspelhoId)
            ->first();

        $capacidadeEspelho = $capacidadeEspelhoRegistro
            ? (int) $capacidadeEspelhoRegistro->capacidade_maxima
            : 0;

        if ($capacidadeEspelho <= 0 || $adultosEspelho > $capacidadeEspelho || $totalEspelho > $capacidadeEspelho + min($criancasEspelho, 2)) {
            throw new \RuntimeException(
                'A quantidade destinada à inscrição espelho excede a capacidade da UH escolhida.'
            );
        }

        $valoresEspelho = $this->calcularValoresTipoInscricao(
            $hospedagem,
            $tipoEspelhoId,
            $grupoTarifaIds
        );

        $hospedagem->adulto = $adultosOriginal;
        $hospedagem->crianca = $criancasOriginal;
        $hospedagem->save();

        $espelho = $hospedagem->replicate();
        $espelho->hospedagem_origem_id = $hospedagem->id;
        $espelho->tipo_und_id = $tipoEspelhoId;
        $espelho->adulto = $adultosEspelho;
        $espelho->crianca = $criancasEspelho;
        $espelho->und_habitacionais_id = null;
        $espelho->status = 0;
        $espelho->valor = $valoresEspelho['valor'];
        $espelho->valortarifa = $valoresEspelho['valortarifa'];
        $espelho->qntdiarias = $valoresEspelho['qntdiarias'];

        if (array_key_exists('valor_pago', $espelho->getAttributes())) {
            $espelho->valor_pago = 0;
        }

        if (array_key_exists('valor_restante', $espelho->getAttributes())) {
            $espelho->valor_restante = $valoresEspelho['valor'];
        }

        if (array_key_exists('situacao_pgto_id', $espelho->getAttributes())) {
            $espelho->situacao_pgto_id = null;
        }

        if (array_key_exists('checkin', $espelho->getAttributes())) {
            $espelho->checkin = null;
        }

        if (array_key_exists('checkout', $espelho->getAttributes())) {
            $espelho->checkout = null;
        }

        if (array_key_exists('checkin_at', $espelho->getAttributes())) {
            $espelho->checkin_at = null;
        }

        if (array_key_exists('checkout_at', $espelho->getAttributes())) {
            $espelho->checkout_at = null;
        }

        if (array_key_exists('checkout_user_id', $espelho->getAttributes())) {
            $espelho->checkout_user_id = null;
        }

        $espelho->save();

        $administradorNome = auth()->user()->name ?? 'Administrador';

        $detalhes = [
            'mensagem' =>
                'Inscrição dividida por ' .
                $administradorNome .
                ' em ' .
                Carbon::now('America/Sao_Paulo')->format('d/m/Y H:i') .
                ' após confirmação do usuário.',
            'administrador_nome' => $administradorNome,
            'antes' => [
                'adultos' => $adultosAtuais,
                'criancas' => $criancasAtuais,
                'tipo_uh_id' => (int) $hospedagem->tipo_und_id,
            ],
            'original_apos_divisao' => [
                'adultos' => $adultosOriginal,
                'criancas' => $criancasOriginal,
                'capacidade' => $capacidadeOriginal,
            ],
            'espelho' => [
                'id' => $espelho->id,
                'adultos' => $adultosEspelho,
                'criancas' => $criancasEspelho,
                'tipo_uh_id' => $tipoEspelhoId,
                'capacidade' => $capacidadeEspelho,
            ],
            'observacao' => $validated['observacao_auditoria'] ?? null,
        ];

        DB::table('hospedagem_auditoria')->insert([
            'hospedagem_id' => $hospedagem->id,
            'hospedagem_espelho_id' => $espelho->id,
            'administrador_id' => auth()->id(),
            'acao' => 'dividir_inscricao',
            'detalhes' => json_encode(
                $detalhes,
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            ),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::commit();

        \Session::flash('message', [
            'msg' =>
                'Inscrição dividida com sucesso. Inscrição espelho #' .
                $espelho->id .
                ' criada para o mesmo usuário.',
            'class' => 'success',
        ]);

        return redirect()->route(
            'hospedagem.verdados',
            Crypt::encrypt($hospedagem->id)
        );
    } catch (\Throwable $e) {
        DB::rollBack();

        report($e);

        return redirect()
            ->back()
            ->withInput()
            ->withErrors([
                'divisao' => $e instanceof \RuntimeException
                    ? $e->getMessage()
                    : 'Não foi possível dividir a inscrição. Tente novamente.',
            ]);
    }
}

private function calcularValoresTipoInscricao(
    \App\Hospede $hospedagem,
    int $tipoId,
    $grupoTarifaIds
): array {
    $tarifa = \App\Tarifas::where('tipoundhab_id', $tipoId)
        ->whereIn('grupo_destinacao_id', $grupoTarifaIds)
        ->first();

    if (!$tarifa) {
        throw new \RuntimeException(
            'Tarifa não cadastrada para a UH escolhida e o grupo do usuário.'
        );
    }

    $inicio = Carbon::parse($hospedagem->data_inicio)->startOfDay();
    $fim = Carbon::parse($hospedagem->data_termino)->startOfDay();

    $qntDiarias = $inicio->diffInDays($fim);

    if ($qntDiarias < 1) {
        $qntDiarias = 1;
    }

    $temporadas = \App\Temporada::whereDate(
            'data_inicio',
            '<',
            $fim->format('Y-m-d')
        )
        ->whereDate(
            'data_termino',
            '>=',
            $inicio->format('Y-m-d')
        )
        ->get();

    $diasAlta = 0;
    $diasBaixa = 0;

    for ($data = $inicio->copy(); $data->lt($fim); $data->addDay()) {
        $temporada = $temporadas->first(function ($item) use ($data) {
            return $data->between(
                Carbon::parse($item->data_inicio)->startOfDay(),
                Carbon::parse($item->data_termino)->endOfDay()
            );
        });

        if (!$temporada) {
            throw new \RuntimeException(
                'Não existe temporada cadastrada para todo o período da inscrição.'
            );
        }

        if ((int) $temporada->tipo_temporada_id === 1) {
            $diasAlta++;
        } elseif ((int) $temporada->tipo_temporada_id === 2) {
            $diasBaixa++;
        } else {
            throw new \RuntimeException(
                'Existe uma temporada com tipo inválido no período da inscrição.'
            );
        }
    }

    $valorAlta = round((float) $tarifa->valor, 2);
    $valorBaixa = round((float) $tarifa->valor_baixa, 2);

    $totalBruto = round(
        ($diasAlta * $valorAlta) +
        ($diasBaixa * $valorBaixa),
        2
    );

    $totalLiquido = round(
        (float) $hospedagem->user->aplicarDesconto($totalBruto),
        2
    );

    if ($diasAlta > 0 && $diasBaixa === 0) {
        $valorReferencia = $hospedagem->user->aplicarDesconto($valorAlta);
    } elseif ($diasBaixa > 0 && $diasAlta === 0) {
        $valorReferencia = $hospedagem->user->aplicarDesconto($valorBaixa);
    } else {
        $valorReferencia = $hospedagem->user->aplicarDesconto($valorAlta);
    }

    return [
        'valor' => $totalLiquido,
        'valortarifa' => round((float) $valorReferencia, 2),
        'qntdiarias' => $qntDiarias,
    ];
}


public function liberar(Request $request)
{
    date_default_timezone_set('America/Sao_Paulo');

    /*
     * ---------------------------------------------------------
     * 1. VALIDAÇÃO DOS CAMPOS
     * ---------------------------------------------------------
     */
    $customMessages = [
        'id1.required' => 'Pedido não informado.',
        'id1.integer' => 'Pedido inválido.',

        'final1.required' => 'A data de saída é obrigatória.',
        'peridoinicial1.required' => 'A data de entrada é obrigatória.',

        'unidadeshabitacionais.required' =>
            'Selecione uma unidade habitacional.',

        'unidadeshabitacionais.integer' =>
            'Unidade habitacional inválida.',

        'posto_id.required' =>
            'Posto/graduação não informado.',

        'posto_id.integer' =>
            'Posto/graduação inválido.',
    ];

    $validatedData = $request->validate([
        'id1' => 'required|integer',
        'final1' => 'required',
        'peridoinicial1' => 'required',
        'unidadeshabitacionais' => 'required|integer',
        'posto_id' => 'required|integer',
    ], $customMessages);

    /*
     * ---------------------------------------------------------
     * 2. CONVERSÃO DAS DATAS
     * ---------------------------------------------------------
     *
     * As datas chegam da tela no formato:
     *
     * DD-MM-AAAA
     *
     * Exemplo:
     *
     * 05-08-2026
     */
    try {
        $dataInicio = Carbon::createFromFormat(
            'd-m-Y',
            $validatedData['peridoinicial1']
        )->startOfDay();

        $dataTermino = Carbon::createFromFormat(
            'd-m-Y',
            $validatedData['final1']
        )->startOfDay();
    } catch (\Exception $e) {
        return redirect()
            ->back()
            ->withInput()
            ->withErrors([
                'peridoinicial1' =>
                    'Informe as datas no formato dia-mês-ano.',
            ]);
    }

    /*
     * A saída precisa ocorrer depois da entrada.
     */
    if ($dataTermino->lessThanOrEqualTo($dataInicio)) {
        return redirect()
            ->back()
            ->withInput()
            ->withErrors([
                'final1' =>
                    'A data de saída deve ser posterior à data de entrada.',
            ]);
    }

    /*
     * ---------------------------------------------------------
     * 3. RECUPERA A UNIDADE HABITACIONAL
     * ---------------------------------------------------------
     */
    $unidadeHabitacional = \App\UnidadeHabitacional::find(
        $validatedData['unidadeshabitacionais']
    );

    if (!$unidadeHabitacional) {
        return redirect()
            ->back()
            ->withInput()
            ->withErrors([
                'unidadeshabitacionais' =>
                    'A unidade habitacional selecionada não foi encontrada.',
            ]);
    }

    $tipoUND = $unidadeHabitacional->tipo_und_hab_id;

    /*
     * ---------------------------------------------------------
     * 4. VERIFICAÇÃO DE SOBREPOSIÇÃO
     * ---------------------------------------------------------
     *
     * Verifica se existe outra hospedagem da mesma UH
     * cruzando o período solicitado.
     *
     * Usa comparação exclusiva:
     *
     * reserva existente.data_inicio < nova saída
     * reserva existente.data_termino > nova entrada
     *
     * Isso permite o comportamento de hotel:
     *
     * Reserva existente: 01/08 até 05/08
     * Nova reserva:       05/08 até 10/08
     *
     * Resultado: permitido.
     */
    $hospedagemConflitante = \App\Hospede::query()
        ->where(
            'und_habitacionais_id',
            $validatedData['unidadeshabitacionais']
        )

        /*
         * Ignora o próprio pedido que está sendo liberado.
         */
        ->where(
            'id',
            '<>',
            $validatedData['id1']
        )

        /*
         * Considera somente os status que ocupam
         * ou reservam a unidade.
         */
        ->whereIn('status', [2, 3, 4, 5])

        /*
         * Mantém o comportamento do código anterior:
         * considera apenas hospedagens sem checkout.
         */
        ->whereNull('checkout_at')

        /*
         * Regra de interseção entre os períodos.
         */
        ->whereDate(
            'data_inicio',
            '<',
            $dataTermino->format('Y-m-d')
        )
        ->whereDate(
            'data_termino',
            '>',
            $dataInicio->format('Y-m-d')
        )
        ->orderBy('data_inicio', 'asc')
        ->first();

    /*
     * Caso exista conflito, interrompe a liberação.
     */
    if ($hospedagemConflitante) {
        \Session::flash('message', [
            'msg' =>
                'A unidade habitacional já está destinada no período de '
                . Carbon::parse(
                    $hospedagemConflitante->data_inicio
                )->format('d/m/Y')
                . ' até '
                . Carbon::parse(
                    $hospedagemConflitante->data_termino
                )->format('d/m/Y')
                . '.',
            'class' => 'danger',
        ]);

        return redirect()
            ->back()
            ->withInput();
    }

    /*
     * Datas no formato utilizado pelo banco de dados.
     */
    $pi = $dataInicio->format('Y-m-d');
    $pf = $dataTermino->format('Y-m-d');

    /*
     * ---------------------------------------------------------
     * 5. QUANTIDADE DE DIÁRIAS
     * ---------------------------------------------------------
     *
     * Exemplo:
     *
     * Entrada: 01/08
     * Saída:   05/08
     *
     * Total: 4 diárias.
     */
    $diasHospedagem = (int) $dataInicio->diffInDays(
        $dataTermino
    );

    /*
     * ---------------------------------------------------------
     * 6. RECUPERA AS TEMPORADAS
     * ---------------------------------------------------------
     */
    $temporadaAlta = \App\Temporada::where(
        'tipo_temporada_id',
        1
    )->first();

    $temporadaBaixa = \App\Temporada::where(
        'tipo_temporada_id',
        2
    )->first();

    if (!$temporadaAlta || !$temporadaBaixa) {
        \Session::flash('message', [
            'msg' =>
                'As temporadas alta e baixa precisam estar cadastradas.',
            'class' => 'danger',
        ]);

        return redirect()
            ->back()
            ->withInput();
    }

    /*
     * Converte as datas das temporadas.
     */
    $dataTemporadaAltaInicio = Carbon::parse(
        $temporadaAlta->data_inicio
    )->startOfDay();

    $dataTemporadaAltaTermino = Carbon::parse(
        $temporadaAlta->data_termino
    )->endOfDay();

    $dataTemporadaBaixaInicio = Carbon::parse(
        $temporadaBaixa->data_inicio
    )->startOfDay();

    $dataTemporadaBaixaTermino = Carbon::parse(
        $temporadaBaixa->data_termino
    )->endOfDay();

    /*
     * ---------------------------------------------------------
     * 7. CLASSIFICA CADA DIÁRIA
     * ---------------------------------------------------------
     *
     * Conta o dia de entrada como primeira diária.
     * Não conta o dia de saída.
     *
     * Exemplo:
     *
     * 01/08 até 05/08
     *
     * Diárias:
     * 01, 02, 03 e 04.
     */
    $dataDiaria = $dataInicio->copy();

    $diasAltaTemporada = 0;
    $diasBaixaTemporada = 0;

    /*
     * Mantido caso essa variável seja utilizada
     * posteriormente por alguma lógica do sistema.
     */
    $a = [];

    for ($i = 0; $i < $diasHospedagem; $i++) {
        $dataAtual = $dataDiaria->copy();

        /*
         * Verifica se a diária pertence à alta temporada.
         */
        if (
            $dataAtual->between(
                $dataTemporadaAltaInicio,
                $dataTemporadaAltaTermino,
                true
            )
        ) {
            $diasAltaTemporada++;
        }

        /*
         * Caso não seja alta, verifica a baixa temporada.
         */
        elseif (
            $dataAtual->between(
                $dataTemporadaBaixaInicio,
                $dataTemporadaBaixaTermino,
                true
            )
        ) {
            $diasBaixaTemporada++;
        }

        /*
         * Impede cobrar uma data que não esteja
         * cadastrada em nenhuma temporada.
         */
        else {
            \Session::flash('message', [
                'msg' =>
                    'A data '
                    . $dataAtual->format('d/m/Y')
                    . ' não pertence a nenhuma temporada cadastrada.',
                'class' => 'danger',
            ]);

            return redirect()
                ->back()
                ->withInput();
        }

        $a[] = $dataAtual->format('Y-m-d');

        /*
         * Passa para a próxima diária.
         */
        $dataDiaria->addDay();
    }

    /*
     * Conferência adicional.
     *
     * O total classificado precisa ser igual
     * à quantidade total de diárias.
     */
    $totalDiasClassificados =
        $diasAltaTemporada
        +
        $diasBaixaTemporada;

    if ($totalDiasClassificados !== $diasHospedagem) {
        \Session::flash('message', [
            'msg' =>
                'Não foi possível classificar corretamente todas as diárias.',
            'class' => 'danger',
        ]);

        return redirect()
            ->back()
            ->withInput();
    }

    /*
     * ---------------------------------------------------------
     * 8. LOCALIZA A TARIFA
     * ---------------------------------------------------------
     */
    $gruposTarifa = \App\GrupoTarifa::where(
        'unidade_habitacional_id',
        $unidadeHabitacional->tipo_und_hab_id
    )
        ->with('postos')
        ->get();

    $tarifa = null;

    foreach ($gruposTarifa as $grupo) {
        foreach ($grupo->postos as $posto) {
            if (
                (int) $posto->id
                ===
                (int) $validatedData['posto_id']
            ) {
                $tarifa = \App\Tarifas::where(
                    'tipoundhab_id',
                    $unidadeHabitacional->tipo_und_hab_id
                )
                    ->where(
                        'grupo_destinacao_id',
                        $posto->pivot->grupotarifa_id
                    )
                    ->first();

                /*
                 * Encerra os dois foreach depois
                 * de encontrar a tarifa.
                 */
                break 2;
            }
        }
    }

    if (!$tarifa) {
        \Session::flash('message', [
            'msg' =>
                'Tarifa não encontrada para essa UH! '
                . 'Favor contactar o Administrador!',
            'class' => 'danger',
        ]);

        return redirect()
            ->back()
            ->withInput();
    }

    /*
     * ---------------------------------------------------------
     * 9. CÁLCULO DOS VALORES
     * ---------------------------------------------------------
     */
    $calculaDiariaAlta = 0;
    $calculaDiariaBaixa = 0;

    if ($diasAltaTemporada > 0) {
        $calculaDiariaAlta =
            $diasAltaTemporada
            *
            $tarifa->valor;
    }

    if ($diasBaixaTemporada > 0) {
        $calculaDiariaBaixa =
            $diasBaixaTemporada
            *
            $tarifa->valor_baixa;
    }

    /*
     * Soma alta e baixa temporada.
     */
    $totalValor =
        $calculaDiariaAlta
        +
        $calculaDiariaBaixa;

    /*
     * ---------------------------------------------------------
     * 10. RECUPERA O PEDIDO
     * ---------------------------------------------------------
     */
    $hospedagem = \App\Hospede::with('user')
        ->findOrFail(
            $validatedData['id1']
        );

    /*
     * Aplica o desconto do usuário Mecenas.
     */
    if (
        $hospedagem->user
        &&
        method_exists(
            $hospedagem->user,
            'aplicarDesconto'
        )
    ) {
        $totalValor =
            $hospedagem->user->aplicarDesconto(
                $totalValor
            );
    }

    /*
     * ---------------------------------------------------------
     * 11. ATUALIZA A HOSPEDAGEM
     * ---------------------------------------------------------
     */
    $hospedagem->data_inicio = $pi;
    $hospedagem->data_termino = $pf;

    $hospedagem->und_habitacionais_id =
        $validatedData['unidadeshabitacionais'];

    $hospedagem->tipo_und_id = $tipoUND;

    /*
     * Mantido conforme o código original.
     */
    $hospedagem->status = 3;

    /*
     * O campo valortarifa armazena apenas uma tarifa.
     *
     * Em período misto, será mantida a tarifa alta,
     * seguindo o comportamento anterior.
     */
    $tarifaReferencia = $diasAltaTemporada > 0
        ? $tarifa->valor
        : $tarifa->valor_baixa;

    $hospedagem->valortarifa = $hospedagem->user
        ? $hospedagem->user->aplicarDesconto($tarifaReferencia)
        : round((float) $tarifaReferencia, 2);

    $hospedagem->valor = $totalValor;
    $hospedagem->qntdiarias = $diasHospedagem;

    /*
     * Salva o pedido antes de enviar o e-mail.
     */
    $hospedagem->save();

    /*
     * ---------------------------------------------------------
     * 12. ENVIO DO E-MAIL
     * ---------------------------------------------------------
     *
     * Caso o SMTP falhe, o pedido continua salvo.
     */
    try {
        \Illuminate\Support\Facades\Mail::queue(
            new \App\Mail\HospedagemLiberadaPagamento(
                $hospedagem
            )
        );

        \Session::flash('message', [
            'msg' =>
                'Pedido liberado com sucesso!',
            'class' => 'success',
        ]);
    } catch (\Throwable $e) {
        \Log::error(
            'Pedido liberado, mas o e-mail não foi enviado.',
            [
                'hospedagem_id' => $hospedagem->id,
                'erro' => $e->getMessage(),
            ]
        );

        \Session::flash('message', [
            'msg' =>
                'Pedido liberado com sucesso, '
                . 'mas o e-mail não pôde ser enviado.',
            'class' => 'warning',
        ]);
    }

    return redirect()
        ->route('hospedagem.index');
}


































    ////////////////////////////////////
public function liberar_OLD_1(Request $request){
        

        date_default_timezone_set('America/Sao_Paulo');
        $tipoUND = \App\UnidadeHabitacional::where('id', $request->unidadeshabitacionais)->first();
        $tipoUND = $tipoUND->tipo_und_hab_id;
        
        $customMessages = [

            'final1.required' => 'Campo obrigatório',
            'peridoinicial1.required' => 'Campo obrigatório',
            'peridounidadeshabitacionais.required' => 'Campo obrigatório',
             
        ];

        $validatedData = [
            'final1' => 'required',
            'peridoinicial1' => 'required',
            'unidadeshabitacionais' => 'required',
        ];

        $validatedData = $request->validate($validatedData, $customMessages);

        /////////////////////////////////////////////////////////////////////

        $dt1_1 = date("Y-m-d", strtotime(str_replace("/","-",$validatedData['peridoinicial1'])));
        $dt1_12 = date("m", strtotime(str_replace("/","-",$validatedData['peridoinicial1'])));
        $dt1_2 = date("Y-m-d", strtotime(str_replace("/","-",$validatedData['final1'])));


        $mesAtual = $dt1_12;
        
        if($mesAtual == 12){
            $proximoMes = "01";    
        }else{
            $proximoMes = $mesAtual + 1;
                if($proximoMes <= 9){
                    $proximoMes = '0' . $proximoMes;
                }
            
        }

        if($mesAtual == 01 or $mesAtual == 1){
            $mesAnterior = "12";  
         }else{
            $mesAnterior = $mesAtual - 1;
                if($mesAnterior <= 9){
                    $mesAnterior = '0' . $mesAnterior;
                }
            
        }

        $AnoEntrada = date("Y", strtotime($dt1_1));
        $MesAnoSaida = date("m", strtotime($dt1_2));

        $ProximoMesEntrada = date("Y-m-d", strtotime(date("Y-m-d",strtotime($dt1_1))."+1 month"));
        $ProximoAnoEntrada = date("Y", strtotime($dt1_1));
        
        $buscaHospedesMes = \App\Hospede::whereMonth('data_inicio',$mesAtual)
        ->whereYear('data_inicio', $AnoEntrada)
        ->whereIn('status', [2,3,4,5])
        ->where('und_habitacionais_id',$request->unidadeshabitacionais)
        ->whereNull('checkout_at')
        ->get();

        $buscaHospedesProximoMes = \App\Hospede::whereMonth('data_inicio',$proximoMes)
        ->whereYear('data_inicio', $AnoEntrada)
        ->whereIn('status', [2,3,4,5])
        ->where('und_habitacionais_id',$request->unidadeshabitacionais)
        ->whereNull('checkout_at')
        ->get();
        
        $countbuscaHospedeMes = count($buscaHospedesMes);
        $countbuscaHospedeProximoMes = count($buscaHospedesProximoMes);

        $dt1_1 = strtotime($dt1_1);
        $dt1_2 = strtotime($dt1_2);

        if($countbuscaHospedeMes >= 1){


            foreach ($buscaHospedesMes as $key => $value){
            
            
            $dt2_1 = date('Y-m-d', strtotime(date("Y-m-d",strtotime($value->data_inicio))."+1 days"));
            $dt2_1 = strtotime($dt2_1);

            $dt2_2 = date('Y-m-d', strtotime(date("Y-m-d",strtotime($value->data_termino))."-1 days"));
            $dt2_2 = strtotime($dt2_2);
            
            
            if( ($dt1_1 <= $dt2_2) && ($dt1_2 >= $dt2_1) ){
               

            if($value->id <> $request->id1) {  
                \Session::flash('message', ['msg'=>"Existe registro nesta data!", 'class'=>'danger']);
            return redirect()->back();

            }
                    
            }else{
                    
                
            }

        }

        }
        ///////////////////////////////////////////////////////////////////////
        if($countbuscaHospedeProximoMes >= 1){


            foreach ($buscaHospedesProximoMes as $key => $values){
            
            //dd($values);
            $dt2_1 = date('Y-m-d', strtotime(date("Y-m-d",strtotime($values->data_inicio))."+1 days"));
            $dt2_2 = date('Y-m-d', strtotime(date("Y-m-d",strtotime($values->data_termino))));

            $dt2_1 = strtotime($dt2_1);            
            $dt2_2 = strtotime($dt2_2);       
            

            if($dt1_2 <= $dt2_1){

            }else{

                if($value->id <> $request->id1) {  
                \Session::flash('message', ['msg'=>"Existe registro nesta data!", 'class'=>'danger']);
            return redirect()->back();
            }

            }


            }

        }



        ///////////////////////////////////////////////////////////////////////
        $pi = Carbon::parse($validatedData['peridoinicial1'])->format('Y-m-d');    
        $pf = Carbon::parse($validatedData['final1'])->format('Y-m-d');
        
        $datework = Carbon::createFromDate($pi);
        $diasHospedagem = $datework->diffInDays($pf);

        $pegaTemporadaAlta = \App\Temporada::where('tipo_temporada_id', 1)->first();
        $pegaTemporadaBaixa = \App\Temporada::where('tipo_temporada_id', 2)->first();

        $dataTemporadaAltaInicio = strtotime($pegaTemporadaAlta->data_inicio);
        $dataTemporadaAltaTermino = strtotime($pegaTemporadaAlta->data_termino);
        
        $dataTemporadaBaixaInicio = strtotime($pegaTemporadaBaixa->data_inicio);
        $dataTemporadaBaixaTermino = strtotime($pegaTemporadaBaixa->data_termino);

        $data = new \DateTime($pi);
        $pi1 = strtotime($pi);
        $pf1 = strtotime($pf);

        $a[] = $pi;
        
        $diasAltaTemporada = 0;
        $diasBaixaTemporada = 0;
        for ($i=0; $i < $diasHospedagem; $i++) { 
        
        $data1 = $data;
        //dd($data1);
        if($i == 0){

            $data2 = $data1->format('Y-m-d');
            $VerificaHospedagem = \App\Hospede::
                where('data_inicio', $data2)
                ->where('und_habitacionais_id', $request->unidadeshabitacionais)
                ->where('status', 2)
                ->orderBy('data_inicio')
                ->count(); 
        
        }

        $data2 = $data1->add(new \DateInterval('P1D'));
        $data2 = $data2->format('Y-m-d');

        if ($dataTemporadaAltaInicio <= strtotime($data2) and strtotime($data2) <= $dataTemporadaAltaTermino) {
            $diasAltaTemporada = $diasAltaTemporada + 1;
        }else{
            $diasBaixaTemporada = $diasBaixaTemporada + 1;
        }

        if ($dataTemporadaBaixaInicio <= strtotime($data2) and strtotime($data2) <= $dataTemporadaBaixaTermino) {
        }

        $a[] = $data2;

        }
       

       

       
      

        ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $UnidadeHabitacional = \App\UnidadeHabitacional::where('id', $request->unidadeshabitacionais)->first();
        $grupoTarifa = \App\GrupoTarifa::where('unidade_habitacional_id', $UnidadeHabitacional->tipo_und_hab_id)->with('postos')->get();
          
        foreach ($grupoTarifa as $key => $value) {
       
            foreach ($value->postos as $posto) {
                $p[] = $posto->id;
                if($posto->id == $request->posto_id){
                   
                  

                    //$tarifa = \App\Tarifas::where('tipoundhab_id', $request->unidade_habitacional_id)
                    $tarifa = \App\Tarifas::where('tipoundhab_id', $UnidadeHabitacional->tipo_und_hab_id)
                    ->where('grupo_destinacao_id', $posto->pivot->grupotarifa_id)
                    ->first();


                        
                }
            }    
        }
       
         
        if (empty($tarifa)) {    
            \Session::flash('message', ['msg'=>"Tarifa não encontrada para essa UH! Favor Contactar o Administrador!", 'class'=>'danger']);
                return redirect()->back();
        }


        // CALCULA DIARIAS
        $calculaDiariaAlta = 0;
        if($diasAltaTemporada > 0){
            $calculaDiariaAlta = $diasAltaTemporada * $tarifa->valor;
            $totalValor = $calculaDiariaAlta;
        }

        $calculaDiariaBaixa = 0;
        if($diasBaixaTemporada > 0){
            $calculaDiariaBaixa = $diasBaixaTemporada * $tarifa->valor_baixa;
            $totalValor = $calculaDiariaBaixa;
        }  
        
        if($calculaDiariaAlta > 0 and $calculaDiariaBaixa > 0){
            $totalValor = $calculaDiariaAlta + $calculaDiariaBaixa;
        }
        //FIM DIARIAS
       
        





        // TROCA DE HABITAÇAO ENTRA NESSA VERIFICAÇÃO
        $hospedagem = \App\Hospede::with('user')->findOrFail($request->id1);
        // Aplica  desconto do usuário, caso exista
        $totalValor = $hospedagem->user->aplicarDesconto($totalValor);
        if($hospedagem->und_habitacionais_id <> null){
            
            if($hospedagem->und_habitacionais_id <> $validatedData['unidadeshabitacionais']){

             

                if($hospedagem->valortarifa <> $tarifa->valor_baixa){
                    

               
                }

           
            }

        }

        $hospedagem->data_inicio = Carbon::parse($validatedData['peridoinicial1'])->format('Y-m-d');
        $hospedagem->data_termino = Carbon::parse($validatedData['final1'])->format('Y-m-d');
        $hospedagem->und_habitacionais_id = $validatedData['unidadeshabitacionais'];
        $hospedagem->tipo_und_id = $tipoUND;
        $hospedagem->status = 3;

        if($diasBaixaTemporada > 0){
        $hospedagem->valortarifa = $tarifa->valor_baixa; // Pedido Liberado
        }
        if($diasAltaTemporada > 0){
        $hospedagem->valortarifa = $tarifa->valor; // Pedido Liberado
        }
        $hospedagem->valor = $totalValor; // Pedido Liberado
        $hospedagem->qntdiarias = $diasHospedagem; // Pedido Liberado

        $hospedagem->update();
        \Session::flash('message', ['msg'=>"Pedido liberado com sucesso!", 'class'=>'success']);
        \Illuminate\Support\Facades\Mail::queue(new \App\Mail\HospedagemLiberadaPagamento($hospedagem)); 
        return redirect()->route('hospedagem.index');


    }


    public function liberar_OLD(Request $request){

        //dd($request->unidadeshabitacionais);
        date_default_timezone_set('America/Sao_Paulo');
        $tipoUND = \App\UnidadeHabitacional::where('id', $request->unidadeshabitacionais)->first();
        $tipoUND = $tipoUND->tipo_und_hab_id;
        
        $customMessages = [

            'final1.required' => 'Campo obrigatório',
            'peridoinicial1.required' => 'Campo obrigatório',
            'peridounidadeshabitacionais.required' => 'Campo obrigatório',
             
        ];

        $validatedData = [
            'final1' => 'required',
            'peridoinicial1' => 'required',
            'unidadeshabitacionais' => 'required',
        ];

        $validatedData = $request->validate($validatedData, $customMessages);

        /////////////////////////////////////////////////////////////////////

        $dt1_1 = date("Y-m-d", strtotime(str_replace("/","-",$validatedData['peridoinicial1'])));
        $dt1_12 = date("m", strtotime(str_replace("/","-",$validatedData['peridoinicial1'])));
        $dt1_2 = date("Y-m-d", strtotime(str_replace("/","-",$validatedData['final1'])));

        //$d = new \DateTime($validatedData['peridoinicial1']);
        //$next_month = $d->add(new \DateInterval('P1M'));
        //$next_month = $next_month->format('Y-m-d');
        
        //dd($dt1_2);

        $mesAtual = $dt1_12;
        
        if($mesAtual == 12){
            $proximoMes = "01";    
        }else{
            $proximoMes = $mesAtual + 1;
                if($proximoMes <= 9){
                    $proximoMes = '0' . $proximoMes;
                }
            
        }

        if($mesAtual == 01 or $mesAtual == 1){
            $mesAnterior = "12";  
         }else{
            $mesAnterior = $mesAtual - 1;
                if($mesAnterior <= 9){
                    $mesAnterior = '0' . $mesAnterior;
                }
            
        }

        //dd($mesAtual);
        //$month_start = Carbon::parse($validatedData['peridoinicial1']);
        //$date = Carbon::now(); // 2019-03-12
        //$aa = $month_start->addMonth(1)->format('Y-m-d');
        //dd($aa);
        //$next_month = $d->add(new \DateInterval('P1M'));
        //$MesAnoEntrada = date("m", strtotime($dt1_1));
        //$aaa = strtotime($dt1_1);
        //dd($aaa);
        //$final = date("Y-m-d", strtotime("+1 month", $aaa));
        //dd($dt1_1);
        $AnoEntrada = date("Y", strtotime($dt1_1));
        $MesAnoSaida = date("m", strtotime($dt1_2));

        $ProximoMesEntrada = date("Y-m-d", strtotime(date("Y-m-d",strtotime($dt1_1))."+1 month"));
        $ProximoAnoEntrada = date("Y", strtotime($dt1_1));
        
        //$ProximoMesEntrada = 2;
        //dd($dt1_1);
        //$dt2_1 = date("Y-m-d", strtotime(str_replace("/","-","06/10/2024")));
        //$dt2_1 = date('Y-m-d', strtotime(date("Y-m-d",strtotime($dt2_1))."+1 days"));
        //$dt2_2 = date("Y-m-d", strtotime(str_replace("/","-","11/10/2024")));
        //$dt2_2 = date('Y-m-d', strtotime(date("Y-m-d",strtotime($dt2_2))."-1 days"));
        //dd($dt2_2);

        $buscaHospedesMes = \App\Hospede::whereMonth('data_inicio',$mesAtual)
        ->whereYear('data_inicio', $AnoEntrada)
        ->whereIn('status', [2,3,4,5])
        ->where('und_habitacionais_id',$request->unidadeshabitacionais)
        ->whereNull('checkout_at')
        ->get();

        $buscaHospedesProximoMes = \App\Hospede::whereMonth('data_inicio',$proximoMes)
        ->whereYear('data_inicio', $AnoEntrada)
        ->whereIn('status', [2,3,4,5])
        ->where('und_habitacionais_id',$request->unidadeshabitacionais)
        ->whereNull('checkout_at')
        ->get();
        
        $countbuscaHospedeMes = count($buscaHospedesMes);
        $countbuscaHospedeProximoMes = count($buscaHospedesProximoMes);

        $dt1_1 = strtotime($dt1_1);
        $dt1_2 = strtotime($dt1_2);

        if($countbuscaHospedeMes >= 1){


            foreach ($buscaHospedesMes as $key => $value){
            
            
            $dt2_1 = date('Y-m-d', strtotime(date("Y-m-d",strtotime($value->data_inicio))."+1 days"));
            $dt2_1 = strtotime($dt2_1);

            $dt2_2 = date('Y-m-d', strtotime(date("Y-m-d",strtotime($value->data_termino))."-1 days"));
            $dt2_2 = strtotime($dt2_2);
            
            
            if( ($dt1_1 <= $dt2_2) && ($dt1_2 >= $dt2_1) ){
               

            //dd('dentro');
            if($value->id <> $request->id1) {  
                \Session::flash('message', ['msg'=>"Existe registro nesta data!", 'class'=>'danger']);
            return redirect()->back();

            }
                
                //echo "True";
                    
            }else{
                    
                //dd('fora');
                //echo "False";
                
            }

        }

        }
        //dd('Passou1');
            //dd($dt1_1);

        ///////////////////////////////////////////////////////////////////////
        if($countbuscaHospedeProximoMes >= 1){


            foreach ($buscaHospedesProximoMes as $key => $values){
            
            //dd($values);
            $dt2_1 = date('Y-m-d', strtotime(date("Y-m-d",strtotime($values->data_inicio))."+1 days"));
            $dt2_2 = date('Y-m-d', strtotime(date("Y-m-d",strtotime($values->data_termino))));
            //$dt2_2 = date('Y-m-d', strtotime(date("Y-m-d",strtotime($values->data_termino))."-1 days"));
            //dd($dt1_1);

            $dt2_1 = strtotime($dt2_1);            
            $dt2_2 = strtotime($dt2_2);       
            //$dt1_1 = strtotime($dt1_1);
            //$dt1_2 = strtotime($dt1_2);
            //dd($dt2_1);
            

            if($dt1_2 <= $dt2_1){

                //dd('MENOR IGUAL');
            }else{

                if($value->id <> $request->id1) {  
                \Session::flash('message', ['msg'=>"Existe registro nesta data!", 'class'=>'danger']);
            return redirect()->back();
            }

            }


            }

        }




        /////////////////////////////////////////////////////////////////////
        //dd('Passou');



        ///////////////////////////////////////////////////////////////////////
        $pi = Carbon::parse($validatedData['peridoinicial1'])->format('Y-m-d');    
        $pf = Carbon::parse($validatedData['final1'])->format('Y-m-d');
        
        $datework = Carbon::createFromDate($pi);
        $diasHospedagem = $datework->diffInDays($pf);

        $pegaTemporadaAlta = \App\Temporada::where('tipo_temporada_id', 1)->first();
        $pegaTemporadaBaixa = \App\Temporada::where('tipo_temporada_id', 2)->first();

        $dataTemporadaAltaInicio = strtotime($pegaTemporadaAlta->data_inicio);
        $dataTemporadaAltaTermino = strtotime($pegaTemporadaAlta->data_termino);
        
        $dataTemporadaBaixaInicio = strtotime($pegaTemporadaBaixa->data_inicio);
        $dataTemporadaBaixaTermino = strtotime($pegaTemporadaBaixa->data_termino);

        $data = new \DateTime($pi);
        $pi1 = strtotime($pi);
        $pf1 = strtotime($pf);

        $a[] = $pi;
        
        $diasAltaTemporada = 0;
        $diasBaixaTemporada = 0;
        for ($i=0; $i < $diasHospedagem; $i++) { 
        
        $data1 = $data;
        //dd($data1);
        if($i == 0){

            $data2 = $data1->format('Y-m-d');
            $VerificaHospedagem = \App\Hospede::
                where('data_inicio', $data2)
                ->where('und_habitacionais_id', $request->unidadeshabitacionais)
                ->where('status', 2)
                ->orderBy('data_inicio')
                ->count(); 
        
        }

        $data2 = $data1->add(new \DateInterval('P1D'));
        $data2 = $data2->format('Y-m-d');

        if ($dataTemporadaAltaInicio <= strtotime($data2) and strtotime($data2) <= $dataTemporadaAltaTermino) {
            $diasAltaTemporada = $diasAltaTemporada + 1;
        }else{
            $diasBaixaTemporada = $diasBaixaTemporada + 1;
        }

        if ($dataTemporadaBaixaInicio <= strtotime($data2) and strtotime($data2) <= $dataTemporadaBaixaTermino) {
        }

        $a[] = $data2;

        }
       

        //dd($a);
        
        /*
        foreach ($a as $key => $value) {
        //dd($value);
        $VerificaHospedagemEntrada = \App\Hospede::
        where('data_inicio', $value)
        ->where('und_habitacionais_id', $request->unidadeshabitacionais)
        ->where('status', 2)
        ->orderBy('data_inicio')
        ->count();
        
        $VerificaHospedagemSaida = \App\Hospede::
        where('data_termino', $value)
        ->where('und_habitacionais_id', $request->unidadeshabitacionais)
        ->where('status', 2)
        ->orderBy('data_inicio')
        ->count();
        
        $CountVerificaHospedagem[] = $VerificaHospedagemEntrada;
        $CountVerificaHospedagemSaida[] = $VerificaHospedagemSaida;
        }
        
        dd($CountVerificaHospedagemSaida);
        if(in_array('1', $CountVerificaHospedagemSaida)){
            dd('contem');
        }
        dd($CountVerificaHospedagem);
        */

        //$CountVerificaHospedagem1 = array_shift($CountVerificaHospedagem);
        //$CountVerificaHospedagem2 = array_pop($CountVerificaHospedagem);
        /*
        foreach ($CountVerificaHospedagem as $key => $value) {
            if($value == 1){
            }
        }
        
        */    
        ///////////////////////////////////////////////////////////////////////////////////////////////////////////





















      

        ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $UnidadeHabitacional = \App\UnidadeHabitacional::where('id', $request->unidadeshabitacionais)->first();
        $grupoTarifa = \App\GrupoTarifa::where('unidade_habitacional_id', $UnidadeHabitacional->tipo_und_hab_id)->with('postos')->get();
          
        foreach ($grupoTarifa as $key => $value) {
       
            foreach ($value->postos as $posto) {
                $p[] = $posto->id;
                if($posto->id == $request->posto_id){
                   
                  

                    //$tarifa = \App\Tarifas::where('tipoundhab_id', $request->unidade_habitacional_id)
                    $tarifa = \App\Tarifas::where('tipoundhab_id', $UnidadeHabitacional->tipo_und_hab_id)
                    ->where('grupo_destinacao_id', $posto->pivot->grupotarifa_id)
                    ->first();


                        
                }
            }    
        }
       
         
        if (empty($tarifa)) {    
            \Session::flash('message', ['msg'=>"Tarifa não encontrada para essa UH! Favor Contactar o Administrador!", 'class'=>'danger']);
                return redirect()->back();
        }


        // CALCULA DIARIAS
        $calculaDiariaAlta = 0;
        if($diasAltaTemporada > 0){
            $calculaDiariaAlta = $diasAltaTemporada * $tarifa->valor;
            $totalValor = $calculaDiariaAlta;
        }

        $calculaDiariaBaixa = 0;
        if($diasBaixaTemporada > 0){
            $calculaDiariaBaixa = $diasBaixaTemporada * $tarifa->valor_baixa;
            $totalValor = $calculaDiariaBaixa;
        }  
        
        if($calculaDiariaAlta > 0 and $calculaDiariaBaixa > 0){
            $totalValor = $calculaDiariaAlta + $calculaDiariaBaixa;
        }
        //FIM DIARIAS
       
        





        // TROCA DE HABITAÇAO ENTRA NESSA VERIFICAÇÃO
        $hospedagem = \App\Hospede::findOrFail($request->id1);
        if($hospedagem->und_habitacionais_id <> null){
            
            if($hospedagem->und_habitacionais_id <> $validatedData['unidadeshabitacionais']){

             

                if($hospedagem->valortarifa <> $tarifa->valor_baixa){
                    

               
                }

           
            }

        }

        $hospedagem->data_inicio = Carbon::parse($validatedData['peridoinicial1'])->format('Y-m-d');
        $hospedagem->data_termino = Carbon::parse($validatedData['final1'])->format('Y-m-d');
        $hospedagem->und_habitacionais_id = $validatedData['unidadeshabitacionais'];
        $hospedagem->tipo_und_id = $tipoUND;
        $hospedagem->status = 3;

        if($diasBaixaTemporada > 0){
        $hospedagem->valortarifa = $tarifa->valor_baixa; // Pedido Liberado
        }
        if($diasAltaTemporada > 0){
        $hospedagem->valortarifa = $tarifa->valor; // Pedido Liberado
        }
        $hospedagem->valor = $totalValor; // Pedido Liberado
        $hospedagem->qntdiarias = $diasHospedagem; // Pedido Liberado

        $hospedagem->update();
        \Session::flash('message', ['msg'=>"Pedido liberado com sucesso!", 'class'=>'success']);
        \Illuminate\Support\Facades\Mail::queue(new \App\Mail\HospedagemLiberadaPagamento($hospedagem)); 
        return redirect()->route('hospedagem.index');


    }



    public function negar($id){

        //dd('negado');
    	$id = Crypt::decrypt($id);
    	$hospedagem = \App\Hospede::findOrFail($id);
    	$hospedagem->status = 1; // Pedido Negado
    	$hospedagem->update();
        $mail = \Illuminate\Support\Facades\Mail::queue(new \App\Mail\PedidoHospedagemNegado($hospedagem));

        \Session::flash('message', ['msg'=>"Pedido Negado com sucesso!", 'class'=>'success']);
    	
        return redirect()->route('hospedagem.index');

    }


    public function verdados($id){

        date_default_timezone_set('America/Sao_Paulo');
        $id = Crypt::decrypt($id);
        //dd($id);
        $hospedagem = \App\Hospede::where('id', $id)->with('user')->first();

        /*
         * Detalhe principal da hospedagem no Admin.
         * Se já houve check-in e ainda não houve checkout, apresenta
         * o cálculo do período utilizado até agora, sem persistir
         * encerramento nem alterar as datas reais da hospedagem.
         */
        if ($hospedagem->checkin_at && !$hospedagem->checkout_at) {
            $calculoRestante = app(\App\Services\CalculoHospedagemService::class)
                ->calcularParaPagamentoRestante(
                    $hospedagem,
                    Carbon::now('America/Sao_Paulo')
                );

            $hospedagem->qntdiarias = $calculoRestante['dias'];
            $hospedagem->valor = $calculoRestante['valor_total'];
            $hospedagem->valor_restante = $calculoRestante['valor_restante'];
        }

        $hospede = \App\User::where('id', $hospedagem->user_id)->first();
                    

        $AnoPassado = date('Y', strtotime('-1 year'));
        $AnoAtual = date('Y');

        $dataInicioAnoPassado = $AnoPassado."-12-25";
        //$dataInicioAnoPassado = strtotime($dataInicioAnoPassado);

        $dataFinalAnoPassado = $AnoAtual."-01-05";
        //$dataFinalAnoPassado = strtotime($dataFinalAnoPassado);

        $hospedagensAnoPassado = \App\Hospede::where('user_id', $hospedagem->user_id)
        ->whereBetween('data_inicio', [$dataInicioAnoPassado, $dataFinalAnoPassado])
        ->WhereNotNull('und_habitacionais_id')
        ->WhereNotNull('checkout_at')
        ->with('user')
        ->get();

        if(count($hospedagensAnoPassado) > 0){
            $contemplado = 1;   
        }else{
            $contemplado = 0;
        }

        $temporada = \App\Temporada::where('id', 2)->first();

        $ContempladoNessaTemporada = \App\Hospede::where('user_id', $hospedagem->user_id)
        ->whereBetween('data_inicio', [$temporada->data_inicio, $temporada->data_termino])
        ->where('status', 2)
        ->WhereNotNull('und_habitacionais_id')
        //->WhereNotNull('checkout_at')
        ->with('user')
        ->get();

        //dd($ContempladoNessaTemporada);

        if(count($ContempladoNessaTemporada) > 0){
              $contemplado = 1;
        }else{

        }

      




        $grupo = DB::select("SELECT * FROM grupo_tarifa");
        $grupo_posto = DB::select("SELECT gtpg.*, gt.*, gt.unidade_habitacional_id, th.descricao FROM grupo_tarifa_posto_graduacao gtpg 
            INNER JOIN grupo_tarifa gt ON gt.id = gtpg.grupotarifa_id
            INNER JOIN tipoundhab th ON th.id = gt.unidade_habitacional_id
            WHERE posto_id = $hospede->postograd_id");

        if($hospede->postograd_id == 33){
            // Oficial
            $porClasse = DB::select("SELECT * FROM unidades_habitacionais WHERE classe_habitacional_id IN (1,3,4) AND disponivel = 1");
        }else{
            // PRACA
            $porClasse = DB::select("SELECT * FROM unidades_habitacionais WHERE classe_habitacional_id IN (2,3,4) AND disponivel = 1");
        }

        $unidades_habitacionais = \App\UnidadeHabitacional::where('disponivel', 1)
        ->where('classe_habitacional_id',1)
        ->get();
        
        if($hospedagem->status == 4){
            $comprovanteCount = \App\Comprovante::where('hospedagem_id', $hospedagem->id)->count();
            if($comprovanteCount > 0){
                $comprovante = \App\Comprovante::where('hospedagem_id', $hospedagem->id)->first();
            }else{
            }
        }
        ////////////// INICIO/////////////
        
        $tipos = \App\TipoUndHab::all();
        $altaTemporada = \App\Temporada::where('tipo_temporada_id', 1)->first();

        $data_inicio = $altaTemporada->data_inicio;
        $data_termino = $altaTemporada->data_termino;
        
        $mesAtual = date("m");
        $ano = date("Y");
      
        if($mesAtual == 12){
            $proximoMes = "01";    
        }else{
            $proximoMes = $mesAtual + 1;
                if($proximoMes <= 9){
                    $proximoMes = '0' . $proximoMes;
                }
            
        }

        if($mesAtual == 01 or $mesAtual == 1){
            $mesAnterior = "12";  
         }else{
            $mesAnterior = $mesAtual - 1;
                if($mesAnterior <= 9){
                    $mesAnterior = '0' . $mesAnterior;
                }
            
        }
     
        $ultimo_dia = date("t", mktime(0,0,0,$proximoMes,'01',$ano)); // Mági
        $ultimoDiadoProximoMes = date("Y-" . "$proximoMes". "-t");
        $today = Carbon::now();
        $hoje = $today->format('d');
   
        if($today >= $data_inicio && $today <= $data_termino){
            $is_altaTemporada = true;
        }


        if($mesAtual == 11 or $mesAtual == 12){

            if($hoje <= 10){

                $minDate = $ano. "-" . "$proximoMes". "-" . "01";
                $maxDate = $ano. "-" . "$proximoMes". "-" . $ultimo_dia;

            }

            if($hoje > 10 && $hoje <= 31){
            
                //\Session::flash('message', ['msg'=>"Pedido de hospedagem até dia 10 do mês! Para Alta Temporada!", 'class'=>'danger']);
                //return redirect()->back();

            }

               
        }else{
            

        }

        $minDate = Carbon::now()->format('Y-m-d');            
        $maxDate = Carbon::today()->addMonths(1)->format('Y-m-t');

        $bloquearDias = \App\LockDays::where('tipo', 1)->get();
        $a = [];
        foreach ($bloquearDias as $key => $value) {
            
            $a[] = [
                $value->data_inicio, 
                $value->data_fim
            ];
         }
   

        $a2 = [];
        $bloquearDias2 = \App\LockDays::where('tipo', 2)->get();
        foreach ($bloquearDias2 as $key => $value1) {
            
            $a[] = $value1->data_inicio;
            
        }
        $a= json_encode($a);
        


        

        $hospedagens = \App\Hospede::with('usuario')
        ->where('und_habitacionais_id', 13)
        ->whereIn(DB::RAW('month(data_inicio)'), [$mesAtual,$proximoMes])
        ->whereIn('status', [2,3,4,5])
        ->orderBy('data_inicio', 'asc')
        ->get();
        

        $mes1 = date_create("$hospedagem->data_inicio");
        $mes1 = date_format($mes1, "m");
        $mes = date('m');
        if($mesAtual == $mes1){        
            $liberaDistribuir = 1;
        }elseif($mes1 == $proximoMes){
            
            $liberaDistribuir = 1;
        }else{
           $liberaDistribuir = 0; 
        }

        ////////////// FIM
        if($hospedagem->tipo_und_id == 11){

        $grupoDestino = \App\GrupoDestinacao::where('id', 7)->get();

        }elseif ($hospedagem->tipo_und_id == 12) {
            
            $grupoDestino = \App\GrupoDestinacao::where('id', 7)->get();
        
        }else{

            $grupoDestino = \App\GrupoDestinacao::whereIn('id', [1,2,3,4,5])->get();

        }
        $tipoUND = $hospedagem->tipo_und_id;

        //dd($contemplado);

        $auditorias = DB::table('hospedagem_auditoria')
            ->where(function ($query) use ($hospedagem) {
                $query->where('hospedagem_id', $hospedagem->id)
                    ->orWhere('hospedagem_espelho_id', $hospedagem->id);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $administradorIds = $auditorias
            ->pluck('administrador_id')
            ->filter()
            ->unique()
            ->values();

        $nomesAdministradores = \App\User::whereIn('id', $administradorIds)
            ->pluck('name', 'id');

        $auditorias = $auditorias->map(function ($auditoria) use ($nomesAdministradores) {
            $detalhes = json_decode($auditoria->detalhes, true) ?: [];

            $auditoria->administrador_nome =
                $detalhes['administrador_nome']
                ?? $nomesAdministradores->get($auditoria->administrador_id)
                ?? 'Administrador não identificado';

            return $auditoria;
        });

        $inscricoesEspelho = \App\Hospede::where(
                'hospedagem_origem_id',
                $hospedagem->id
            )
            ->with('tipouh')
            ->orderBy('id')
            ->get();

        $inscricaoOrigem = $hospedagem->hospedagem_origem_id
            ? \App\Hospede::with('tipouh')->find($hospedagem->hospedagem_origem_id)
            : null;

        if($hospedagem->status == 4){
           return view('hospedagem.verdados_aguardando', compact('hospedagem', 'hospedagens', 'unidades_habitacionais', 'minDate', 'maxDate', 'hoje','a', 'comprovante', 'grupo_posto', 'grupoDestino', 'mes','tipoUND', 'liberaDistribuir', 'contemplado', 'hospedagensAnoPassado', 'ContempladoNessaTemporada', 'auditorias', 'inscricoesEspelho', 'inscricaoOrigem'));
        }else{
            return view('hospedagem.verdados_aguardando', compact('hospedagem', 'hospedagens', 'unidades_habitacionais', 'minDate', 'maxDate', 'hoje','a', 'grupo_posto','grupoDestino', 'mes','tipoUND', 'liberaDistribuir', 'contemplado','hospedagensAnoPassado', 'ContempladoNessaTemporada', 'auditorias', 'inscricoesEspelho', 'inscricaoOrigem'));
        }
        
    }


     public function verdados_aguardando_liberacao($id){

        date_default_timezone_set('America/Sao_Paulo');
        

        $id = Crypt::decrypt($id);
        $hospedagem = \App\Hospede::where('id', $id)->with('user')->first();

        /*
         * Na tela administrativa, exibe o saldo atualizado pelo período
         * efetivamente utilizado quando a hospedagem já teve check-in,
         * mas ainda não recebeu checkout. Não persiste estes valores:
         * o fechamento continua sendo uma ação separada do administrador.
         */
        if ($hospedagem->checkin_at && !$hospedagem->checkout_at) {
            $calculoRestante = app(\App\Services\CalculoHospedagemService::class)
                ->calcularParaPagamentoRestante(
                    $hospedagem,
                    Carbon::now('America/Sao_Paulo')
                );

            $hospedagem->qntdiarias = $calculoRestante['dias'];
            $hospedagem->valor = $calculoRestante['valor_total'];
            $hospedagem->valor_restante = $calculoRestante['valor_restante'];
        }

        // A hospedagem pode chegar à fila de liberação com comprovante anexado,
        // mas sem registro na tabela pagamento (fluxos antigos ou inconsistências).
        // A ausência desse registro não pode impedir a análise administrativa.
        $ultimoPagamento = \\App\\Pagamento::where('hospedagem_id', $hospedagem->id)
            ->orderBy('id', 'desc')
            ->first();

        // Estado padrão: pagamento não localizado ou ainda não confirmado.
        $alert = 'warning';

        if ($ultimoPagamento) {
            // Só consulta o PagTesouro quando existe um identificador externo.
            if (!empty($ultimoPagamento->idPagamento)) {
                $this->atualizarSituacaoPagamento($ultimoPagamento);
                $ultimoPagamento->refresh();
            }

            if (in_array($ultimoPagamento->situacao, [
                'CONCLUIDO',
                'PAGO',
                'PAGAMENTO_CONCLUIDO',
            ], true)) {
                $alert = 'success';
                $ultimoPagamento->situacao = 'PAGO';
            }
        } else {
            \\Log::warning('Hospedagem aguardando liberação sem registro de pagamento.', [
                'hospedagem_id' => $hospedagem->id,
            ]);
        }
        //dd($hospedagem->data_termino);
        $unidades_habitacionais = \App\UnidadeHabitacional::where('disponivel', 1)
        //->where('tipo_und_hab_id', $hospedagem->und_habitacionais_id)
        ->with('classe')
        ->get();

        //dd($unidades_habitacionais);

        if($hospedagem->status == 4){
            $comprovante = \App\Comprovante::where('hospedagem_id', $hospedagem->id)->first();
            //dd($comprovante);
        }
        ////////////// INICIO


        $tipos = \App\TipoUndHab::all();
        $altaTemporada = \App\Temporada::where('tipo_temporada_id', 1)->first();

        $data_inicio = $altaTemporada->data_inicio;
        $data_termino = $altaTemporada->data_termino;
        
     
        $mesAtual = date("m");
        $ano = date("Y");
      
        //$mesAtual = "02";
        if($mesAtual == 12){
            $proximoMes = "01";    
        }else{
            $proximoMes = $mesAtual + 1;
                if($proximoMes <= 9){
                    $proximoMes = '0' . $proximoMes;
                }
            
        }


        if($mesAtual == 01 or $mesAtual == 1){
            $mesAnterior = "12";  
         }else{
            $mesAnterior = $mesAtual - 1;
                if($mesAnterior <= 9){
                    $mesAnterior = '0' . $mesAnterior;
                }
            
        }
     
        $ultimo_dia = date("t", mktime(0,0,0,$proximoMes,'01',$ano)); // Mági
        $ultimoDiadoProximoMes = date("Y-" . "$proximoMes". "-t");
        $today = Carbon::now();
        $hoje = $today->format('d');
   
        if($today >= $data_inicio && $today <= $data_termino){
            $is_altaTemporada = true;
        }


        
            

         
            $minDate = Carbon::now()->format('Y-m-d');            
            $maxDate = Carbon::today()->addMonths(1)->format('Y-m-t');

        $bloquearDias = \App\LockDays::where('tipo', 1)->get();
        $a = [];
        foreach ($bloquearDias as $key => $value) {
            
            $a[] = [
                $value->data_inicio, 
                $value->data_fim
            ];
         }
   


        $a2 = [];
        $bloquearDias2 = \App\LockDays::where('tipo', 2)->get();
        foreach ($bloquearDias2 as $key => $value1) {
            
            $a[] = $value1->data_inicio;
            
        }
          $a= json_encode($a);
      





        ////////////// FIM



       
            if ($ultimoPagamento && in_array($ultimoPagamento->situacao, [
                'CONCLUIDO',
                'PAGO',
                'PAGAMENTO_CONCLUIDO',
            ], true)) {
                $alert = "success";
                $ultimoPagamento->situacao = "PAGO";
            } else {
                // Sem registro de pagamento ou pagamento ainda não concluído.
                $alert = "warning";
            }


         if($hospedagem->status == 4){
           return view('hospedagem.verdados_aguardando_liberacao', compact('hospedagem', 'unidades_habitacionais', 'minDate', 'maxDate', 'hoje','a', 'comprovante','ultimoPagamento', 'alert'));
        }else{
            return view('hospedagem.verdados_aguardando_liberacao', compact('hospedagem', 'unidades_habitacionais', 'minDate', 'maxDate', 'hoje','a', 'ultimoPagamento', 'alert'));
        }
        

    }

    private function atualizarSituacaoPagamento($pagamento)
{
    $pagtesouro = \App\PagTesouro::findOrFail(2);

    $url = 'https://pagtesouro.tesouro.gov.br/api/gru/pagamentos/' . $pagamento->idPagamento;

    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_HTTPGET, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: application/json',
        'Authorization: Bearer ' . $pagtesouro->token,
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

    $result = curl_exec($ch);

    if ($result === false) {
        curl_close($ch);
        return false;
    }

    curl_close($ch);

    $dados = json_decode($result);
    $pagamento->situacao = $dados->situacao->codigo ?? null;
    $pagamento->valor = $dados->valor ?? null;
    $pagamento->data_situacao = isset($dados->situacao->data)
        ? \Carbon\Carbon::parse($dados->situacao->data)->format('Y-m-d H:i:s')
        : null;
    $pagamento->json_retorno = $result;
    $pagamento->save();


    if (
    in_array($pagamento->situacao, ['CONCLUIDO', 'PAGO', 'PAGAMENTO_CONCLUIDO'])
    && $pagamento->aplicado_hospedagem == 0
) {
    $hospedagem = \App\Hospede::find($pagamento->hospedagem_id);

    if ($hospedagem) {

        $valorPagamento = $pagamento->valor ?? 0;

        $hospedagem->valor_pago = $valorPagamento;

        $hospedagem->valor_restante = max(
            0,
            ($hospedagem->valor ?? 0) - $valorPagamento
        );

        $hospedagem->save();

        $pagamento->aplicado_hospedagem = 1;
        $pagamento->save();
    }
}

    return true;
}

    public function liberar_uso($id){

        date_default_timezone_set('America/Sao_Paulo');
        $id = Crypt::decrypt($id);
        //dd($id);
        $hospedagem = \App\Hospede::where('id',$id)->with('undHB')->first();

        //$mail = \Illuminate\Support\Facades\Mail::queue(new \App\Mail\hospedagemLiberada($hospedagem));
        //dd("ok");

        $hospedagem->status = 2;
        
        if($hospedagem->update() == true){

        //dd($hospedagem->undHB->tipo_und_hab_id);

        if($hospedagem->undHB->pet == 1){

            
            if($hospedagem->undHB->tipo_und_hab_id == 11){
            
            // CAMPING  
            $mail = \Illuminate\Support\Facades\Mail::queue(new \App\Mail\hospedagemLiberadaCampingComPet($hospedagem));

            }elseif($hospedagem->undHB->tipo_und_hab_id == 12){
            
            // MOTOR HOME 
            $mail = \Illuminate\Support\Facades\Mail::queue(new \App\Mail\hospedagemLiberadaMotorHomeComPet($hospedagem));

            }else{
              
            // APARTAMENTO , CASA 
            $mail = \Illuminate\Support\Facades\Mail::queue(new \App\Mail\hospedagemLiberadaComPet($hospedagem));

            }



        }else{
        

        //return new \App\Mail\hospedagemLiberada($hospedagem);

        $mail = \Illuminate\Support\Facades\Mail::queue(new \App\Mail\hospedagemLiberada($hospedagem));
        
        }

        \Session::flash('message', ['msg'=>"Hospedagem liberada com sucesso!", 'class'=>'success']);
        return redirect()->route('hospedagem.aguardando_liberacao');

        }else{
        \Session::flash('message', ['msg'=>"Falha ao gravar!", 'class'=>'danger']);
        return redirect()->back();


        }
        
        //return redirect()->back();
        return redirect()->route('hospedagem.aguardando_liberacao');
    
    }

    public function negar_uso($id){
        $id = Crypt::decrypt($id);
        //dd($id);

        $hospedagem = \App\Hospede::findOrFail($id);
        $hospedagem->status = 1;
        $hospedagem->update();
        //dd($hospedagem);
        \Session::flash('message', ['msg'=>"Hospedagem NEGADA com sucesso!", 'class'=>'danger']);
        \Illuminate\Support\Facades\Mail::queue(new \App\Mail\PedidoHospedagemNegado($hospedagem));
        return redirect()->route('hospedagem.aguardando_liberacao');
     }

     public function retornarDistribuicao($id){
        
        //$data = session()->all();
        $ano = session()->get('ano');
        $mes = session()->get('mes');
        $status = session()->get('status');
        //dd(session()->get('ano'));
        $id = Crypt::decrypt($id);
        $hospedagem = \App\Hospede::findOrFail($id);
        $hospedagem->status = 0;
        $hospedagem->update();

        \Session::flash('message', ['msg'=>"Hospedagem voltou para Distribuição!", 'class'=>'success']);
        return redirect()->route('relatorio.view', ['ano' => $ano, 'mes' => $mes, 'status' => $status]);


        //dd($id);


     }

     public function retornarEnvioComprovante(Request $request){


        
        $user = \App\Hospede::find($request->id);

        //dd($request->motivo);
        $dataAtual = Carbon::now()->locale('pt_BR');
        $user->updated_at = $dataAtual;
        //$user->motivo = $request->motivo;
        $user->status = 5;
        //$user->syncRoles(['5']);
        $user->update();
        //return new \App\Mail\MailReenviarComprovante($user, $request->motivo);
        \Illuminate\Support\Facades\Mail::queue(new \App\Mail\MailReenviarComprovante($user, $request->motivo));
        \Session::flash('message', ['msg'=>'Retornou com sucesso!', 'class'=>'success']);
        return redirect()->route('hospedagem.aguardando_liberacao');


     }
}

