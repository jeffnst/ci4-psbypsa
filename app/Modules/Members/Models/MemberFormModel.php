<?php

namespace App\Modules\Members\Models;

use CodeIgniter\Model;
use App\Modules\Members\Models\MemberEventModel;
use App\Modules\Members\Models\MemberKandidatEventModel;
use App\Modules\Members\Models\MemberEventGroupModel;
use App\Modules\Members\Models\MemberEventRegistrationModel;

class MemberFormModel extends Model
{
    protected $MemberEventGroupModel;
    protected $MemberEventModel;
    protected $MemberKandidatEventModel;
    protected $MemberEventRegistrationModel;

    protected $table            = 'form_responses';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = [
        'registration_id', 
        'package_id', 
        'version', 
        'payload_json', 
        'fullname', 
        'nik', 
        'email', 
        'no_whatsapp', 
        'gender', 
        'dob', 
        'pendidikan_akhir', 
        'city', 
        'submitted_at',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $useTimestamps = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [
        'name'        => 'required|min_length[3]|max_length[100]',
        'description' => 'permit_empty|max_length[500]',
        'status'      => 'required|in_list[active,inactive]'
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    public function __construct()
    {
        parent::__construct();
        $this->MemberEventModel = new MemberEventModel();
        $this->MemberKandidatEventModel = new MemberKandidatEventModel();
        $this->MemberEventGroupModel = new MemberEventGroupModel();
        $this->MemberEventRegistrationModel = new MemberEventRegistrationModel();
    }

    public function findEventByid($id){
       return $this->MemberEventModel->findEventById($id);
    }
    public function findEventByUUID($uuid){
       return $this->MemberEventModel->findEventByUUID($uuid);
    }

    public function findKandidatEventById($id){
       return $this->MemberKandidatEventModel->findKandidatEventById($id);
    } 

    public function findTemplateByPackageId($id){
        /* 
        SELECT fp.code, fp.name, fp.version, fp.schema_json, fp.ui_config_json, ft.code as tpl_code, ft.name as tpl_name, ft.view_path as tpl_view, ft.description_templates as tpl_desc FROM form_packages fp LEFT JOIN form_templates ft on fp.template_id = ft.id;
        
        */
        $query = $this->db->table('form_packages AS fp')
        ->select('fp.code, fp.name, fp.version, fp.schema_json, fp.ui_config_json, ft.code as tpl_code, ft.name as tpl_name, ft.view_path as tpl_view, ft.description_templates as tpl_desc')
        ->join('form_templates AS ft', 'fp.template_id = ft.id','left')
        ->where('fp.id', $id)
        ->get() // Eksekusi query
        ->getFirstRow();

        return $query;
    }
    
    public function CheckMemberToJointByEventUUID($memberSession, $eventUUID) {
        $event = $this->MemberEventModel->findEventByUUID($eventUUID);
        
        if(!$eventUUID || !$event || $event == ''){
            // event tidak ditemukan;
            return array('status' => 'error', 'message' => 'event not found', 'data' => ['error' => 'event_not_found']);
            
        }
        if(!$memberSession['email'] || $memberSession['email'] == ''){
            // email member tidak ditemukan
            return array('status' => 'error', 'message' => 'email member not found', 'data' => ['error' => 'email_session_member_not_found']);
        }

        $eventJenisPendaftaran = $event['jenis_pendaftaran_event'];
        $eventID = $event['id'];
        $eventStartForm = $event['start_form'];
        $eventStopForm = $event['stop_form'];
        $eventFormPackagesID = $event['form_packages_id'];

        if($eventJenisPendaftaran == 'self_closed'){
            // cari member berdasarkan email di tabel kandidat
            $kandidat = $this->MemberKandidatEventModel->getKandidatEventByEventIdAndEmail($eventID, $memberSession['email']);
            if(!$kandidat || $kandidat == ''){
                return array('status' => 'error', 'message' => 'kandidat not found', 'data' => ['error' => 'kandidat_not_found']);
            }
            // jika waktu pendaftaran masih tersedia, ambil konfigurasi formulir dan lakukan pendaftaran;
            if($eventStartForm < date('Y-m-d H:i:s') && $eventStopForm > date('Y-m-d H:i:s')){
                // ambil konfigurasi formulir
                if($eventFormPackagesID == null || $eventFormPackagesID == ''){
                    return array('status' => 'error', 'message' => 'form packages not found', 'data' => ['error' => 'form_packages_not_found']);
                }else{
                   
                    $data = array(
                        'event_id' => $eventID,
                        'member_id' => $memberSession['id'],
                        'form_packages_id' => $eventFormPackagesID,
                        'event_start_form' => $eventStartForm,
                        'event_stop_form' => $eventStopForm,
                        
                    );

                    // ambil konfigurasi formulir
                    return array('status' => 'success', 'message' => 'form packages found', 'data' => $data);

                }

            } else{
                return array('status' => 'error', 'message' => 'pendaftaran telah ditutup', 'data' => ['error' => 'registration_form_expired']);
            }


        } else if($eventJenisPendaftaran == 'self_open'){
            // cari member berdasarkan email di tabel kandidat

        } else if($eventJenisPendaftaran == 'client'){
            // cari member berdasarkan email di tabel kandidat
        }
    }


    public function CheckMemberToJointByEventGroupUUID($memberSession,$eventGroupUuid){
        //dd($eventGroupUuid);
         $eventGroup = $this->MemberEventGroupModel->findEventGroupDetailByUUID($eventGroupUuid);
        //dd($eventGroup);
        if(!$eventGroupUuid || !$eventGroup || $eventGroup == ''){
            // event tidak ditemukan;
            return array('status' => 'error', 'message' => 'event not found', 'data' => ['error' => 'event_not_found']);
            
        }
        if(!$memberSession['email'] || $memberSession['email'] == ''){
            // email member tidak ditemukan
            return array('status' => 'error', 'message' => 'email member not found', 'data' => ['error' => 'email_session_member_not_found']);
        }

        $eventJenisPendaftaran = $eventGroup['jenis_pendaftaran_event'];
        $eventGroupID = $eventGroup['id'];
        $eventStartForm = $eventGroup['start_form'];
        $eventStopForm = $eventGroup['stop_form'];
        $eventFormPackagesID = $eventGroup['form_package_id'];

        if($eventJenisPendaftaran == 'self_closed'){
            // cari member berdasarkan email di tabel kandidat
            $kandidat = $this->MemberKandidatEventModel->getKandidatEventByEventGroupIdAndEmail($eventGroupID, $memberSession['email']);
            if(!$kandidat || $kandidat == ''){
                return array('status' => 'error', 'message' => 'kandidat not found', 'data' => ['error' => 'kandidat_not_found']);
            }
            // jika waktu pendaftaran masih tersedia, ambil konfigurasi formulir dan lakukan pendaftaran;
            if($eventStartForm < date('Y-m-d H:i:s') && $eventStopForm > date('Y-m-d H:i:s')){
                // ambil konfigurasi formulir
                if($eventFormPackagesID == null || $eventFormPackagesID == ''){
                    return array('status' => 'error', 'message' => 'form packages not found', 'data' => ['error' => 'form_packages_not_found']);
                }else{
                   
                    $data = array(
                        'event_id' => $eventGroup['event_id'],
                        'event_group_id' => $eventGroupID,
                        'member_id' => $memberSession['id'],
                        'form_package_id' => $eventFormPackagesID,
                        'event_start_form' => $eventStartForm,
                        'event_stop_form' => $eventStopForm,
                        
                    );

                    //cek registrasi peserta



                    // ambil konfigurasi formulir
                    return array('status' => 'success', 'message' => 'form packages found', 'data' => $data);

                }

            } else{
                return array('status' => 'error', 'message' => 'Masa pengisian formulir telah ditutup', 'data' => ['error' => 'registration_form_expired']);
            }


        } else if($eventJenisPendaftaran == 'self_open'){
            // cari member berdasarkan email di tabel kandidat

        } else if($eventJenisPendaftaran == 'client'){
            // cari member berdasarkan email di tabel kandidat
        }
    }

/**
     * Menyimpan atau memperbarui data form (non-collection) ke `form_responses`.
     * Data digabungkan (merge) ke dalam kolom payload_json.
     */
    public function cxsaveFormResponse($registrationId, $formName, $data)
    {
        $builder = $this->db->table('form_responses');

        // Data untuk payload JSON
      $jsonSetParts = [];
        foreach ($data as $key => $value) {
            $path = '$.' . $formName . '.' . $key;
            // Gunakan $this->db->escape() untuk mengamankan path dan value
            $jsonSetParts[] = $this->db->escape($path);
            $jsonSetParts[] = $this->db->escape($value);
        }

          // Buat string path JSON_SET yang sudah aman
        $jsonUpdateString = 'JSON_SET(IFNULL(payload_json, "{}"), ' . implode(', ', $jsonSetParts) . ')';
        
        // Data flat untuk kolom utama (jika formName 'datadiri')
        $flatData = [];
        if ($formName === 'datadiri') {
             if(isset($data['fullname'])) $flatData['fullname'] = $data['fullname'];
             if(isset($data['gender'])) $flatData['gender'] = $data['gender'];
             if(isset($data['dob'])) $flatData['dob'] = $data['dob'];
             if(isset($data['no_whatsapp'])) $flatData['no_whatsapp'] = $data['no_whatsapp'];
            // Tambahkan field lain jika perlu
        }

        // Cek apakah data sudah ada
        $existing = $builder->where('registration_id', $registrationId)->get()->getRow();

        if ($existing) {
           // Update (Merge JSON)
            // 1. Mulai dengan data flat (bisa kosong jika bukan 'datadiri')
            $updateData = $flatData;
            
            // 2. Tambahkan update payload_json
            // Gunakan RawSql agar CI tidak meng-escape string JSON_SET kita
            $updateData['payload_json'] = new \CodeIgniter\Database\RawSql($jsonUpdateString);

            // 3. Jalankan SATU query update
            $builder->where('id', $existing->id);
            $builder->update($updateData);
            
            write_log('form', 'Final Update Query: ' . print_r($this->db->getLastQuery(), true));


        } else {
            // Insert Baru
            // Buat struktur JSON awal
            $initialJson = [$formName => $data];
            $insertData = array_merge($flatData, [
                'registration_id' => $registrationId,
                'package_id' => session()->get('event.form_package_id'), // Ambil dari session
                'payload_json' => json_encode($initialJson),
                'version' => 1, // Atur versi awal
                'created_at' => date('Y-m-d H:i:s')
            ]);
            $builder->insert($insertData);
        }
    }


    public function saveFormResponse($registrationId, $formName, $data)
    {
        // Builder ini HANYA untuk SELECT
        $selectBuilder = $this->db->table('form_responses');

        // 1. MEMBANGUN STRING JSON_MERGE_PATCH (sesuai query Anda)
        
        // Bagian 1: Buat inner JSON_OBJECT(key, value, key, value...)
        $innerObjectParts = [];
        foreach ($data as $key => $value) {
            $innerObjectParts[] = $this->db->escape($key);
            $innerObjectParts[] = $this->db->escape($value);
        }
        $innerJsonObjectString = 'JSON_OBJECT(' . implode(', ', $innerObjectParts) . ')';

        // Bagian 2: Buat outer JSON_OBJECT(formName, innerObject)
        $newJsonString = 'JSON_OBJECT(' . $this->db->escape($formName) . ', ' . $innerJsonObjectString . ')';

        // Bagian 3: String untuk JSON yang ada (menangani NULL/empty)
        $existingJsonString = "CAST(COALESCE(NULLIF(payload_json,''), JSON_OBJECT()) AS JSON)";

        // Bagian 4: Gabungkan semua
        $jsonUpdateString = "JSON_MERGE_PATCH($existingJsonString, $newJsonString)";

        
        // 2. Siapkan DATA FLAT (HANYA untuk 'datadiri')
        $flatData = [];
        if ($formName === 'datadiri') {
             if(isset($data['fullname'])) $flatData['fullname'] = $data['fullname'];
             if(isset($data['gender'])) $flatData['gender'] = $data['gender'];
             if(isset($data['dob'])) $flatData['dob'] = $data['dob'];
             if(isset($data['no_whatsapp'])) $flatData['no_whatsapp'] = $data['no_whatsapp'];
            // Tambahkan field lain jika perlu
        }

        // 3. Cek apakah data sudah ada (menggunakan $selectBuilder)
        $existing = $selectBuilder->where('registration_id', $registrationId)->get()->getRow();

        if ($existing) {
            // --- KASUS UPDATE (Data sudah ada) ---
            
            // ! BUAT BUILDER BARU KHUSUS UNTUK UPDATE !
            // Ini akan membersihkan state/binding yang terkontaminasi
            $updateBuilder = $this->db->table('form_responses');

            // 1. Set JSON (Raw/Jangan escape)
            // Ini sekarang menggunakan string JSON_MERGE_PATCH Anda
            $updateBuilder->set('payload_json', $jsonUpdateString, false); 
            
            // 2. Set Flat Data (Aman/Escape otomatis)
            if (!empty($flatData)) {
                // Loop manual untuk menghindari bug binding
                foreach ($flatData as $key => $value) {
                    // Set satu per satu (default escape adalah true)
                    $updateBuilder->set($key, $value);
                }
            }
            
            // 3. Set WHERE
            $updateBuilder->where('id', $existing->id);

            // 4. Run Update (tanpa argumen)
            $updateBuilder->update(); 
            
            write_log('form', 'Final Update Query: ' . print_r($this->db->getLastQuery(), true));

        } else {
            // --- KASUS INSERT (Data baru) ---
            
            // ! BUAT BUILDER BARU KHUSUS UNTUK INSERT !
            $insertBuilder = $this->db->table('form_responses');

            // 1. Buat struktur JSON awal
            $initialJson = [$formName => $data];
            
            // 2. Gabungkan $flatData dan $initialJson
            $insertData = array_merge($flatData, [ 
                'registration_id' => $registrationId,
                'package_id' => session()->get('event.form_package_id'), // Ambil dari session
                'payload_json' => json_encode($initialJson), // JSON DISIMPAN
                'version' => 1, 
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            // 3. Insert data (flat + JSON)
            $insertBuilder->insert($insertData);
            
            write_log('form', 'Final Insert Query: ' . print_r($this->db->getLastQuery(), true));
        }
    }
    /**
     * Menyimpan data collection (datatable) ke `form_collections`.
     * Ini selalu berupa insert baru.
     */
    public function saveFormCollection($registrationId, $collectionName, $data)
    {
        $builder = $this->db->table('form_collections');

        $insertData = [
            'registration_id' => $registrationId,
            'collection_name' => $collectionName,
            'item_json'       => json_encode($data),
            'created_at'      => date('Y-m-d H:i:s'),
            'item_order'      => 0 // Anda mungkin perlu logika untuk item_order
        ];

        // Tambahkan data flat untuk optimasi query (sesuai SQL Anda)
        if(isset($data['year'])) $insertData['year'] = $data['year'];
        if(isset($data['institution'])) $insertData['institution'] = $data['institution'];
        if(isset($data['position'])) $insertData['position'] = $data['position'];
        if(isset($data['city'])) $insertData['city'] = $data['city'];

        return $builder->insert($insertData);
    }

    /**
     * Menambah atau mengedit item di tabel form_collections
     * Seluruh item untuk 1 collection disimpan dalam 1 baris (di field item_json)
     *
     * @param int $registrationId
     * @param string $collectionName
     * @param array $itemData Data untuk satu item
     * @param string|null $itemId ID unik item (jika mengedit)
     * @return array
     * @throws Exception
     */
    public function saveFormCollectionItem($registrationId, $collectionName, $itemData, $itemId = null)
    {
        $builder = $this->db->table('form_collections');
        
        // 1. Cari baris koleksi utama
        $collectionRow = $builder->where('registration_id', $registrationId)
                                 ->where('collection_name', $collectionName)
                                 ->get()
                                 ->getRow();
        
        $jsonArray = [];
        $newlyCreatedItemId = null;

        if (!$collectionRow) {
            // === KASUS 1: BARIS KOLEKSI BELUM ADA ===
            // Ini adalah item pertama untuk koleksi ini
            
            // Buat ID unik untuk item
            $newlyCreatedItemId = 'item_' . str_replace('.', '_', microtime(true));
            $itemData['id'] = $newlyCreatedItemId;
            
            // Buat array JSON baru
            $jsonArray[] = $itemData;

            // Siapkan data untuk insert baris koleksi
            $insertData = [
                'registration_id' => $registrationId,
                'collection_name' => $collectionName,
                'item_json'       => json_encode($jsonArray),
                'item_order'      => 0, // item_order tidak lagi relevan per item
                'created_at'      => date('Y-m-d H:i:s')
                // Anda bisa mengisi 'year', 'institution' dll jika diperlukan
            ];

            $builder->insert($insertData);
              
            
            return ['itemId' => $newlyCreatedItemId]; // Kembalikan ID item baru

        } else {
            // === KASUS 2: BARIS KOLEKSI SUDAH ADA ===
            
            // Ambil array JSON yang ada
            $jsonArray = json_decode($collectionRow->item_json, true);
            if (!is_array($jsonArray)) {
                $jsonArray = []; // Inisialisasi jika JSON korup/kosong
            }

            if (empty($itemId)) {
                // --- 2a: TAMBAH ITEM BARU ---
                
                // Buat ID unik baru
                $newlyCreatedItemId = 'item_' . str_replace('.', '_', microtime(true));
                $itemData['id'] = $newlyCreatedItemId;
                
                // Tambahkan data baru ke array
                $jsonArray[] = $itemData;
                
                $itemIdToReturn = $newlyCreatedItemId;

            } else {
                // --- 2b: EDIT ITEM LAMA ---
                $found = false;
                // Loop array dan cari berdasarkan 'id'
                foreach ($jsonArray as $index => $item) {
                    if (isset($item['id']) && $item['id'] == $itemId) {
                        
                        // Update item
                        // array_merge mempertahankan 'id' lama dan menimpa data lain
                        $jsonArray[$index] = array_merge($item, $itemData); 
                        $found = true;
                        break;
                    }
                }

                if (!$found) {
                    // Jika ID tidak ditemukan (seharusnya tidak terjadi),
                    // anggap sebagai item baru
                    $newlyCreatedItemId = 'item_' . str_replace('.', '_', microtime(true));
                    $itemData['id'] = $newlyCreatedItemId;
                    $jsonArray[] = $itemData;
                    $itemIdToReturn = $newlyCreatedItemId;
                } else {
                     $itemIdToReturn = $itemId; // Kembalikan ID yang diedit
                }
            }

            // --- Simpan kembali JSON yang sudah diupdate ---
            $builder->where('id', $collectionRow->id);
            $builder->update(['item_json' => json_encode($jsonArray)]);

            return ['itemId' => $itemIdToReturn];
        }
    }

    /**
     * FUNGSI BARU: Mengambil item dari 'item_json' di tabel form_collections
     */
    public function getCollectionItems(int $registrationId, string $collectionName)
    {
        $builder = $this->db->table('form_collections');
        
        $collectionRow = $builder->where('registration_id', $registrationId)
                                 ->where('collection_name', $collectionName)
                                 ->get()
                                 ->getRow();

        if (!$collectionRow || empty($collectionRow->item_json)) {
            return []; // Kembalikan array kosong jika tidak ada data
        }

        $data = json_decode($collectionRow->item_json, true);

        if (!is_array($data)) {
            return []; // Kembalikan array kosong jika JSON korup
        }

        return $data; // Kembalikan array item
    }

    /**
     * FUNGSI BARU: Mengambil semua data form dari payload_json
     */
    public function getFormResponseData($registrationId)
    {
        $builder = $this->db->table('form_responses');
        $row = $builder->select('payload_json')
                       ->where('registration_id', $registrationId)
                       ->get()
                       ->getRow();

        if (!$row || empty($row->payload_json)) {
            return json_decode('{}', true); // Kembalikan objek kosong
        }
        
        return json_decode($row->payload_json, true); // Kembalikan sebagai array
    }

     /**
     * FUNGSI BARU: Menghapus item dari array JSON di form_collections
     * @return array Data item yang dihapus (untuk menghapus file)
     */
    public function deleteCollectionItem($registrationId, $collectionName, $itemId)
    {
        $builder = $this->db->table('form_collections');
        
        $collectionRow = $builder->where('registration_id', $registrationId)
                                 ->where('collection_name', $collectionName)
                                 ->get()
                                 ->getRow();

        if (!$collectionRow || empty($collectionRow->item_json)) {
            // Tidak ada yang bisa dihapus
            throw new Exception("Data koleksi tidak ditemukan.");
        }

        $jsonArray = json_decode($collectionRow->item_json, true);
        if (!is_array($jsonArray)) {
            return ['deleted_data' => null]; // JSON korup
        }

        $found = false;
        $newJsonArray = [];
        $deletedItemData = null; // Untuk menyimpan data item yang dihapus

        // Loop dan bangun ulang array, lewati item yang akan dihapus
        foreach ($jsonArray as $item) {
            if (isset($item['id']) && $item['id'] == $itemId) {
                $found = true;
                $deletedItemData = $item; // Simpan data item yang akan dihapus
            } else {
                $newJsonArray[] = $item; // Masukkan item yang tidak dihapus
            }
        }

        if (!$found) {
            throw new Exception("Item tidak ditemukan dalam koleksi.");
        }

        // Simpan array JSON yang sudah diperbarui
        $newJsonString = json_encode($newJsonArray);
        
        $builder->where('id', $collectionRow->id);
        $builder->update(['item_json' => $newJsonString]);

        // Kembalikan data item yang dihapus (penting untuk menghapus file)
        return ['deleted_data' => $deletedItemData];
    }


    public function upsertEventRegistrationById($registrationId, $eventId, $data)
    {
        $builder = $this->db->table('event_registrations');
        $existing = $builder->where('registration_id', $registrationId)
                            ->where('event_id', $eventId)
                            ->get()
                            ->getRowArray();

        if ($existing) {
            // Update existing registration
            $builder->where('id', $existing['id']);
            return $builder->update($data);
        } else {
            // Insert new registration
            $data['registration_id'] = $registrationId;
            $data['event_id'] = $eventId;
            return $builder->insert($data);
        }
    }

    public function upsertEventRegistrationByGroupIdAndMemberId($registrationId=null, $data=[])
    {
       
        if ($registrationId) {
           return $this->MemberEventRegistrationModel->update($registrationId, $data);
        } else {
           
           return $this->MemberEventRegistrationModel->insert($data);
        }
    }

    public function getEventRegistrationByGroupIdAndMemberId($groupId, $memberId)
    {
        return $this->MemberEventRegistrationModel->getByGroupIdAndMemberId($groupId, $memberId);
    }

    public function generateRegistrationCode($eventId) {
        return $this->MemberEventRegistrationModel->generateRegistrationCode($eventId);
    }

    public function findEventGroupById($id) {
        return $this->MemberEventGroupModel->find($id);
    }

    public function findFormPackagesById($id) {
        return $this->from('form_packages')->select('*')->where('id', $id)->get()->getRowArray();
    }

}