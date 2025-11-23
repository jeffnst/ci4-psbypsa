<?php

namespace App\Modules\DataEvent\Controllers;

use App\Controllers\BaseController;
use App\Modules\DataEvent\Models\DaftarEventModel ;
use CodeIgniter\HTTP\ResponseInterface;
use Ramsey\Uuid\Uuid;
class DaftarEventController extends BaseController
{
    protected $eventModel;

    public function __construct()
    {
        $this->eventModel = new DaftarEventModel();
    }

    // === PAGE (optional): Halaman daftar + modal (AJAX akan populate) ===
    public function index()
    {
        return view('DataEvent\daftarEventView'); // siapkan view sederhana dengan table & modal
    }

    // === LIST: DataTables server-side ===
    public function list()
    {
        $request = $this->request;

        $draw   = (int) $request->getVar('draw');
        $start  = (int) $request->getVar('start');
        $length = (int) $request->getVar('length');
        $search = $request->getVar('search')['value'] ?? '';

        $orderColIndex = $request->getVar('order')[0]['column'] ?? 1;
        $orderDir      = $request->getVar('order')[0]['dir'] ?? 'asc';

        // Urutan kolom di TABLE (berdasarkan THEAD):
        // 0: checkbox, 1: # (rownum), 2: Waktu, 3: Kode, 4: Jenis Event, 5: Jenis Pendaftaran, 6: Status, 7: Aksi
        // Untuk ORDER, kita map ke field aktual:
        $orderMap = [
            1 => 'id',
            2 => 'start_event', // "Waktu" pakai start_event
            3 => 'kode_event',
            4 => 'jenis_event',
            5 => 'jenis_pendaftaran_event',
            6 => 'status_event',
        ];
        $orderBy = $orderMap[$orderColIndex] ?? 'id';

        $base = $this->eventModel->select('*')->where('deleted_at', null);

        if ($search) {
            $base->groupStart()
                ->like('kode_event', $search)
                ->orLike('nama_event', $search)
                ->orLike('jenis_event', $search)
                ->orLike('jenis_pendaftaran_event', $search)
                ->orLike('status_event', $search)
            ->groupEnd();
        }

        $recordsTotal    = $this->eventModel->where('deleted_at', null)->countAllResults(false);
        $recordsFiltered = clone $base;
        $recordsFiltered = $recordsFiltered->countAllResults(false);

        $rows = $base->orderBy($orderBy, $orderDir)->findAll($length, $start);


       //susun data untuk DataTables sesuai kolom
        $data = [];
        $no   = $start + 1;
        foreach ($rows as $r) {
            // kolom 0: checkbox
           
            $cb = '<input type="checkbox" class="row-check" data-id="'.$r['id'].'">';
            // kolom 2: waktu gabung
            $waktu = esc($r['start_event']).' - '.esc($r['stop_event']);
            // kolom 7: aksi
            $aksi = '
              <div class="btn-group btn-group-sm" role="group">
                <button class="btn btn-info btn-view" data-id="'.$r['id'].'">View</button>
                <button class="btn btn-warning btn-edit" data-id="'.$r['id'].'">Edit</button>
                <button class="btn btn-danger btn-delete" data-id="'.$r['id'].'">Delete</button>
              </div>';
            $act = ui_action_btns($r['id']);
            $data[] = [
                $cb,                 // 0 checkbox
                $no++,               // 1 rownum
                ui_pretty_waktu($r['start_event'], $r['stop_event']),              // Waktu
                esc($r['kode_event']),                                             // Kode
                ui_pretty_jenis_event($r['jenis_event']),                          // Jenis Event (badge)
                ui_pretty_jenis_pendaftaran($r['jenis_pendaftaran_event']),        // Jenis Pendaftaran (badge)
                ui_pretty_status_event($r['status_event']),
                $act,               // 7 aksi
            ];
        }

        return $this->response->setJSON([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
            'csrf'            => ['key'=>csrf_token(),'hash'=>csrf_hash()],
        ]);
    }

