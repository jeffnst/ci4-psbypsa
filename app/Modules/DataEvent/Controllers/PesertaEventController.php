<?php

namespace App\Modules\DataEvent\Controllers;

use App\Controllers\BaseController;
use App\Modules\DataEvent\Models\DaftarEventModel;
use App\Modules\DataEvent\Models\KandidatPesertaModel;
use App\Modules\DataEvent\Models\GrupEventModel;
use App\Modules\DataEvent\Models\EventRegistrationModel;
use App\Modules\DataEvent\Models\DetailFormPesertaModel;
use App\Modules\Members\Models\MemberFormModel;

use CodeIgniter\HTTP\ResponseInterface;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use CodeIgniter\Exceptions\PageNotFoundException;

class PesertaEventController extends BaseController
{
    protected $request;
    protected $session;
    protected $eventModel;
    protected $grupEventModel;
    protected $kandidatPesertaModel;
    protected $EventRegistrationModel;
    protected $detailFormPesertaModel;
    protected $memberFormModel;


    public function __construct()
    {
        $this->kandidatPesertaModel = new KandidatPesertaModel();
        $this->grupEventModel = new GrupEventModel();
        $this->eventModel = new DaftarEventModel();
        $this->EventRegistrationModel = new EventRegistrationModel();
        $this->detailFormPesertaModel = new DetailFormPesertaModel();
        $this->memberFormModel = new MemberFormModel();
    }

    public function index()
    {
        return view('DataEvent\pesertaEventView');
    }

