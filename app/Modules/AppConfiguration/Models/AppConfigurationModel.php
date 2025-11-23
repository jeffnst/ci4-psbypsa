<?php

namespace App\Modules\AppConfiguration\Models;

use CodeIgniter\Model;

class AppConfigurationModel extends Model
{
    protected $table = 'appconfiguration';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useSoftDeletes   = true;
    
    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    
}