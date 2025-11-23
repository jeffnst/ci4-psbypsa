<?php

namespace App\Modules\Pesan\Controllers;

use App\Controllers\BaseController;
use App\Modules\Pesan\Models\EmailQueueModel;
use App\Modules\Pesan\Models\QueueJobsModel;
use CodeIgniter\Database\Exceptions\DataException;
use Ramsey\Uuid\Uuid;
use PhpOffice\PhpSpreadsheet\IOFactory;

class EmailController extends BaseController
{
    protected $request;
    protected $session;
    protected $emailQueueModel;
    protected $queueJobsModel;
    public function __construct()
    {
        $this->emailQueueModel = new EmailQueueModel();
        $this->queueJobsModel = new QueueJobsModel();
        $this->session = session();
    }

    public function index()
    {
        return view('Pesan\email\index', [
            'title' => 'Page Title',
        ]);
    }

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

        $columns = ['id', 'id', 'recipient_email', 'subject', 'body_html', 'tags_json', 'status', 'id'];
        $orderColumnName = $columns[$orderColumn] ?? 'id';

        $query = $this->emailQueueModel
            ->select('id, recipient_email, subject, body_html, tags_json, status, sent_at, scheduled_at, created_at');

        // Search
        if (!empty($searchValue)) {
            $query->groupStart()
                ->like('recipient_email', $searchValue)
                ->orLike('subject', $searchValue)
                ->orLike('status', $searchValue)
                ->orLike('tags_json', $searchValue)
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
            $statusBadge = '<span class="badge bg-warning">Pending</span>';
            if ($row['status'] == 'sent') {
                $statusBadge = '<span class="badge bg-success">Sent</span>';
            } elseif ($row['status'] == 'failed') {
                $statusBadge = '<span class="badge bg-danger">Failed</span>';
            }

            $formattedData[] = [
                '<input type="checkbox" class="row-check" value="' . $row['id'] . '">',
                $no++,
                esc($row['recipient_email']),
                esc($row['subject']),
                substr(strip_tags($row['body_html']), 0, 50) . '...',
                esc($row['tags_json'] ?? '-'),
                $statusBadge,
                btn_edit($row['id'], 'icon-text', 'btn-sm') . btn_delete($row['id'], 'icon-text', 'btn-sm'),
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
     * Menyimpan data email baru atau update ke queue
     * URL: /pesan/email/queue
     */
    public function queue()
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405);
        }

        $id = $this->request->getPost('id');

        $sumberData = $this->request->getPost('sumber_data');
        if ($sumberData === 'excel') {
            return $this->processExcelQueue();
        }
        if ($sumberData === 'database') {
            return $this->processDatabaseQueue();
        }

        $data = $this->request->getPost();

        // Atur status default jika ini adalah entri baru
        if (empty($id)) {
            $data['status'] = 'queued';
        }

        // Ambil validasi dari model
        $validationRules = $this->emailQueueModel->getValidationRules();

        // Tambahkan validasi untuk 'body_html' jika diperlukan (tidak ada di model)
        $validationRules['body_html'] = 'required';

        if (!$this->validate($validationRules)) {
            return json_fail('Validasi gagal.', $this->validator->getErrors(), 422);
        }

