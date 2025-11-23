<?php

namespace App\Modules\DataEvent\Models;

use CodeIgniter\Model;

class DetailFormPesertaModel extends Model
{
    protected $table            = 'event_registrations';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = ['name','description','status'];

    protected $useTimestamps = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [
        'name'        => 'required|min_length[3]|max_length[100]',
        'description' => 'permit_empty|max_length[500]',
        'status'      => 'required|in_list[active,inactive]'
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

public function getDetailFormByRegistrationId($registrationId=''){
   
        /* 
        SELECT er.id, er.event_id, er.group_id, er.registration_code, deg.kode_group, deg.nama_group, fp.code, fp.schema_json, ft.view_path, ft.code as template_code FROM event_registrations er 
        LEFT JOIN data_event_groups deg ON er.group_id = deg.id
        LEFT JOIN form_packages fp ON deg.form_package_id = fp.id
        LEFT JOIN form_templates ft ON fp.template_id = ft.id;
                
        */

        $regID = (int)$registrationId;
        $builder = $this->db->table('event_registrations as er');
        $builder->select('er.id, er.event_id, er.group_id, er.registration_code, deg.kode_group, deg.nama_group, fp.code, fp.schema_json, ft.view_path, ft.code as template_code');
        $builder->join('data_event_groups deg', 'er.group_id = deg.id', 'left');
        $builder->join('form_packages fp', 'deg.form_package_id = fp.id', 'left');
        $builder->join('form_templates ft', 'fp.template_id = ft.id', 'left');  
        $builder->where('er.id', $registrationId);
        return $builder->get()->getRow();
    
}
}