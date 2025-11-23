<?php
namespace App\Modules\Login\Models;

use CodeIgniter\Model;

class AdminUserModel extends Model
{
    protected $table          = 'users';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
protected $allowedFields  = ['uuid','fullname','email', 'email_verified_at','password','no_whatsapp','status','created_at','updated_at','deleted_at'];
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
}
