<?php
// Modules/Login/Models/OauthIdentityModel.php
namespace App\Modules\Login\Models;

use CodeIgniter\Model;

class OauthIdentityModel extends Model
{
    protected $table          = 'oauth_identities';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;

    protected $allowedFields = [
        'subject_type','subject_id','provider','provider_uid','email',
        'access_token','refresh_token','expires_at'
    ];
}
