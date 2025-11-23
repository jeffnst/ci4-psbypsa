<?php

namespace App\Modules\Login\Models;

use CodeIgniter\Model;

class MemberModel extends Model
{
    protected $table         = 'members';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true; // butuh kolom created_at, updated_at (TIMESTAMP/Datetime)
    protected $allowedFields = ['uuid', 'fullname', 'no_whatsapp', 'email', 'password',
         'status_member','avatar_url' ,'email_verified_at','whatsapp_verified_at', 'created_at', 'updated_at', 'deleted_at'];

    protected $useSoftDeletes = true;
    
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = []; // gunakan validasi di Controller agar pesan bisa kustom ID
    protected $validationMessages = [];

    protected $beforeInsert = ['normalizeEmail'];

    protected function ensureId(array $data)
    {
        if (empty($data['data']['id'])) {
            $data['data']['id'] = bin2hex(random_bytes(16)); // fallback, controller sudah kasih UUID
        }
        return $data;
    }

    protected function normalizeEmail(array $data)
    {
        if (!empty($data['data']['email'])) {
            $data['data']['email'] = strtolower($data['data']['email']);
        }
        return $data;
    }
}
