<?php

namespace App\Modules\DataPeserta\Models;

use CodeIgniter\Model;

class DataPesertaModel extends Model
{
    protected $table = 'datapeserta';
    protected $primaryKey = 'id';
    protected $allowedFields = [];
    
    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}