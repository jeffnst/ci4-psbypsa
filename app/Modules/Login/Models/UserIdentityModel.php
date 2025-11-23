<?php
namespace App\Modules\Login\Models;

use CodeIgniter\Model;

class UserIdentityModel extends Model
{
    protected $table      = 'user_identities';
    protected $primaryKey = 'id';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;

    protected $allowedFields = [
        'user_id','provider','provider_uid','email','access_token','refresh_token','expires_at'
    ];

    protected $returnType = 'array';
}
