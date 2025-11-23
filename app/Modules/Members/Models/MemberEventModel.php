<?php

namespace App\Modules\Members\Models;

use CodeIgniter\Model;
//use App\Modules\Members\Models\EventDataModel;
//use App\Modules\Members\Models\ScheduleDataModel;

class MemberEventModel extends Model
{
    protected $table            = 'data_events';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = [];

    protected $useTimestamps = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    public function __construct()
    {
        parent::__construct();
    }

    public function findEventById($id)
    {
        return $this->where('id', $id)->first();
    }
    
    public function findEventByCode($code){
        return $this->where('kode_event', $code)->first();
    }

    public function findEventByUUID($uuid){
        return $this->where('uuid', $uuid)->first();
    }

    public function checkEventByDateTime($dateTime){
        return $this->where('start_event <=', $dateTime)->where('stop_event >=', $dateTime)->first();
    }
}