    // === DETAIL ===
    public function detail($id)
    {
        $row = $this->eventModel->find($id);
        if (!$row) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)
                ->setJSON(['status'=>'fail','message'=>'Data tidak ditemukan','csrf'=>['key'=>csrf_token(),'hash'=>csrf_hash()]]);
        }
        return $this->response->setJSON(['status'=>'ok','data'=>$row,'csrf'=>['key'=>csrf_token(),'hash'=>csrf_hash()]]);
  
    }

    

    // === STORE (Create / Update): jika ada id -> update, jika tidak -> create ===
    public function store()
    {
        $payload = $this->request->getPost();

        $id = $payload['id'] ?? null;

        // Normalisasi & rule tambahan
        if (!empty($payload['kode_event'])) {
            $payload['kode_event'] = strtoupper(trim($payload['kode_event']));
        }

        // normalisasi input form (kita simpan menit → jadi detik :00)
        $payload['start_event'] = dt_sql($payload['start_event'] ?? null);
        $payload['stop_event']  = dt_sql($payload['stop_event']  ?? null);

        $payload['start_form'] = dt_sql($payload['start_form'] ?? null);
        $payload['stop_form']  = dt_sql($payload['stop_form']  ?? null);

        $payload['form_packages_id'] = (int) ($payload['form_packages_id'] ?? 0);   

        // Validasi custom: start < stop
        if (!$this->eventModel->validateDateRange($payload)) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_UNPROCESSABLE_ENTITY)
                ->setJSON([
                    'status'  => 'fail',
                    'message' => 'Waktu mulai harus lebih kecil dari waktu selesai.',
                    'errors'  => ['start_event' => 'Start harus < Stop'],
                    'csrf'    => ['key'=>csrf_token(),'hash'=>csrf_hash()],
                ]);
        }

        // Unique check untuk kode_event (kecuali record yang sama saat update)
        if (!empty($payload['kode_event'])) {
            $exists = $this->eventModel
                ->where('kode_event', $payload['kode_event'])
                ->where('deleted_at', null);

            if ($id) {
                $exists->where('id !=', (int) $id);
            }

            if ($exists->first()) {
                return $this->response->setStatusCode(ResponseInterface::HTTP_UNPROCESSABLE_ENTITY)
                    ->setJSON([
                        'status'  => 'fail',
                        'message' => 'Kode event sudah digunakan.',
                        'errors'  => ['kode_event' => 'Kode event must be unique'],
                        'csrf'    => ['key'=>csrf_token(),'hash'=>csrf_hash()],
                    ]);
            }
        }

        // created_by → ambil dari session admin (sementara: isi dari user_id di session)
        $userId = (int) session('id') ?: 0;
        if (!$id) {
            $payload['created_by'] = $userId ?: ($payload['created_by'] ?? 0);
        }

        // Jalankan insert/update
        if ($id) {
            // update
            $ok = $this->eventModel->update((int) $id, $payload);
            if (!$ok) {
                return $this->response->setStatusCode(ResponseInterface::HTTP_UNPROCESSABLE_ENTITY)
                    ->setJSON([
                        'status'  => 'fail',
                        'message' => 'Validasi gagal.',
                        'errors'  => $this->eventModel->errors(),
                        'csrf'    => ['key'=>csrf_token(),'hash'=>csrf_hash()],
                    ]);
            }
            return $this->response->setJSON([
                'status'  => 'ok',
                'message' => 'Event berhasil diupdate.',
                'data'    => ['id' => (int) $id],
                'csrf'    => ['key'=>csrf_token(),'hash'=>csrf_hash()],
            ]);
        } else {
            // create
             $payload['uuid'] = Uuid::uuid4()->toString();
            $newId = $this->eventModel->insert($payload, true); // true => return insertID
            if (!$newId) {
                return $this->response->setStatusCode(ResponseInterface::HTTP_UNPROCESSABLE_ENTITY)
                    ->setJSON([
                        'status'  => 'fail',
                        'message' => 'Validasi gagal.',
                        'errors'  => $this->eventModel->errors(),
                        'csrf'    => ['key'=>csrf_token(),'hash'=>csrf_hash()],
                    ]);
            }

            return $this->response->setStatusCode(ResponseInterface::HTTP_CREATED)
                ->setJSON([
                    'status'  => 'ok',
                    'message' => 'Event berhasil dibuat.',
                    'data'    => ['id' => (int) $newId],
                    'csrf'    => ['key'=>csrf_token(),'hash'=>csrf_hash()],
                ]);
        }
    }

    // === DELETE (soft) ===
    public function delete()
    {
        // Ambil id dari form-encoded (jQuery $.post) atau JSON (fetch)
        $id = $this->request->getPost('id');
        if ($id === null) {
            $raw = $this->request->getJSON(true);         // array assoc
            $id  = $raw['id'] ?? null;
        }
        $id = (int) $id;
            $row = $this->eventModel->find($id);
            if (!$row) {
                return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)
                    ->setJSON([
                        'status' => 'fail',
                        'message' => 'Data tidak ditemukan',
                        'csrf' => ['key'=>csrf_token(),'hash'=>csrf_hash()],
                    ]);
            }

            $this->eventModel->delete((int) $id);

            return $this->response->setJSON([
                'status'  => 'ok',
                'message' => 'Event dihapus (soft delete).',
                'csrf'    => ['key'=>csrf_token(),'hash'=>csrf_hash()],
            ]);
    }

    public function bulkDelete()
    {
        $ids = $this->request->getPost('id');
        if ($ids === null) {
            $json = $this->request->getJSON(true);
            $ids  = $json['id'] ?? $json['ids'] ?? [];
        }
        if (!is_array($ids) || !count($ids)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'=>'fail','message'=>'Tidak ada data terpilih.',
                'csrf'=>['key'=>csrf_token(),'hash'=>csrf_hash()],
            ]);
        }

        // filter integer
        $ids = array_values(array_filter(array_map('intval', $ids), fn($v)=>$v>0));
        if (!$ids) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'=>'fail','message'=>'ID tidak valid.',
                'csrf'=>['key'=>csrf_token(),'hash'=>csrf_hash()],
            ]);
        }

        // soft delete all
        foreach ($ids as $id) {
            $this->eventModel->delete($id);
        }

        return $this->response->setJSON([
            'status'=>'ok','message'=> count($ids).' data dihapus.',
            'csrf'=>['key'=>csrf_token(),'hash'=>csrf_hash()],
        ]);
    }



