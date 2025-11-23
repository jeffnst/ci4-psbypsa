<?php

namespace App\Modules\DataEvent\Models;

use CodeIgniter\Model;

class DataEventModel extends Model
{
    protected $table = 'dataevent';
    protected $primaryKey = 'id';
    protected $allowedFields = [];
    
    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}