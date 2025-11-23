<?php

namespace App\Modules\Members\Models;

use CodeIgniter\Model;

class MemberKandidatEventModel extends Model
{
    protected $table            = 'kandidat_peserta';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = ['nama','email','data_event_groups_id'];

    protected $useTimestamps = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [
        'nama'        => 'required|min_length[3]|max_length[100]',
        'email'      => 'required|valid_email',
        'event_id'      => 'required|integer'
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    public function getKandidatEventByEventGroupId($eventGroupID) {
        return $this->where('data_event_groups_id', $eventGroupID)->findAll();
    }
    public function getKandidatEventByEmail($email){
        return $this->where('email', $email)->findAll();
    }

    public function getKandidatEventByEventGroupIdAndEmail($eventGroupID, $email) {
        return $this->where('data_event_groups_id', $eventGroupID)->where('email', $email)->findAll();
    }
}

