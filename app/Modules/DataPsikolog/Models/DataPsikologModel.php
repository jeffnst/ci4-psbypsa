<?php

namespace App\Modules\DataPsikolog\Models;

use CodeIgniter\Model;

class DataPsikologModel extends Model
{
    protected $table = 'datapsikolog';
    protected $primaryKey = 'id';
    protected $allowedFields = [];
    
    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}