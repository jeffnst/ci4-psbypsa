<?php

namespace App\Modules\DataTest\Models;

use CodeIgniter\Model;

class DataTestModel extends Model
{
    protected $table = 'datatest';
    protected $primaryKey = 'id';
    protected $allowedFields = [];
    
    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}