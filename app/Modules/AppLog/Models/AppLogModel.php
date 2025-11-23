<?php

namespace App\Modules\AppLog\Models;

use CodeIgniter\Model;

class AppLogModel extends Model
{
    protected $table = 'applog';
    protected $primaryKey = 'id';
    protected $allowedFields = [];
    
    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}