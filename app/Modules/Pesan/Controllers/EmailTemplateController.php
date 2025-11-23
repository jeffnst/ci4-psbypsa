<?php

namespace App\Modules\Pesan\Controllers;

use App\Controllers\BaseController;
use App\Modules\Pesan\Models\EmailTemplateModel;
use CodeIgniter\Database\Exceptions\DataException;
use Ramsey\Uuid\Uuid;

class EmailTemplateController extends BaseController
{
    protected $request;
    protected $session;
    protected $emailTemplateModel;

    public function __construct()
    {
        helper(['form', 'text']);
        $this->session = session();
        // Inisialisasi model dan request
        $this->emailTemplateModel = new EmailTemplateModel();
        $this->request = \Config\Services::request();
    }

    public function index()
    {
        return view('folder/view', [
            'title' => 'Page Title',
        ]);
    }

    /**
     * Menyediakan data untuk DataTables server-side
     * URL: /pesan/template-email/list
     */
    public function list()
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405); // Method Not Allowed
        }

        $draw = (int) $this->request->getPost('draw');
        $start = (int) $this->request->getPost('start');
        $length = (int) $this->request->getPost('length');
        $searchValue = $this->request->getPost('search')['value'] ?? '';
        $orderColumn = $this->request->getPost('order')[0]['column'] ?? 0;
        $orderDir = $this->request->getPost('order')[0]['dir'] ?? 'desc';

        $columns = ['id', 'id', 'kode_template', 'nama_template', 'body_template', 'id'];
        $orderColumnName = $columns[$orderColumn] ?? 'id';

        $query = $this->emailTemplateModel
            ->select('id, uuid, kode_template, nama_template, body_template, created_at');

        // Search
        if (!empty($searchValue)) {
            $query->groupStart()
                ->like('kode_template', $searchValue)
                ->orLike('nama_template', $searchValue)
                ->groupEnd();
        }

        $totalRecords = $query->countAllResults(false);
        $filteredRecords = $query->countAllResults(false);

        $data = $query
            ->orderBy($orderColumnName, $orderDir)
            ->limit($length, $start)
            ->get()
            ->getResultArray();

        $formattedData = [];
        $no = $start + 1;
        foreach ($data as $row) {
            $formattedData[] = [
                '<input type="checkbox" class="row-check" value="' . $row['id'] . '">',
                $no++,
                esc($row['kode_template']),
                esc($row['nama_template']),
                substr(strip_tags($row['body_template']), 0, 50) . '...',
                btn_edit($row['id'], 'icon-text', 'btn-sm') . btn_delete($row['id'], 'icon-text', 'btn-sm')
            ];
        }

        return $this->response->setJSON([
            'draw'            => $draw,
            'recordsTotal'    => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data'            => $formattedData,
        ]);
    }

    /**
     * Menyimpan data template baru atau update
     * URL: /pesan/template-email/save
     */
    public function save()
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405);
        }

        $id = $this->request->getPost('id');
        $postData = $this->request->getPost();

        // Prepare data for model
        $data = [
            'kode_template' => $postData['kode_template'] ?? '',
            'nama_template' => $postData['nama_template'] ?? '',
            'body_template' => $postData['body_template'] ?? $postData['deskripsi_template'] ?? '',
        ];

        if (!empty($postData['uuid'])) {
            $data['uuid'] = $postData['uuid'];
        }

        // Add ID to data for validation (is_unique rule might need it if configured)
        if (!empty($id)) {
            $data['id'] = $id;
        }


        // Ambil validasi dari model
        if (!$this->emailTemplateModel->validate($data)) {
            return json_fail('Validasi gagal', $this->emailTemplateModel->errors());
        }

        try {
            if (empty($id)) {
                // Create
                if (empty($data['uuid'])) {
                    $data['uuid'] = Uuid::uuid4()->toString();
                }
                $this->emailTemplateModel->skipValidation(true)->insert($data);
                $message = 'Template email berhasil dibuat.';
            } else {
                // Update
                // Remove ID from data before update to be safe, though update($id, $data) handles it
                unset($data['id']);

                if ($this->emailTemplateModel->skipValidation(true)->update($id, $data)) {
                    $message = 'Template email berhasil diperbarui.';
                } else {
                    return json_fail('Gagal memperbarui database (No rows affected or error).');
                }
            }
            return json_ok([], $message);
        } catch (\Exception $e) {
            return json_fail('Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function detail($id = null)
    {
        $data = $this->emailTemplateModel->find($id);

        if (!$data) {
            json_fail('Data tidak ditemukan', [], 404);
        }

        // **PENTING**: Kirim 'body_template' sebagai 'deskripsi_template' 
        // agar sesuai dengan nama field di form modal HTML Anda.
        $data['deskripsi_template'] = $data['body_template'];
        return  json_ok($data, 'OK');
    }

    /**
     * Menghapus satu template
     * URL: /pesan/template-email/delete
     */
    public function delete()
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405);
        }

        $id = $this->request->getPost('id');

        if ($this->emailTemplateModel->delete($id)) {
            return  json_ok([], 'Template berhasil dihapus');
        } else {
            return  json_fail('Gagal menghapus template', [], 500);
        }
    }

    /**
     * Menghapus beberapa template
     * URL: /pesan/template-email/bulk-delete
     */
    public function bulkDelete()
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405);
        }

        $ids = $this->request->getPost('ids');

        if (!empty($ids) && is_array($ids)) {
            $this->emailTemplateModel->whereIn('id', $ids)->delete();
            return  json_ok([], 'Template yang dipilih berhasil dihapus');
        }

        return json_fail('Tidak ada template yang dipilih', [], 400);
    }

    public function selectOptionsEmailTemplate()
    {
        $templates = $this->emailTemplateModel->findAll();
        return json_ok($templates);
    }
}
/* location : web\app\Modules\Pesan\Controllers\EmailTemplateController.php */