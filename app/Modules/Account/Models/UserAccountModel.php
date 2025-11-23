<?php

namespace App\Modules\Account\Models;

use CodeIgniter\Model;

class UserAccountModel extends Model
{
   
    
    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    protected $useSoftDeletes = true;
    protected $deletedField   = 'deleted_at';

    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;

    protected $returnType       = 'array';
    protected $allowedFields    = ['uuid','fullname', 'email', 'password','no_whatsapp', 'level', 'status_user', 'created_at', 'updated_at'];

   

    public function hashPassword(?string $plain): ?string
    {
        if (!$plain) return null;
        return password_hash($plain, PASSWORD_DEFAULT);
    }

    public function getAllPsikologUserOptions(){
        $this->select('id, fullname');
        $this->where('level','psikolog');  
        return $this->findAll();
    }
}