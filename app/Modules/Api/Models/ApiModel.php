<?php

namespace App\Modules\Api\Models;

use CodeIgniter\Model;

class ApiModel extends Model
{
    protected $table = 'api';
    protected $primaryKey = 'id';
    protected $allowedFields = [];
    
    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}