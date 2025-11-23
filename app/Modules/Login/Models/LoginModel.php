<?php

namespace App\Modules\Login\Models;

use CodeIgniter\Model;

class LoginModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = [];
    
    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * Mengambil data user berdasarkan username atau email.
     * @param string $identifier
     * @return array|null
     */
    public function getUserByUsername(string $identifier)
    {
        return $this->where('username', $identifier)                    
                    ->first();
    }
}