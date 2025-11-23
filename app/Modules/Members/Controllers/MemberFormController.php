<?php
namespace App\Modules\Members\Controllers;

use App\Controllers\BaseController;
use App\Modules\Members\Models\MemberFormModel;
use CodeIgniter\API\ResponseTrait;
use Exception;

class MemberFormController extends BaseController
{
    use ResponseTrait;
    protected $request;
    protected $session;
    protected $memberFormModel;
    protected $registrationId; 
    private $schema ;
    


    public function __construct()
    {
        $this->memberFormModel = new MemberFormModel();
        $this->session = session();
        // Muat ID ini sekali untuk digunakan di semua fungsi
        $this->memberId = $this->session->get('auth.id'); 
        $this->registrationId = $this->session->get('event.registration_id');
    }

    public function index($eventGroupUuid='')
    {
        if(!$eventGroupUuid || $eventGroupUuid == '')
        {
            return redirect()->to('/member/dashboard');
        }
       
        $memberSession = array(
            'email' => $this->session->get('auth.email'),
            'id' => $this->session->get('auth.id')
        );
        // cari event berdasarkan uuid
        $event = $this->memberFormModel->CheckMemberToJointByEventGroupUUID($memberSession,$eventGroupUuid);

        if($event['status'] == 'error')
        {
            $this->session->setFlashdata('error_message', $event['message']);
            return redirect()->to('/member/dashboard');
        }else{
            $eventData = $event['data'];
            $packagesID = $eventData['form_package_id'];
            $formPackages = $this->memberFormModel->findTemplateByPackageId($packagesID);

            // set session
            $sess = array(
                'event_id' => $eventData['event_id'],
                'form_package_id' => $packagesID,
                'event_group_uuid' => $eventGroupUuid,
                'event_group_id' => $eventData['event_group_id']
            );
            $this->session->set('event', $sess);

            // buat kode registrasi dan insert ke table event_registration
             $eventRegistration = $this->memberFormModel->getEventRegistrationByGroupIdAndMemberId($eventData['event_group_id'], $memberSession['id']);

             if(!$eventRegistration || $eventRegistration == ''){
                $registrationCode = $this->memberFormModel->generateRegistrationCode($eventData['event_id']);
                $data = array(
                    'group_id' => $eventData['event_group_id'],
                    'event_id' => $eventData['event_id'],
                    'member_id' => $memberSession['id'],
                    'status' => 'pending',
                    'registration_code' => $registrationCode,
                    'registered_at' => date('Y-m-d H:i:s')

                );
                $addEventRegistration = $this->memberFormModel->upsertEventRegistrationByGroupIdAndMemberId(null, $data);
                $sess['registration_id'] = $addEventRegistration;

                $this->session->set('event', $sess);

             } else {
                $registrationCode = $eventRegistration['registration_code'];
                $sess['registration_id'] = $eventRegistration['id'];
                $this->session->set('event', $sess);
                
             }

             $this->registrationId = $sess['registration_id'];
           
           


            // jika pendaftaran berhasil, tampilkan form
            return view($this->resolveFormViewName($formPackages->tpl_view), [
                'registration_code' => $registrationCode ?? 'N/A',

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

    
   /**
     * Endpoint AJAX untuk menyimpan data form atau collection
     */
    public function saveForm()
    {
        if (!$this->request->isAJAX()) {
            return json_fail('Hanya request AJAX yang diizinkan.', [], 400);
        }

        // Ambil ID dari session DI DALAM fungsi
        $this->registrationId = $this->session->get('event.registration_id');
        
        // Validasi sesi
        if (empty($this->memberId) || empty($this->registrationId)) {
            return json_fail('Sesi tidak valid. Tidak dapat menemukan ID Member atau ID Registrasi.', [], 400);
        }

        $formName = $this->request->getPost('form_name');
        $formType = $this->request->getPost('form_type'); // 'forms' or 'collections'
        $itemId = $this->request->getPost('item_id'); // Untuk edit collection
        $postData = $this->request->getPost(); // Ambil semua data POST sekali

        if (empty($formName) || empty($formType)) {
            return json_fail('form_name dan form_type diperlukan.', [], 400);
        }

        // 1. Dapatkan Aturan Validasi (sekarang termasuk tipe field)
        $schemaRules = $this->getValidationRules($formName, $formType);
        if (empty($schemaRules)) {
             log_message('error', "Validation rules not found or schema missing for '$formName'.");
             return json_fail("Skema untuk '$formName' tidak ditemukan.", [], 404);
        }

        // --- VALIDASI BARU MENGGUNAKAN LOGIKA _path ---
        $rulesToValidate = []; // Ini adalah aturan final yang akan dijalankan
        
        foreach ($schemaRules as $fieldName => $ruleInfo) {
            if (!is_array($ruleInfo)) {
                 log_message('error', "[saveForm] Struktur aturan validasi tidak valid untuk field '$fieldName'. Tipe: " . gettype($ruleInfo) . ". Melewati field ini.");
                 continue;
            }

            $rulesString = $ruleInfo['rules'] ?? '';
            $fieldType = $ruleInfo['type'] ?? 'text';
            $fieldLabel = $ruleInfo['label'] ?? $fieldName;
            
            if ($fieldType === 'file') {
                // --- Ini adalah field file ---
                $file = $this->request->getFile($fieldName);
                $oldPath = $postData[$fieldName . '_path'] ?? null;

                $fileIsEmpty = (!$file || $file->getError() === UPLOAD_ERR_NO_FILE);
                $pathIsEmpty = empty($oldPath);

                if ($fileIsEmpty && $pathIsEmpty) {
                    // Keduanya kosong. File baru tidak diupload, file lama tidak ada.
                    // Terapkan aturan asli (termasuk 'required' atau 'uploaded')
                    if (!empty($rulesString)) {
                        $rulesToValidate[$fieldName] = [
                            'rules' => $rulesString,
                            'label' => $fieldLabel
                        ];
                    }
                } else if (!$fileIsEmpty) {
                    // Ada file BARU yang diupload.
                    // Hapus 'required' (karena file ada), tapi pertahankan sisa aturan (max_size, ext_in).
                    // 'uploaded' akan lolos, jadi kita bisa hapus juga agar tidak bentrok.
                    $newRules = preg_replace('/\|?required\|?/', '|', $rulesString);
                    $newRules = preg_replace('/\|?uploaded\[.*?\]\|?/', '|', $newRules);
                    $newRules = trim(str_replace('||', '|', $newRules), '|');
                    
                    if (!empty($newRules)) {
                         $rulesToValidate[$fieldName] = [
                            'rules' => $newRules,
                            'label' => $fieldLabel
                         ];
                    }
                } else {
                    // $fileIsEmpty (true) tapi $pathIsEmpty (false)
                    // File lama ada. Tidak perlu validasi field ini.
                    // Lewati (jangan tambahkan ke $rulesToValidate).
                }

            } else {
                // --- Ini adalah field teks, radio, textarea, dll ---
                // Terapkan aturan validasi asli
                if (!empty($rulesString)) {
                    $rulesToValidate[$fieldName] = [
                        'rules' => $rulesString,
                        'label' => $fieldLabel
                    ];
                }
            }
        }
        // --- AKHIR VALIDASI BARU ---

        // 2. Lakukan Validasi
        
        // --- TAMBAHAN LOG UNTUK DIAGNOSIS ---
        log_message('debug', "[saveForm] Aturan validasi yang akan dijalankan untuk form '$formName': " . json_encode($rulesToValidate));
        
        if (!empty($rulesToValidate) && !$this->validate($rulesToValidate)) {
            // Jika log di atas kosong, validasi dilewati. Jika tidak kosong tapi lolos, data Anda salah.
            log_message('error', "[saveForm] Validasi GAGAL. Errors: " . json_encode($this->validator->getErrors()));
            return json_fail('Validasi gagal.', $this->validator->getErrors(), 400);
        }

        // 3. Dapatkan data Sesi untuk path file
        $eventUuid = $this->session->get('event.event_group_uuid') ?? 'default-event';
        $eventCode = preg_replace('/[^a-zA-Z0-9_-]/', '', $eventUuid);

        // 4. Kumpulkan Data (Files dan Post)
        $validatedData = [];
        $allSchemaFields = array_keys($schemaRules); // Ambil semua field dari skema

        foreach ($allSchemaFields as $field) {
            
            // Cek file
            $file = $this->request->getFile($field);

            if ($file && $file->isValid() && !$file->hasMoved()) {
                // --- FILE BARU DIUNGGAH ---
                try {
                    $filePath = $this->_handleFileUpload(
                        $file, 
                        $field, 
                        $this->memberId,
                        $this->registrationId, 
                        $eventCode 
                    );
                    $validatedData[$field] = $filePath;

                } catch (\Exception $e) {
                    log_message('error', '[saveForm] File Upload Gagal: ' . $e->getMessage());
                    return json_fail('Gagal mengunggah file: ' . $e->getMessage(), [], 500);
                }
                
            } else if (isset($postData[$field])) {
                // --- DATA TEKS (atau radio, select, dll) ---
                
                // --- PERBAIKAN: Hapus filter_var ---
                // Kita biarkan data mentah (raw) masuk.
                // Model Anda (JSON_MERGE_PATCH) akan meng-escape-nya saat disimpan ke DB.
                // Ini akan mempertahankan HTML di 'textarea' dan tidak merusak 'text' biasa.
                $validatedData[$field] = $postData[$field];
                
            } else if (isset($postData[$field . '_path'])) {
                 // --- GUNAKAN FILE LAMA (_path) ---
                 $validatedData[$field] = $postData[$field . '_path'];
            }
        }
        
        // 5. Simpan ke Database
        $itemIdResult = null;
        try {
            if ($formType === 'forms') {
                $this->memberFormModel->saveFormResponse($this->registrationId, $formName, $validatedData);
            } elseif ($formType === 'collections') {
                $result = $this->memberFormModel->saveFormCollectionItem($this->registrationId, $formName, $validatedData, $itemId);
                $itemIdResult = $result['itemId']; 
              
            } else {
                return json_fail("Tipe form '$formType' tidak valid.", [], 400);
            }
        } catch (\Exception $e) {
            log_message('error', '[MemberFormController] Gagal menyimpan data: ' . $e->getMessage());
            return json_fail('Terjadi kesalahan internal saat menyimpan data.', [], 500);
        }

        // Kirim kembali respons sukses
        return json_ok([
           
            'itemId' => $itemIdResult 
        ],'Data berhasil disimpan');
    }
    

    /**
     * Membaca skema JSON dari database
     */
    public function getSchema()
    {
        if ($this->schema !== null) {
            return $this->schema;
        }

        $formPackagesId = $this->session->get('event.form_package_id');
        if (empty($formPackagesId)) {
             log_message('error', "Skema JSON tidak bisa dimuat: event.form_package_id tidak ada di session.");
             return null;
        }

        // Implementasi Caching (Redis/File)
        $cache = \Config\Services::cache();
        $cacheKey = 'schema_form_pkg_' . $formPackagesId;

        $schemaJson = $cache->get($cacheKey);

        if ($schemaJson === null) {
            // CACHE MISS
            log_message('debug', "getSchema: Cache miss. Mengambil skema dari DB (Key: $cacheKey)");
            $eventFormPackages = $this->memberFormModel->findTemplateByPackageId($formPackagesId);
            if (!$eventFormPackages || empty($eventFormPackages->schema_json)) {
                log_message('error', "Skema JSON tidak ditemukan di database untuk package_id: $formPackagesId");
                return null;
            }
            $schemaJson = $eventFormPackages->schema_json;
            
            // Simpan ke cache
            $cache->save($cacheKey, $schemaJson, 3600); // Cache 1 jam
        } else {
            // CACHE HIT
            log_message('debug', "getSchema: Skema dimuat dari cache (Key: $cacheKey)");
        }
        
        $this->schema = json_decode($schemaJson, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            log_message('error', "Skema JSON tidak valid (Key: $cacheKey): " . json_last_error_msg());
            $this->schema = null;
            if ($schemaJson !== null) { $cache->delete($cacheKey); } // Hapus cache rusak
            return null;
        }

        return $this->schema;
    }

    /**
     * Mendapatkan aturan validasi DARI SKEMA (sekarang termasuk tipe)
     */
    private function getValidationRules($formName, $formType)
    {
        $schemaData = $this->getSchema(); 

        if (empty($schemaData) || empty($schemaData['schema']) || !isset($schemaData['schema'])) {
            log_message('error', 'getValidationRules: Skema JSON tidak valid atau key "schema" tidak ditemukan.'); 
            return [];
        }
        
        $rules = [];
        $searchKey = ($formType === 'forms') ? 'forms' : 'collections'; 

        foreach ($schemaData['schema'] as $tab) {
            if (isset($tab[$searchKey]) && is_array($tab[$searchKey])) {
                foreach ($tab[$searchKey] as $formOrCollection) {
                    if (isset($formOrCollection['name']) && $formOrCollection['name'] === $formName) {
                        if (isset($formOrCollection['fields']) && is_array($formOrCollection['fields'])) {
                            foreach ($formOrCollection['fields'] as $field) {
                                if (isset($field['name'])) { // Ambil semua field
                                    $rules[$field['name']] = [
                                        'rules' => $field['rules'] ?? '', 
                                        'label' => $field['label'] ?? $field['name'],
                                        'type'  => $field['type'] ?? 'text' 
                                    ];
                                }
                            }
                        }
                        return $rules; // [fieldName => ['rules'=>..., 'label'=>..., 'type'=>...]]
                    }
                }
            }
        }
        log_message('error', "getValidationRules: Tidak ada rules yang ditemukan untuk formName: $formName");
        return $rules;
    }

     /**
     * FUNGSI BARU: Endpoint AJAX untuk DataTables
     */
    public function getCollectionData()
    {
        if (!$this->request->isAJAX()) {
             return $this->response
                        ->setStatusCode(400)
                        ->setJSON(['status' => 'error', 'message' => 'Hanya request AJAX yang diizinkan.']);
        }
        
        if (empty($this->registrationId)) {
             return $this->response
                        ->setStatusCode(400)
                        ->setJSON(['status' => 'error', 'message' => 'Sesi tidak valid.']);
        }
        
        $collectionName = $this->request->getGet('collection'); // Ambil dari parameter GET
        if (empty($collectionName)) {
             return $this->response
                        ->setStatusCode(400)
                        ->setJSON(['status' => 'error', 'message' => 'Nama koleksi diperlukan.']);
        }

        try {
           
                 $items = $this->memberFormModel->getCollectionItems($this->registrationId, $collectionName);
         
           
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
    public function loadFormData()
    {
        if (!$this->request->isAJAX()) {
            return json_fail('Hanya request AJAX yang diizinkan.', [], 400);
        }
        if (empty($this->registrationId)) {
             return json_fail('Sesi tidak valid atau registration_id tidak ditemukan.', [], 400);
        }

        try {
            $baseUploadUrl = site_url('member/file/show?path=');
            $data = $this->memberFormModel->getFormResponseData($this->registrationId);
            return json_ok($data); // Kembalikan data payload_json
        
        } catch (\Exception $e) {
            log_message('error', '[MemberFormController] Gagal memuat data: ' . $e->getMessage());
            return json_fail('Terjadi kesalahan internal saat memuat data.', [], 500);
        }
    }

    /**
     * ENDPOINT BARU: Menghapus item dari collection
     */
    public function deleteCollectionItem()
    {
        if (!$this->request->isAJAX()) {
            return json_fail('Hanya request AJAX yang diizinkan.', [], 400);
        }
        
        // Validasi sesi
        if (empty($this->memberId) || empty($this->registrationId)) {
            return json_fail('Sesi tidak valid.', [], 400);
        }
        
        $collectionName = $this->request->getPost('collection_name');
        $itemId = $this->request->getPost('item_id');

        if (empty($collectionName) || empty($itemId)) {
            return json_fail('collection_name dan item_id diperlukan.', [], 400);
        }

        try {
            // 1. Hapus item dari database JSON
            $result = $this->memberFormModel->deleteCollectionItem($this->registrationId, $collectionName, $itemId);
            $deletedData = $result['deleted_data']; // Ambil data item yang dihapus

            // 2. Hapus file fisik (jika ada)
            if (!empty($deletedData)) {
                // Cek skema untuk menemukan field file
                $rules = $this->getValidationRules($collectionName, 'collections');
                 
                foreach ($rules as $fieldName => $ruleInfo) {
                    if (!is_array($ruleInfo)) {
                         log_message('error', "[deleteCollectionItem] Struktur aturan validasi tidak valid untuk field '$fieldName'. Tipe: " . gettype($ruleInfo) . ". Melewati field ini.");
                         continue; // Lewati jika bukan array
                    }
                    if ($ruleInfo['type'] === 'file' && !empty($deletedData[$fieldName])) {
                        // Jika ini field file dan ada path-nya, hapus
                        $this->_deleteFile($deletedData[$fieldName]);
                    }
                }
            }
            
            return json_ok(['success' => true, 'message' => 'Item berhasil dihapus.']);

        } catch (\Exception $e) {
            log_message('error', '[deleteCollectionItem] Gagal menghapus: ' . $e->getMessage());
            return json_fail('Gagal menghapus item: ' . $e->getMessage(), [], 500);
        }
    }


    /**
     * HELPER BARU: Menghapus file fisik dari writable
     */
    private function _deleteFile($relativePath)
    {
        if (empty($relativePath)) {
            return false;
        }

        try {
            // Pastikan path aman (tidak mengandung '..')
            if (strpos($relativePath, '..') !== false) {
                log_message('error', "[_deleteFile] Deteksi Path Traversal: $relativePath");
                return false;
            }
            
            // Bangun path lengkap ke file di folder writable
            $fullPath = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'members' . DIRECTORY_SEPARATOR 
                        . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
            
            if (file_exists($fullPath)) {
                unlink($fullPath); // Hapus file
                return true;
            }
        } catch (\Exception $e) {
            log_message('error', "[_deleteFile] Gagal menghapus file $relativePath: " . $e->getMessage());
        }
        return false;
    }


    /**
     * FUNGSI HELPER BARU UNTUK MENANGANI UPLOAD FILE
     *
     * @param \CodeIgniter\Files\File $file Objek file dari $this->request->getFile()
     * @param string $fieldName Nama field (cth: 'foto', 'bukti_bayar')
     * @param int $memberId ID user yang login
     * @param int $registrationId ID registrasi event
     * @param string $eventCode Kode unik event
     * @return string Path relatif file untuk disimpan di DB
     * @throws \Exception
     */
    private function _handleFileUpload($file, $fieldName, $memberId, $registrationId, $eventCode)
    {
        // 1. Tentukan Path Folder
        // Struktur: writable/uploads/members/[member_id]/[registration_id]/
        $uploadPath = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'members' 
                      . DIRECTORY_SEPARATOR . $memberId 
                      . DIRECTORY_SEPARATOR . $registrationId;

        // 2. Buat Nama File (sesuai permintaan Anda)
        // Format: [field_name]-[kode_event]-[kodeunik].[ext]
        $uniqueCode = substr(bin2hex(random_bytes(10)), 0, 8); // 8-char unik
        $newFileName = sprintf('%s-%s-%s.%s',
            $fieldName,    // 'foto' atau 'bukti_bayar'
            $eventCode,    // 'PPDS-2025-0003' (atau UUID)
            $uniqueCode,   // 'a1b2c3d4'
            $file->getExtension()
        );

        // 3. Pindahkan File
        // move() akan otomatis membuat folder ($uploadPath) jika belum ada
        if (!$file->move($uploadPath, $newFileName)) {
            // Gagal move
            throw new \Exception('Gagal memindahkan file yang diunggah: ' . $file->getErrorString());
        }

        // 4. Kembalikan path RELATIF untuk disimpan di DB
        // Kita simpan path relatif dari folder 'members'
        $relativePath = $memberId . '/' . $registrationId . '/' . $newFileName;
        
        // Ganti \ dengan / untuk konsistensi di DB (standar web)
        return str_replace(DIRECTORY_SEPARATOR, '/', $relativePath);
    }

    /**
     * FUNGSI BARU: "Penjaga" File (Gatekeeper)
     * Menampilkan file dari WRITEPATH jika user diizinkan
     */
    public function showFile()
    {
        $path = $this->request->getGet('path');
        
        // Ambil ID member dari sesi
        $sessionMemberId = (string) $this->session->get('auth.id'); 
        $sessionAdmin = (string) $this->session->get('auth.guard') == 'admin'? true: false;
        
        // TODO: Tambahkan logika admin
        // $sessionIsAdmin = $this->session->get('auth.is_admin') ?? false;

        if (empty($path) || empty($sessionMemberId)) {
            log_message('error', "[showFile] Gagal: Path atau ID Sesi kosong.");
            return $this->failForbidden('Akses ditolak');
        }

        // Security: Mencegah Path Traversal
        // Memastikan path tidak mengandung '..' atau '\'
        if (strpos($path, '..') !== false || strpos($path, '\\') !== false) {
             log_message('error', "[showFile] Gagal: Deteksi Path Traversal: $path");
            return $this->failForbidden('Akses ditolak.');
        }

        // Security Check: Apakah user ini pemilik file?
        // Kita cek apakah path-nya dimulai dengan ID member.
        // (Misal: "123/456/ijazah.pdf" dimulai dengan "123")
        
        // TODO: Tambahkan '|| $sessionIsAdmin' jika admin boleh melihat semua
       if (!str_starts_with($path, $sessionMemberId . '/') && !$sessionAdmin) {
            
            log_message('error', "[showFile] Gagal: Otorisasi. User $sessionMemberId mencoba akses $path");
            return $this->failForbidden('Anda tidak diizinkan mengakses file ini.');
        }
        
        // Buat path file di server
        $fullPath = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'members' . DIRECTORY_SEPARATOR . $path;

        if (!file_exists($fullPath)) {
            log_message('error', "[showFile] Gagal: File tidak ditemukan di $fullPath");
            return $this->failNotFound('File tidak ditemukan.');
        }

        // Tampilkan file (inline di browser)
        $mime = mime_content_type($fullPath);
        return $this->response
                    ->setContentType($mime)
                    ->setBody(file_get_contents($fullPath));
        
        // Alternatif (Download paksa):
        // return $this->response->download($fullPath, null);
    }


}
/* location : web\app\Modules\Members\Controllers\MemberFormController.php */