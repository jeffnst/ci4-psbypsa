<?php

namespace App\Modules\Members\Models;

use CodeIgniter\Model;

class MemberEventGroupModel extends Model
{
    protected $table            = 'data_event_groups';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields    =  [];

    protected $useTimestamps = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;



    private function _baseQueryEventGroupDetail($where){
         /* 
            SELECT deg.uuid event_group_uuid , de.uuid as event_uuid, deg.kode_group, deg.nama_group, deg.deskripsi_group, deg.form_package_id, de.kode_event, de.nama_event, de.deskripsi_event, de.start_event, de.stop_event, de.start_form, de.stop_form, de.jenis_event, de.need_cbt, de.need_interview, de.jenis_pendaftaran_event, de.maksimal_member, de.client_id, fp.code, fp.name, fp.template_id, fp.schema_json, fp.ui_config_json, ft.view_path, ft.name, ft.description_templates, ft.preview_route FROM data_event_groups deg 
            LEFT JOIN data_events de ON deg.event_id = de.id 
            LEFT JOIN form_packages fp ON deg.form_package_id = fp.id 
            LEFT JOIN form_templates ft ON fp.template_id = ft.id;
        
        */

            $query = $this->from('data_event_groups deg')
            ->select('deg.id, deg.event_id, deg.uuid event_group_uuid , de.uuid as event_uuid, deg.kode_group, deg.nama_group, deg.deskripsi_group, deg.form_package_id, de.kode_event, de.nama_event, de.deskripsi_event, de.start_event, de.stop_event, de.start_form, de.stop_form, de.jenis_event, de.need_cbt, de.need_interview, de.jenis_pendaftaran_event, de.maksimal_member, de.client_id, fp.code, fp.name, fp.template_id, fp.schema_json, fp.ui_config_json, ft.view_path, ft.name, ft.description_templates, ft.preview_route')
            ->join('data_events de','deg.event_id = de.id','left')
            ->join('form_packages fp','deg.form_package_id = fp.id','left')
            ->join('form_templates ft','fp.template_id = ft.id','left')
            ->where($where);
            return $query;

    }
    public function findEventGroupDetailByid($id){
        $where = array('deg.id'=>$id);
        return  $this->_baseQueryEventGroupDetail($where)->first();
       

    }

    public function findEventGroupDetailByUUID($uuid){
        $where = array('deg.uuid'=>$uuid);
        $findByuuid = $this->_baseQueryEventGroupDetail($where);
        return $findByuuid->first();
    }
}