        try {
            if (empty($id)) {
                // Create
                $this->emailQueueModel->insert($data);
                $message = 'Email berhasil ditambahkan ke antrian.';
            } else {
                // Update
                $this->emailQueueModel->update($id, $data);
                $message = 'Email dalam antrian berhasil diperbarui.';
            }

            if ($this->queueJobsModel->findEmailScheduler()->getNumRows() == 0) {
                $this->queueJobsModel->insertJobsEmailScheduler();
            }

            return json_ok(['message' => $message]);
        } catch (DataException $e) {
            return json_fail('Gagal menyimpan data: ' . $e->getMessage(), [], 500);
        }
    }


    /**
     * Mengambil detail satu email untuk form edit
     * URL: /pesan/email/detail/[id]
     */
    public function detail($id = null)
    {
        $data = $this->emailQueueModel->find($id);

        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'data'    => $data
        ]);
    }

    /**
     * Menghapus satu email dari queue
     * URL: /pesan/email/delete
     */
    public function delete()
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405);
        }

        $id = $this->request->getPost('id');

        if ($this->emailQueueModel->delete($id)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Email berhasil dihapus dari antrian'
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'Gagal menghapus email'
            ]);
        }
    }

    /**
     * Menghapus beberapa email dari queue
     * URL: /pesan/daftar-email/bulk-delete
     */
    public function bulkDelete()
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405);
        }

        $ids = $this->request->getPost('ids');

        if (!empty($ids) && is_array($ids)) {
            $this->emailQueueModel->whereIn('id', $ids)->delete();
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Email yang dipilih berhasil dihapus'
            ]);
        }

        return $this->response->setStatusCode(400)->setJSON([
            'success' => false,
            'message' => 'Tidak ada email yang dipilih'
        ]);
    }

    public function importExcel()
    {
        // TODO: Logika untuk import excel
        return $this->response->setStatusCode(501)->setJSON(['error' => 'Not implemented']);
    }

    public function exportExcel()
    {
        // TODO: Logika untuk export excel
        return $this->response->setStatusCode(501)->setJSON(['error' => 'Not implemented']);
    }

    public function previewExcel()
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405);
        }

        $file = $this->request->getFile('file_excel');

        if (!$file || !$file->isValid()) {
            return json_fail('File tidak valid atau tidak ada.');
        }

        try {
            // Load file excel
            $spreadsheet = IOFactory::load($file->getTempName());
            $sheet = $spreadsheet->getActiveSheet();

            // Ambil baris pertama sebagai header
            // Menggunakan toArray agar lebih aman menangani null cells
            $rows = $sheet->toArray();

            if (count($rows) < 1) {
                return json_fail('File Excel kosong.');
            }

            $headersRaw = $rows[0]; // Baris pertama
            $headersFormatted = [];

            foreach ($headersRaw as $val) {
                // Hanya ambil kolom yang ada judulnya
                if (!empty($val)) {
                    // Format menjadi {{nama_kolom}}
                    $headersFormatted[] = '{{' . trim($val) . '}}';
                }
            }

            return json_ok(['headers' => implode(' ', $headersFormatted)]);
        } catch (\Exception $e) {
            return json_fail('Gagal membaca file Excel: ' . $e->getMessage());
        }
    }

    public function getVariables()
    {
        $type = $this->request->getPost('data_internal');
        $vars = [];

        if ($type === 'kandidat') {
            $vars = ['{{nama}}', '{{email}}'];
        }

        return json_ok(['variables' => implode(', ', $vars)]);
    }

    /**
     * Proses simpan queue dari Excel (Mail Merge)
     */
    private function processExcelQueue()
    {
        $file = $this->request->getFile('file_excel');
        if (!$file || !$file->isValid()) {
            return json_fail('File Excel wajib diunggah ulang jika ada perubahan.');
        }

        $subjectTemplate = $this->request->getPost('subject');
        $bodyTemplate = $this->request->getPost('body_html');
        $tags_json = $this->request->getPost('tags_json');

        // Recipient bisa berupa string email statis, atau variabel {{email}}
        $recipientTemplate = $this->request->getPost('recipient_email');
        $scheduledAt = $this->request->getPost('scheduled_at');

        if (empty($subjectTemplate) || empty($bodyTemplate)) {
            return json_fail('Subject dan Body wajib diisi.');
        }

        try {
            $spreadsheet = IOFactory::load($file->getTempName());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();

            if (count($rows) < 2) {
                // Harus ada header (baris 1) dan data (baris 2 dst)
                return json_fail('File Excel kosong atau hanya berisi header tanpa data.');
            }

            // Ambil header dan bersihkan spasi
            $headers = array_shift($rows);
            $headerMap = [];
            foreach ($headers as $index => $header) {
                if (!empty($header)) {
                    $headerMap[trim($header)] = $index;
                }
            }

            $count = 0;
            $insertedData = [];

            // Loop data (baris ke-2 sampai akhir)
            foreach ($rows as $row) {
                $subject = $subjectTemplate;
                $body = $bodyTemplate;
                $recipient = $recipientTemplate;

                // Replace variables: Loop berdasarkan header yang ditemukan
                foreach ($headerMap as $colName => $index) {
                    $val = $row[$index] ?? ''; // Nilai cell
                    $placeholder = '{{' . $colName . '}}'; // Contoh: {{Nama}}

                    $subject = str_replace($placeholder, $val, $subject);
                    $body = str_replace($placeholder, $val, $body);
                    $recipient = str_replace($placeholder, $val, $recipient);
                }

                // Validasi email hasil replace
                // Jika user mengetik variabel {{email}} di field penerima, 
                // maka saat ini $recipient sudah berubah menjadi alamat email asli dari excel
                if (filter_var(trim($recipient), FILTER_VALIDATE_EMAIL)) {
                    $insertedData[] = [
                        'recipient_email' => trim($recipient),
                        'subject'         => $subject,
                        'body_html'       => $body,
                        'status'          => 'queued',
                        'scheduled_at'    => $scheduledAt ?: null,
                        'tags_json'       => $tags_json,
                        'created_at'      => date('Y-m-d H:i:s'),
                        'updated_at'      => date('Y-m-d H:i:s')
                    ];
                    $count++;
                }
            }

            // Batch insert agar lebih performant daripada loop insert
            if (!empty($insertedData)) {
                $this->emailQueueModel->insertBatch($insertedData);
            }

            // Trigger scheduler jika belum ada
            if ($this->queueJobsModel->findEmailScheduler()->getNumRows() == 0) {
                $this->queueJobsModel->insertJobsEmailScheduler();
            }

            return json_ok(['message' => "$count email dari Excel berhasil ditambahkan ke antrian."]);
        } catch (\Exception $e) {
            return json_fail('Gagal memproses file Excel: ' . $e->getMessage());
        }
    }

    private function processDatabaseQueue()
    {
        $dataInternal = $this->request->getPost('data_internal');
        $groupEventId = $this->request->getPost('group_event_id');

        if (empty($groupEventId)) {
            return json_fail('Grup Event wajib dipilih.');
        }

        $subjectTemplate = $this->request->getPost('subject');
        $bodyTemplate = $this->request->getPost('body_html');
        $recipientTemplate = $this->request->getPost('recipient_email');
        $scheduledAt = $this->request->getPost('scheduled_at');

        if ($dataInternal === 'kandidat') {
            $model = new \App\Modules\DataEvent\Models\KandidatPesertaModel();
            $candidates = $model->where('data_event_groups_id', $groupEventId)->findAll();

            $count = 0;
            foreach ($candidates as $row) {
                $subject = $subjectTemplate;
                $body = $bodyTemplate;
                $recipient = $recipientTemplate;

                // Replace variables
                $replacements = [
                    '{{nama}}' => $row['nama'],
                    '{{email}}' => $row['email'],
                ];

                foreach ($replacements as $key => $val) {
                    $subject = str_replace($key, $val, $subject);
                    $body = str_replace($key, $val, $body);
                    $recipient = str_replace($key, $val, $recipient);
                }

                if (filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
                    $data = [
                        'recipient_email' => $recipient,
                        'subject' => $subject,
                        'body_html' => $body,
                        'status' => 'queued',
                        'scheduled_at' => $scheduledAt ?: null,
                        'created_at' => date('Y-m-d H:i:s')
                    ];
                    $this->emailQueueModel->insert($data);
                    $count++;
                }
            }
            if ($this->queueJobsModel->findEmailScheduler()->getNumRows() == 0) {
                $this->queueJobsModel->insertJobsEmailScheduler();
            }
            return json_ok(['message' => "$count email berhasil ditambahkan ke antrian."]);
        }

        return json_fail('Tipe data internal tidak didukung.');
    }
}
/* location : web\app\Modules\Pesan\Controllers\EmailController.php */