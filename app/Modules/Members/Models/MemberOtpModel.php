<?php

namespace App\Modules\Members\Models;

use CodeIgniter\Model;

class MemberOtpModel extends Model
{
    protected $table            = 'otp';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

   // Field yang boleh diisi saat insert/update
    protected $allowedFields    = [
        'uuid',
        'otp_recipient',
        'otp_token',
        'otp_expired',
        'otp_provider',
        'used_at',
    ];

    protected $useTimestamps = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [
       
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;
}