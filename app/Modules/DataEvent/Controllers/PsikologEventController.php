<?php
namespace App\Modules\DataEvent\Controllers;

use App\Controllers\BaseController;
use App\Modules\DataEvent\Models\DaftarEventModel;
use App\Modules\DataEvent\Models\GrupEventModel;
use App\Modules\DataEvent\Models\EventRegistrationModel;
use App\Modules\DataEvent\Models\PsikologEventModel;
use App\Modules\DataEvent\Models\PsikologEventAssignmentModel;
use Ramsey\Uuid\Uuid;


class PsikologEventController extends BaseController
{
    protected $request;
    protected $session;

    public function __construct()
    {
        $this->daftarEventModel = new DaftarEventModel();
        $this->psikologEventModel = new PsikologEventModel();
        $this->psikologEventAssignmentModel = new PsikologEventAssignmentModel();
        
     }

    public function index()
    {
         return view('DataEvent\psikologEventView');
    }

     public function list(){

         // Pastikan ini adalah request AJAX
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403, 'Forbidden');
        }

        
        $list = $this->psikologEventModel->getDataTables();
       
        $data = [];
        $no = $this->request->getPost('start');

        foreach ($list as $psikologList) {
            $cb = '<input type="checkbox" class="row-check psikolog-event" data-id="'.$psikologList->id.'">';
            $no++;
            $row = [];
            $row[] = $cb;
            $row[] = $no;
          
            $row[] = $psikologList->kode_event;
            $row[] = esc($psikologList->email);
            $row[] = esc($psikologList->fullname); 
           
            $row[] = ui_action_btns($psikologList->id);

            $data[] = $row;
        }

        $output = [
            'draw' => $this->request->getPost('draw'),
            'recordsTotal' => $this->psikologEventModel->countAll(),
            'recordsFiltered' => $this->psikologEventModel->countFiltered(),
            'data' => $data,
            'csrf' => ['key'=>csrf_token(),'hash'=>csrf_hash()],
        ];

        // Kirim output dalam format JSON
        return $this->response->setJSON($output);
        
    }


    public function store() {
        $payload = $this->request->getPost();
        if(empty($payload['id'])) {
            $payload['uuid'] = Uuid::uuid4()->toString();
        }
        $result = $this->psikologEventModel->save($payload);
        if($result) {
            return json_ok(['id' => $result],  'Data berhasil disimpan');
        }
       return json_fail('Data gagal disimpan', $this->psikologEventModel->errors(), 422);
    }

    public function detail($id){
        $row = $this->psikologEventModel->find($id);
        if (!$row) {
            return json_fail('Data tidak ditemukan', [], 404);
        }
        return json_ok($row, 'OK');
    }

    public function delete(){
       
        $id = $this->request->getPost('id');
        if ($id === null) {
            $raw = $this->request->getJSON(true);         // array assoc
            $id  = $raw['id'] ?? null;
        }
        $id = (int) $id;
        $result = $this->psikologEventModel->deleteByID($id);
        if($result) {
            return json_ok(['id' => $id,'result' => $result], 'Data berhasil dihapus');
        }
        return json_fail('Data gagal dihapus', $this->psikologEventModel->errors(), 422);
    }

    // bagian penugasan psikolog / assignment  

    public function assignmentList(){
         // Pastikan ini adalah request AJAX
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403, 'Forbidden');
        }

        /* 
        
        	Kode Event	No. Registrasi	Nama Peserta	Email Peserta	Nama Psikolog	Aksi
        
        */    
        $list = $this->psikologEventAssignmentModel->getDataTables();
       
        $data = [];
        $no = $this->request->getPost('start');

        foreach ($list as $assignment) {
            $cb = '<input type="checkbox" class="row-check assignment" 
                   data-id="'.$assignment->id.'" 
                   data-event-registration-id="'.$assignment->er_id.'"
                   data-event-id="'.$assignment->event_id.'"
                   data-member-id="'.$assignment->member_id.'"
                   data-name="'.esc($assignment->member_name).'">';
            $no++;
            $row = [];
            $row[] = $cb;
            $row[] = $no;
          
            $row[] = $assignment->kode_event;
            $row[] = $assignment->registration_code;
            $row[] = esc($assignment->member_name);
            $row[] = esc($assignment->member_email); 
            $row[] = esc($assignment->fullname);
            $row[] = $assignment->interview_at;
           
            $row[] = ui_action_btns($assignment->id);

            $data[] = $row;
        }

        $output = [
            'draw' => $this->request->getPost('draw'),
            'recordsTotal' => $this->psikologEventAssignmentModel->countAll(),
            'recordsFiltered' => $this->psikologEventAssignmentModel->countFiltered(),
            'data' => $data,
            'csrf' => ['key'=>csrf_token(),'hash'=>csrf_hash()],
        ];

        // Kirim output dalam format JSON
        return $this->response->setJSON($output);
    }

    public function assignmentStore() {
        

       if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403, 'Forbidden');
        }

        $payload = $this->request->getPost();
        
        // Cek apakah ini UPDATE atau CREATE
        $id = $payload['id'] ?? null;

        $registration_ids = $payload['registration_ids'] ?? [];
        $psikolog_user_id = $payload['users_id'] ?? null;
        $event_id = $payload['event_id'] ?? null;
        $interview_at = $payload['interview_at'] ?? null;

        // 1. Validasi Sederhana
        if (empty($registration_ids) || empty($psikolog_user_id) || empty($event_id)) {
            return json_fail('Data tidak lengkap (event, peserta, atau psikolog).', [], 422);
        }

        // 2. Validasi Psikolog terdaftar di event
        $isPsikologValid = $this->psikologEventModel
                                ->where('users_id', $psikolog_user_id)
                                ->where('data_events_id', $event_id)
                                ->countAllResults() > 0;
        
        if (!$isPsikologValid) {
            return json_fail('Psikolog yang dipilih tidak terdaftar pada event ini.', [], 422);
        }
        
        // 3. Validasi Registrasi
        $validRegistrations = $this->psikologEventAssignmentModel
                                    ->db
                                    ->table('event_registrations')
                                    ->where('event_id', $event_id)
                                    ->whereIn('id', $registration_ids)
                                    ->countAllResults();

        if ($validRegistrations !== count($registration_ids)) {
            return json_fail('Beberapa data peserta tidak valid atau tidak cocok dengan event.', [], 422);
        }

        // 4. Proses UPDATE (jika ada ID)
        if (!empty($id)) {
            $dataToUpdate = [
                'psikolog_user_id' => (int) $psikolog_user_id,
                'interview_at' => $interview_at,
                'status' => 'pending' // Set ulang status ke pending jika di-edit
            ];

            $result = $this->psikologEventAssignmentModel->update($id, $dataToUpdate);

            if ($result) {
                return json_ok(['id' => $id], 'Data penugasan berhasil diperbarui.');
            } else {
                return json_fail('Gagal memperbarui data.', $this->psikologEventAssignmentModel->errors(), 500);
            }
        } 
        // 5. Proses CREATE (Bulk Insert)
        else {
            $batchData = [];
            foreach ($registration_ids as $reg_id) {
                $batchData[] = [
                    'uuid' => Uuid::uuid4()->toString(),
                    'event_registration_id' => (int) $reg_id,
                    'psikolog_user_id' => (int) $psikolog_user_id,
                    'interview_at' => $interview_at,
                    'status' => 'pending'
                ];
            }

            // Hapus dulu assignment lama jika ada (opsional, tapi disarankan)
            // $this->psikologEventAssignmentModel
            //      ->whereIn('event_registration_id', $registration_ids)
            //      ->delete();
            
            $result = $this->psikologEventAssignmentModel->insertBatch($batchData);

            if ($result) {
                return json_ok([], 'Penugasan berhasil disimpan.');
            } else {
                 return json_fail('Gagal menyimpan data penugasan.', [], 500);
            }
            
            // Note: Transaksi bisa ditambahkan di sini jika diperlukan
        }
    }

    public function assignmentDetail($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403, 'Forbidden');
        }

        $id = (int) $id;

        // Gunakan _baseQuery untuk mendapatkan semua data join
        $data = $this->psikologEventAssignmentModel
                     ->_baseQuery()
                     ->where('eia.id', $id)
                     ->get()
                     ->getRow();

        if (!$data) {
            return json_fail('Data penugasan tidak ditemukan.', [], 404);
        }

        // Kirim data spesifik yang kita butuhkan di form
        $output = [
            'id' => $data->id,
            'event_id' => $data->event_id,
            'psikolog_user_id' => $data->psikolog_user_id,
            'interview_at' => $data->interview_at,
            'member_name' => $data->member_name,
            'event_registration_id' => $data->er_id, // er_id dari query Anda
        ];

        return json_ok($output, 'OK');
    }

    public function psikologAssignOptions($Eventid){
        $result = $this->psikologEventModel->findPsikologByEventID($Eventid);
        if($result) {
            return json_ok($result, 'OK');
        }
        return json_fail('Data tidak ditemukan', [], 404);
    }
}
/* location : web\app\Modules\DataEvent\Controllers\PsikologEventController.php */