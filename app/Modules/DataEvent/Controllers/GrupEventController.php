<?php

namespace App\Modules\DataEvent\Controllers;

use App\Controllers\BaseController;
use App\Modules\DataEvent\Models\GrupEventModel;
use CodeIgniter\HTTP\ResponseInterface;
use Ramsey\Uuid\Uuid;

class GrupEventController extends BaseController
{
    protected $request;
    protected $session;
    protected $grupEventModel;

    public function __construct()
    {

        $this->session = session();
        $this->grupEventModel = new GrupEventModel();
    }

    public function index()
    {
        return view('DataEvent\daftarEventView');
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
            2 => 'kode_event', // "Waktu" pakai start_event
            3 => 'kode_group',
            4 => 'nama_group',
            5 => 'kode_form_packages',

        ];
        $orderBy = $orderMap[$orderColIndex] ?? 'id';

        /*
        SELECT deg.*, de.kode_event, de.nama_event, fp.code as kode_form_packages FROM data_event_groups deg LEFT JOIN data_events de ON deg.event_id = de.id LEFT JOIN form_packages fp ON deg.form_package_id = fp.id;
        */

        $base = $this->grupEventModel->from('data_event_groups deg')
            ->select('deg.*, de.kode_event, de.nama_event, fp.code as kode_form_packages')
            ->join('data_events de', 'deg.event_id = de.id', 'left')
            ->join('form_packages fp', 'deg.form_package_id = fp.id', 'left')
            ->where('deg.deleted_at', null);

        if ($search) {
            $base->groupStart()
                ->like('de.kode_event', $search)
                ->orLike('de.nama_event', $search)
                ->orLike('deg.kode_group', $search)
                ->orLike('deg.nama_group', $search)
                ->orLike('fp.code', $search)
                ->groupEnd();
        }

        $recordsTotal    = $this->grupEventModel->where('deg.deleted_at', null)->countAllResults(false);
        $recordsFiltered = clone $base;
        $recordsFiltered = $recordsFiltered->countAllResults(false);

        $rows = $base->orderBy($orderBy, $orderDir)->groupBy('deg.id')->findAll($length, $start);


        //susun data untuk DataTables sesuai kolom
        $data = [];
        $no   = $start + 1;
        foreach ($rows as $r) {
            // kolom 0: checkbox

            $cb = '<input type="checkbox" class="row-check" data-id="' . $r['id'] . '">';


            $act = ui_action_btns($r['id']);
            $data[] = [
                $cb,                 // 0 checkbox
                $no++,               // 1 rownum

                esc($r['kode_event']),
                esc($r['kode_group']),
                esc($r['nama_group']),
                esc($r['kode_form_packages']),
                $act,
            ];
        }

