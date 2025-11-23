<?php
namespace App\Modules\Dashboard\Controllers;

use App\Controllers\BaseController;
use App\Modules\Dashboard\Models\DashboardModel;
use App\Modules\DataEvent\Models\DaftarEventModel ;
use App\Modules\Account\Models\MemberAccountModel;
use App\Modules\Account\Models\ClientAccountModel;
use App\Modules\Dashboard\Models\DashboardPsikologModel;

class DashboardAdminController extends BaseController
{

public function __construct(){
    $this->session = session();
    $this->dashboardModel = new DashboardModel();
    $this->dashboardPsikologModel = new DashboardPsikologModel();
    $this->daftarEventModel = new DaftarEventModel();
    $this->memberAccountModel = new MemberAccountModel();
    $this->clientAccountModel = new ClientAccountModel();
    
}
    public function index()
    {
        $sessionLevel = session()->get('auth.level');
        if($sessionLevel == 'superadmin'){
            return view('Dashboard\admin\index');
        } else if($sessionLevel == 'staffadmin'){
            return view('Dashboard\admin\index');
        } else if ($sessionLevel == 'psikolog') {
            return view('Dashboard\admin\psikolog_index');
        } else if($sessionLevel == 'tester'){
            return view('Dashboard\admin\index');
            
        } else{
            return redirect()->to(base_url('/'));
        }
        
    }

    public function dashboardMainCard(){
        $totalEvent = $this->daftarEventModel->countAll();
        $totalMember = $this->memberAccountModel->countAll();
        $totalClient = $this->clientAccountModel->countAll();
        
        $data = array(
          'total_event'=>$totalEvent ?? 0,
          'total_member'=>$totalMember ?? 0,
          'total_client'=>$totalClient ?? 0,
        );
        return json_ok($data);
    }

    public function dashboardJadwalEvent(){
        $data = $this->dashboardModel->dashboardJadwalEvent();
        return json_ok([$data]);
    }

    public function pendaftaranHariIni() {
         // Pastikan ini adalah request AJAX
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403, 'Forbidden');
        }
        $list = $this->dashboardModel->dataTablesPendaftaranHariIni();
         $data = [];
        $no = $this->request->getPost('start');

    foreach ($list as $pendaftaran) {
           
            $no++;
            $row = [];
           
            $row[] = $no;
            $row[] = $pendaftaran->registration_code;
            $row[] = esc($pendaftaran->member_name);
            $row[] = esc($pendaftaran->member_email);
            $row[] = '['.$pendaftaran->kode_event.'] - '.$pendaftaran->kode_group;
           
            $row[] = ui_action_btns($pendaftaran->id);

            $data[] = $row;
        }

        $output = [
            'draw' => $this->request->getPost('draw'),
            'recordsTotal' => $this->dashboardModel->countAllPendaftaranHariIni(),
            'recordsFiltered' => $this->dashboardModel->countFilteredPendaftaranHariIni(),
            'data' => $data,
            'csrf' => ['key'=>csrf_token(),'hash'=>csrf_hash()],
        ];

        // Kirim output dalam format JSON
        return $this->response->setJSON($output);
        
    }

    public function DashboardJadwalWawancaraByPsikologID(){
         // Pastikan ini adalah request AJAX
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403, 'Forbidden');
        }
        $psikologID = $this->session->get('auth.id');
         $list = $this->dashboardPsikologModel->dashboardDatatablesJadwalWawancaraByPsikologID($psikologID);
         $data = [];
        $no = $this->request->getPost('start');

    foreach ($list as $jadwal) {
           
            $no++;
            $row = [];
           
            $row[] = $no;
            $row[] = $jadwal->registration_code;
            $row[] = esc($jadwal->member_name);
            $row[] = esc($jadwal->member_email);
            $row[] = '['.$jadwal->kode_event.'] - '.$jadwal->kode_group;
            $row[] = $jadwal->interview_at;
           
            $row[] = ui_action_btns($jadwal->id, ['view'    => true,
            'edit'    => false,
            'delete'  => false,]);

            $data[] = $row;
        }

        $output = [
            'draw' => $this->request->getPost('draw'),
            'recordsTotal' => $this->dashboardPsikologModel->countAll($psikologID),
            'recordsFiltered' => $this->dashboardPsikologModel->countFiltered($psikologID),
            'data' => $data,
            'csrf' => ['key'=>csrf_token(),'hash'=>csrf_hash()],
        ];

        // Kirim output dalam format JSON
        return $this->response->setJSON($output);
    }

    public function detailPeserta($psikologAssignmentID)
    {
            if($psikologAssignmentID){
                $findRegistrationID  = $this->dashboardPsikologModel->getRegistrationIDByPsikologAssignmentID($psikologAssignmentID); 
                $registrationID = $findRegistrationID->event_registration_id;  
                return redirect()->to(base_url('events/data-peserta/detail/'.$registrationID));
            }
    }

    
}