public function clientOptions()
{
    $q     = trim((string) $this->request->getGet('q')); // optional search
    $limit = (int) ($this->request->getGet('limit') ?? 20);

    $db = \Config\Database::connect();
    $builder = $db->table('clients')->select('id, fullname');

    if ($q !== '') {
        $builder->like('fullname', $q);
    }

    $rows = $builder->orderBy('id', 'asc')->limit($limit)->get()->getResultArray();

    // bentuk simple: [{id:1, text:'Nama Client'}]
    $data = array_map(static function($r) {
        return ['id' => (int) $r['id'], 'text' => $r['fullname']];
    }, $rows);

    return $this->response->setJSON([
        'success' => true,
        'data'    => $data,
        'csrf'    => ['key'=>csrf_token(),'hash'=>csrf_hash()],
    ]);
}

public function formPackagesOptions(){
    $q     = trim((string) $this->request->getGet('q')); // optional search
    $limit = (int) ($this->request->getGet('limit') ?? 20);

    $db = \Config\Database::connect();
    $builder = $db->table('form_packages')->select('id, code');

    if ($q !== '') {
        $builder->like('code', $q);
    }

    $rows = $builder->orderBy('id', 'asc')->limit($limit)->get()->getResultArray();

    // bentuk simple: [{id:1, text:'Nama Client'}]
    $data = array_map(static function($r) {
        return ['id' => (int) $r['id'], 'text' => $r['code']];
    }, $rows);

    return $this->response->setJSON([
        'success' => true,
        'data'    => $data,
        'csrf'    => ['key'=>csrf_token(),'hash'=>csrf_hash()],
    ]);
}

 public function eventOptions(){
        // event options
          // Ambil hanya template yang aktif, dan hanya kolom id & name
        $options = $this->eventModel
            ->select('id, kode_event, nama_event')
            ->where('status_event', 'active')
            ->orderBy('nama_event', 'asc')
            ->findAll();

        return json_ok($options);
    }


    // === RESTORE (opsional) ===
    public function restore($id)
    {
        // kembalikan dari soft delete
        $builder = $this->eventModel->builder();
        $builder->set(['deleted_at' => null])->where('id', (int) $id)->update();

        return $this->response->setJSON([
            'status'  => 'ok',
            'message' => 'Event berhasil direstore.',
            'csrf'    => ['key'=>csrf_token(),'hash'=>csrf_hash()],
        ]);
    }
}

/* location : web\app\Modules\DataEvent\Controllers\DaftarEventController.php */