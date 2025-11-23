<?php

namespace App\Modules\MasterData\Models;

use CodeIgniter\Model;

class MasterDataModel extends Model
{
    protected $table = 'masterdata';
    protected $primaryKey = 'id';
    protected $allowedFields = [];
    
    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}