        return $this->response->setJSON([
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
            'csrf'            => ['key' => csrf_token(), 'hash' => csrf_hash()],
        ]);
    }

    // === DETAIL ===
    public function detail($id)
    {
        $row = $this->grupEventModel->grupEventDetailById($id);
        if (!$row) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)
                ->setJSON(['status' => 'fail', 'message' => 'Data tidak ditemukan', 'csrf' => ['key' => csrf_token(), 'hash' => csrf_hash()]]);
        }
        return $this->response->setJSON(['status' => 'ok', 'data' => $row, 'csrf' => ['key' => csrf_token(), 'hash' => csrf_hash()]]);
    }



    // === STORE (Create / Update): jika ada id -> update, jika tidak -> create ===
    public function store()
    {
        $payload = $this->request->getPost();

        $id = $payload['id'] ?? null;

        // Normalisasi & rule tambahan
        if (!empty($payload['kode_group'])) {
            $payload['kode_group'] = strtoupper(trim($payload['kode_group']));
        }


        $payload['form_packages_id'] = (int) ($payload['form_packages_id'] ?? 0);



        // Unique check untuk kode_group (kecuali record yang sama saat update)
        if (!empty($payload['kode_group'])) {
            $exists = $this->grupEventModel
                ->where('kode_group', $payload['kode_group'])
                ->where('deleted_at', null);

            if ($id) {
                $exists->where('id !=', (int) $id);
            }

            if ($exists->first()) {
                return $this->response->setStatusCode(ResponseInterface::HTTP_UNPROCESSABLE_ENTITY)
                    ->setJSON([
                        'status'  => 'fail',
                        'message' => 'Kode group sudah digunakan.',
                        'errors'  => ['kode_group' => 'Kode group must be unique'],
                        'csrf'    => ['key' => csrf_token(), 'hash' => csrf_hash()],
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
            $ok = $this->grupEventModel->update((int) $id, $payload);
            if (!$ok) {
                return $this->response->setStatusCode(ResponseInterface::HTTP_UNPROCESSABLE_ENTITY)
                    ->setJSON([
                        'status'  => 'fail',
                        'message' => 'Validasi gagal.',
                        'errors'  => $this->grupEventModel->errors(),
                        'csrf'    => ['key' => csrf_token(), 'hash' => csrf_hash()],
                    ]);
            }
            return $this->response->setJSON([
                'status'  => 'ok',
                'message' => 'Grup Event berhasil diupdate.',
                'data'    => ['id' => (int) $id],
                'csrf'    => ['key' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        } else {
            // create
            $payload['uuid'] = Uuid::uuid4()->toString();
            $newId = $this->grupEventModel->insert($payload, true); // true => return insertID


            if (!$newId) {
                return $this->response->setStatusCode(ResponseInterface::HTTP_UNPROCESSABLE_ENTITY)
                    ->setJSON([
                        'status'  => 'fail',
                        'message' => 'Validasi gagal.',
                        'errors'  => $this->grupEventModel->errors(),
                        'csrf'    => ['key' => csrf_token(), 'hash' => csrf_hash()],
                    ]);
            }

            return $this->response->setStatusCode(ResponseInterface::HTTP_CREATED)
                ->setJSON([
                    'status'  => 'ok',
                    'message' => 'Event berhasil dibuat.',
                    'data'    => ['id' => (int) $newId],
                    'csrf'    => ['key' => csrf_token(), 'hash' => csrf_hash()],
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
        $row = $this->grupEventModel->find($id);
        if (!$row) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_NOT_FOUND)
                ->setJSON([
                    'status' => 'fail',
                    'message' => 'Data tidak ditemukan',
                    'csrf' => ['key' => csrf_token(), 'hash' => csrf_hash()],
                ]);
        }

        $this->grupEventModel->delete((int) $id);

        return $this->response->setJSON([
            'status'  => 'ok',
            'message' => 'Event dihapus (soft delete).',
            'csrf'    => ['key' => csrf_token(), 'hash' => csrf_hash()],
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
                'status' => 'fail',
                'message' => 'Tidak ada data terpilih.',
                'csrf' => ['key' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        // filter integer
        $ids = array_values(array_filter(array_map('intval', $ids), fn($v) => $v > 0));
        if (!$ids) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'fail',
                'message' => 'ID tidak valid.',
                'csrf' => ['key' => csrf_token(), 'hash' => csrf_hash()],
            ]);
        }

        // soft delete all
        foreach ($ids as $id) {
            $this->eventgrupEventModelModel->delete($id);
        }

        return $this->response->setJSON([
            'status' => 'ok',
            'message' => count($ids) . ' data dihapus.',
            'csrf' => ['key' => csrf_token(), 'hash' => csrf_hash()],
        ]);
    }


    public function formPackagesOptions()
    {
        $q     = trim((string) $this->request->getGet('q')); // optional search
        $limit = (int) ($this->request->getGet('limit') ?? 20);

        $db = \Config\Database::connect();
        $builder = $db->table('form_packages')->select('id, code');

        if ($q !== '') {
            $builder->like('code', $q);
        }

        $rows = $builder->orderBy('id', 'asc')->limit($limit)->get()->getResultArray();

        // bentuk simple: [{id:1, text:'Nama Client'}]
        $data = array_map(static function ($r) {
            return ['id' => (int) $r['id'], 'text' => $r['code']];
        }, $rows);

        return $this->response->setJSON([
            'success' => true,
            'data'    => $data,
            'csrf'    => ['key' => csrf_token(), 'hash' => csrf_hash()],
        ]);
    }

    public function eventOptions()
    {
        $q     = trim((string) $this->request->getGet('q')); // optional search
        $limit = (int) ($this->request->getGet('limit') ?? 20);

        $db = \Config\Database::connect();
        $builder = $db->table('data_events')->select('id, kode_event, nama_event');

        if ($q !== '') {
            $builder->like('kode_event', $q);
        }

        $rows = $builder->orderBy('id', 'desc')->limit($limit)->get()->getResultArray();

        // bentuk simple: [{id:1, text:'Nama Client'}]
        $data = array_map(static function ($r) {
            return ['id' => (int) $r['id'], 'text' => $r['kode_event']];
        }, $rows);

        return $this->response->setJSON([
            'success' => true,
            'data'    => $data,
            'csrf'    => ['key' => csrf_token(), 'hash' => csrf_hash()],
        ]);
    }

    public function eventGroupOptionByEventId($eventID)
    {
        $options = $this->grupEventModel->where('event_id', $eventID)->findAll();
        return json_ok($options);
    }
}
/* location : web\app\Modules\DataEvent\Controllers\GrupEventController.php */