    public function pesertaList()
    {

        // Pastikan ini adalah request AJAX
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403, 'Forbidden');
        }


        $list = $this->EventRegistrationModel->getDataTablesEventRegistration();

        $data = [];
        $no = $this->request->getPost('start');

        foreach ($list as $eventRegistration) {
            $cb = '<input type="checkbox" class="row-check" data-id="' . $eventRegistration->id . '">';
            $no++;
            $row = [];
            $row[] = $cb;
            $row[] = $no;
            $row[] = $eventRegistration->registration_code;
            $row[] = '[' . $eventRegistration->kode_event . '] - ' . $eventRegistration->kode_group;
            $row[] = esc($eventRegistration->email);
            $row[] = esc($eventRegistration->fullname);
            $row[] = $eventRegistration->status;
            $row[] = ui_action_btns($eventRegistration->id);

            $data[] = $row;
        }

        $output = [
            'draw' => $this->request->getPost('draw'),
            'recordsTotal' => $this->EventRegistrationModel->countAll(),
            'recordsFiltered' => $this->EventRegistrationModel->countFiltered(),
            'data' => $data,
            'csrf' => ['key' => csrf_token(), 'hash' => csrf_hash()],
        ];

        // Kirim output dalam format JSON
        return $this->response->setJSON($output);
    }

    public function pesertaDetail($eventRegistrationId)
    {


        if (!$eventRegistrationId) {
            throw PageNotFoundException::forPageNotFound();
        }
        $form = $this->detailFormPesertaModel->getDetailFormByRegistrationId($eventRegistrationId);
        if ($form) {
            /*  foreach ($form as $key => $value) {
                echo $key . ' : ' . $value . '<br>';
            } */

            $formPath = $form->view_path;
            $registrationCode = $form->registration_code;
            return view($this->resolveFormViewName($formPath), [
                'registration_code' => $registrationCode ?? 'N/A',
                'preview' => true,
                'layout' => 'main_admin_dashboard',
                'registration_id' => $eventRegistrationId

            ]);
        }
    }

    private function resolveFormViewName(string $filename): ?string
    {
        // hanya izinkan nama file aman (hindari path traversal)
        $name = basename($filename);
        if (!preg_match('/^[A-Za-z0-9_\-\.]+$/', $name)) {
            return null;
        }
        // buang .php
        $nameNoExt = preg_replace('/\.php$/i', '', $name);

        return 'AppConfiguration\forms' . DIRECTORY_SEPARATOR . $nameNoExt;
    }

    public function getCollectionData($eventRegistrationID = null)
    {

        if (!$this->request->isAJAX()) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON(['status' => 'error', 'message' => 'Hanya request AJAX yang diizinkan.']);
        }



        $collectionName = $this->request->getGet('collection'); // Ambil dari parameter GET
        if (empty($collectionName)) {
            return $this->response
                ->setStatusCode(400)
                ->setJSON(['status' => 'error', 'message' => 'Nama koleksi diperlukan.']);
        }

        try {

            $items = $this->memberFormModel->getCollectionItems($eventRegistrationID, $collectionName);


            //write_log('datatables : '. print_r($items));
            // Kembalikan dalam format yang dimengerti DataTables
            return $this->response->setJSON([
                'data' => $items
            ]);
        } catch (\Exception $e) {
            log_message('error', '[MemberFormController] Gagal mengambil data koleksi: ' . $e->getMessage());
            return $this->response
                ->setStatusCode(500)
                ->setJSON(['status' => 'error', 'message' => 'Gagal mengambil data.']);
        }
    }

    /**
     * FUNGSI BARU: Endpoint untuk mengambil data form yang ada
     */
    public function loadFormData($eventRegistrationID = null)
    {
        if (!$this->request->isAJAX()) {
            return json_fail('Hanya request AJAX yang diizinkan.', [], 400);
        }
        if (empty($eventRegistrationID) || !$eventRegistrationID) {
            return json_fail('Sesi tidak valid atau registration_id tidak ditemukan.', [], 400);
        }

        try {
            $baseUploadUrl = site_url('member/file/show?path=');

            $data = $this->memberFormModel->getFormResponseData($eventRegistrationID);

            return json_ok($data); // Kembalikan data payload_json

        } catch (\Exception $e) {
            log_message('error', '[MemberFormController] Gagal memuat data: ' . $e->getMessage());
            return json_fail('Terjadi kesalahan internal saat memuat data.', [], 500);
        }
    }

    public function kandidatList()
    {
        // Pastikan ini adalah request AJAX
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403, 'Forbidden');
        }

        $model = new KandidatPesertaModel();
        $list = $model->getDataTables();
        $data = [];
        $no = $this->request->getPost('start');

        foreach ($list as $kandidat) {
            $cb = '<input type="checkbox" class="row-check" data-id="' . $kandidat->id . '">';
            $no++;
            $row = [];
            $row[] = $cb;
            $row[] = $no;
            $row[] = '[' . $kandidat->kode_event . '] - ' . $kandidat->kode_group;
            $row[] = esc($kandidat->email);
            $row[] = esc($kandidat->nama);
            $row[] = ui_action_btns($kandidat->id);

            $data[] = $row;
        }

        $output = [
            'draw' => $this->request->getPost('draw'),
            'recordsTotal' => $model->countAll(),
            'recordsFiltered' => $model->countFiltered(),
            'data' => $data,
            'csrf' => ['key' => csrf_token(), 'hash' => csrf_hash()],
        ];

        // Kirim output dalam format JSON
        return $this->response->setJSON($output);
    }
    public function kandidatDetail($id)
    {
        if (!$this->request->isAJAX()) {
            return json_fail('Hanya request AJAX yang diizinkan.', [], 403);
        }

        $data = $this->kandidatPesertaModel->find($id);
        if (!$data) {
            return json_fail('Data tidak ditemukan.', [], 404);
        }

        // Ambil event_id dari group untuk mengisi select event
        $group = $this->grupEventModel->find($data['data_event_groups_id']);
        $data['event_id'] = $group['event_id'] ?? null;

        return json_ok($data);
    }

    // FUNGSI INI DIGUNAKAN UNTUK CREATE DAN UPDATE
    public function kandidatStore()
    {
        if (!$this->request->isAJAX()) {
            return json_fail('Hanya request AJAX yang diizinkan.', [], 403);
        }

        $payload = $this->request->getPost();

        // Hapus event_id, karena tidak disimpan di tabel kandidat_peserta
        unset($payload['event_id']);

        $id = $this->request->getPost('id') ?? null;

        if ($this->kandidatPesertaModel->save($payload) === false) {
            return json_fail('Validasi Gagal', $this->kandidatPesertaModel->errors(), 422);
        }

        $message = 'Kandidat berhasil ditambahkan.';
        $newId = $id ? $id : $this->kandidatPesertaModel->getInsertID();

        if ($id) {
            $message = 'Kandidat berhasil diperbarui.';
        }

        $newData = $this->kandidatPesertaModel->find($newId); // Ambil data baru/terupdate
        return json_ok($newData, $message);
    }

    // Metode kandidatEdit() DIHAPUS karena digabung ke kandidatStore()


    public function kandidatDelete()
    {
        $kandidatID = $this->request->getPost('id');
        if ($kandidatID === null) {
            $raw = $this->request->getJSON(true);         // array assoc
            $kandidatID  = $raw['id'] ?? null;
        }
        //dd($kandidatID);
        $findRegistration = $this->kandidatPesertaModel->findKandidatRegistration($kandidatID);

        if ($findRegistration->er_id) {
            return json_fail('peserta sudah registrasi event' . $findRegistration->registration_code, [], 422);
        } else {
            $delete = $this->kandidatPesertaModel->delete(['id' => $kandidatID]);
            return json_ok([], 'berhasil dihapus');
        }
    }

    public function eventOption()
    {
        // event options
        // Ambil hanya template yang aktif, dan hanya kolom id & name
        $options = $this->eventModel
            ->select('id, kode_event, nama_event')
            ->where('status_event', 'active')
            ->orderBy('nama_event', 'asc')
            ->findAll();

        return json_ok($options);
    }

    public function eventGroupOptionByEventId($eventID)
    {
        $options = $this->grupEventModel->where('event_id', $eventID)->findAll();
        return json_ok($options);
    }

    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'no.');
        $sheet->setCellValue('B1', 'nama');
        $sheet->setCellValue('C1', 'email');

        // Contoh baris
        $sheet->setCellValue('A2', '1');
        $sheet->setCellValue('B2', 'Nama Peserta');
        $sheet->setCellValue('C2', 'email@example.com');

        $writer = new Xlsx($spreadsheet);

        $filename = 'template_kandidat_peserta.xlsx';
        $this->response->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->response->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"');
        $this->response->setHeader('Cache-Control', 'max-age=0');

        ob_start();
        $writer->save('php://output');
        $excelOutput = ob_get_clean();

        return $this->response->setBody($excelOutput);
    }

    public function importKandidat()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid method',
            ])->setStatusCode(ResponseInterface::HTTP_METHOD_NOT_ALLOWED);
        }

        $eventId = $this->request->getPost('data_event_groups_id');
        $file    = $this->request->getFile('file');

        if (!$eventId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Group Event wajib dipilih.',
                'errors'  => ['data_event_groups_id' => 'Group Event wajib dipilih.']
            ])->setStatusCode(ResponseInterface::HTTP_UNPROCESSABLE_ENTITY);
        }

        if (!$file || !$file->isValid()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'File tidak ditemukan atau tidak valid.'
            ])->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST);
        }

        // Validasi ekstensi
        $ext = strtolower($file->getExtension());
        if (!in_array($ext, ['xlsx', 'xls', 'csv'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Format file harus .xlsx, .xls, atau .csv.'
            ])->setStatusCode(ResponseInterface::HTTP_UNSUPPORTED_MEDIA_TYPE);
        }

        // Baca spreadsheet
        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getTempName());
            $sheet       = $spreadsheet->getActiveSheet();
            $rows        = $sheet->toArray(null, true, true, true);
        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal membaca file: ' . $e->getMessage(),
            ])->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST);
        }

        // Proses baris (mulai dari baris 2; baris 1 = header)
        $model   = new KandidatPesertaModel();
        $errors  = [];
        $payload = [];

        // Ambil email existing untuk event ini (sekali saja untuk efisiensi)
        $existing = $model->select('email')
            ->where('data_event_groups_id', $eventId)
            ->findAll();
        $existingEmails = array_flip(array_map('strtolower', array_column($existing, 'email')));

        $rownum = 0;
        foreach ($rows as $i => $r) {
            $rownum++;
            if ($i == 1) continue; // header

            $nama  = trim((string)($r['B'] ?? ''));
            $email = trim((string)($r['C'] ?? ''));

            // Lewati baris kosong total
            if ($nama === '' && $email === '') continue;

            // Validasi
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = ['row' => $i, 'reason' => 'Email kosong/tidak valid'];
                continue;
            }

            $emailLower = strtolower($email);

            // Skip jika duplikat di payload
            if (isset($payload[$emailLower])) {
                $errors[] = ['row' => $i, 'reason' => 'Duplikat di file'];
                continue;
            }

            // Skip jika sudah ada di DB untuk event ini
            if (isset($existingEmails[$emailLower])) {
                $errors[] = ['row' => $i, 'reason' => 'Sudah terdaftar di event ini'];
                continue;
            }

            $payload[$emailLower] = [
                'nama'     => $nama ?: null,
                'email'    => $email,
                'event_id' => (int)$eventId,
                'created_at' => date('Y-m-d H:i:s'),
            ];
        }

        $inserted = 0;

        if (!empty($payload)) {
            // insert batch (chunk aman)
            $chunks = array_chunk(array_values($payload), 500);
            foreach ($chunks as $ch) {
                try {
                    $model->insertBatch($ch);
                    $inserted += count($ch);
                } catch (\Throwable $e) {
                    // Jika unique constraint kena di tengah, tandai gagal umum
                    $errors[] = ['row' => '-', 'reason' => 'Batch insert error: ' . $e->getMessage()];
                }
            }
        }

        $resp = [
            'success'  => true,
            'message'  => 'Import selesai.',
            'data'     => [
                'inserted' => $inserted,
                'skipped'  => count($errors),
                'errors'   => $errors,
            ],
            'csrf' => [
                'key'  => csrf_token(),
                'hash' => csrf_hash(),
            ],
        ];

        // 201 jika ada yang ter-insert, 200 jika tidak ada insert (semua skip)
        $code = $inserted > 0 ? ResponseInterface::HTTP_CREATED : ResponseInterface::HTTP_OK;
        return $this->response->setJSON($resp)->setStatusCode($code);
    }
}
/* location : web\app\Modules\DataEvent\Controllers\PesertaEventController.php */