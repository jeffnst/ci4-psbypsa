<?php

namespace App\Modules\DataEvent\Models;

use CodeIgniter\Model;

class PsikologEventAssignmentModel extends Model
{
    protected $table            = 'event_interview_assignments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = ['uuid','event_registration_id','psikolog_user_id', 'notes', 'status','interview_at'];

    protected $useTimestamps = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [
        'event_registration_id'         => 'required|is_natural_no_zero',
        'psikolog_user_id'              => 'required|is_natural_no_zero',
        'status'                        => 'required|in_list[pending,completed,canceled]',
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;


    public function _baseQuery(){
    
    /* 

    SELECT eia.id, eia.event_registration_id, eia.psikolog_user_id, eia.status, eia.interview_at, eia.notes, users.fullname, users.email, mem.fullname as member_name, mem.email as member_email, deg.kode_group, de.kode_event FROM event_interview_assignments eia right JOIN event_registrations er ON eia.event_registration_id = er.id LEFT JOIN users ON users.id = eia.psikolog_user_id LEFT JOIN members mem ON mem.id = er.member_id LEFT JOIN data_event_groups deg ON deg.id = er.group_id LEFT JOIN data_events de ON de.id = er.event_id;
    
    */

    
    $builder = $this->db->table($this->table .' as eia');
    $builder->select('eia.id, eia.event_registration_id, eia.psikolog_user_id, eia.status, eia.interview_at, eia.notes, users.fullname, users.email, mem.fullname as member_name, mem.email as member_email, deg.kode_group, de.kode_event,  er.registration_code, er.event_id, er.member_id,  er.id as er_id, er.member_id, er.event_id, er.group_id')
    ->join('event_registrations er', 'eia.event_registration_id = er.id', 'right')
    ->join('users', 'users.id = eia.psikolog_user_id', 'left')
    ->join('members mem', 'mem.id = er.member_id', 'left')
    ->join('data_event_groups deg', 'deg.id = er.group_id', 'left')
    ->join('data_events de', 'de.id = er.event_id', 'left');
    return $builder;
    }

    



    public function getDataTables()
    {
        $builder = $this->_baseQuery();

        // Handle Searching
        $searchValue = service('request')->getPost('search')['value'];
        if ($searchValue) {
            $builder->groupStart();
            foreach ($this->column_search as $item) {
                $builder->orLike($item, $searchValue);
            }
            $builder->groupEnd();
        }

        // Handle Ordering
        $order = service('request')->getPost('order');
        if ($order) {
            $columnIndex = $order[0]['column'];
            $columnName = $this->column_order[$columnIndex];
            $dir = $order[0]['dir'];
            $builder->orderBy($columnName, $dir);
        } else if ($this->order) {
            $order = $this->order;
            $builder->orderBy(key($order), $order[key($order)]);
        }
        
        // Handle Pagination
        $length = service('request')->getPost('length');
        $start = service('request')->getPost('start');
        if ($length != -1) { // -1 berarti "tampilkan semua"
            $builder->limit($length, $start);
        }

        return $builder->get()->getResult();
    }

     /**
     * Method untuk menghitung total record yang terfilter
     */
    public function countFiltered()
    {
        $builder = $this->_baseQuery();
        $searchValue = service('request')->getPost('search')['value'];
        if ($searchValue) {
            $builder->groupStart();
            foreach ($this->column_search as $item) {
                $builder->orLike($item, $searchValue);
            }
            $builder->groupEnd();
        }
        return $builder->countAllResults();
    }

    /**
     * Method untuk menghitung total semua record
     */
    public function countAll()
    {
        $builder = $this->db->table($this->table);
        $builder->where('deleted_at', null);
        return $builder->countAllResults();
    }

    

}