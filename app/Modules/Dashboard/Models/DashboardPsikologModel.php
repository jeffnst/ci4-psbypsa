<?php

namespace App\Modules\Dashboard\Models;

use CodeIgniter\Model;

class DashboardPsikologModel extends Model
{
    protected $table            = 'items';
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

     // Variabel untuk DataTables
    private $columnOrder = [
   
    null,                   // 1: No (tidak bisa diurutkan)
    'er.registration_code',        // 2: Kode Event
     'mem.fullname',              // 4: Nama
    'mem.email',             // 3: Email
   ' de.kode_event',
    null                    // 5: Aksi (tidak bisa diurutkan)
    ];
    private $columnSearch = [ 'de.kode_event',  'mem.email','mem.fullname'];
    private $order = ['eia.id' => 'DESC'];



    public function  _baseQueryDashboardJadwalWawancara() {
        /* 
        SELECT eia.id, eia.status, eia.interview_at, er.registration_code, users.fullname, users.email, mem.fullname as member_name, mem.email as member_email, deg.kode_group, deg.nama_group, de.kode_event, de.nama_event, de.status_event, er.id as registration_id FROM event_interview_assignments eia 
        LEFT JOIN event_registrations er ON eia.event_registration_id = er.id 
        LEFT JOIN users ON eia.psikolog_user_id = users.id 
        LEFT JOIN members mem ON er.member_id = mem.id 
        LEFT JOIN data_event_groups deg ON er.group_id = deg.id
        LEFT JOIN data_events de ON deg.event_id = de.id;
        
        */

        $builder = $this->db->table('event_interview_assignments eia');

                // 1. Tentukan kolom (SELECT)
                $builder->select('
                eia.id, eia.status, eia.interview_at,
                er.registration_code,
                users.fullname, users.email,
                mem.fullname as member_name, mem.email as member_email,
                deg.kode_group, deg.nama_group,
                de.kode_event, de.nama_event, de.status_event,
                er.id as registration_id
                ');

                // 2. Tambahkan semua LEFT JOIN
                $builder->join('event_registrations er', 'eia.event_registration_id = er.id', 'left');
                $builder->join('users', 'eia.psikolog_user_id = users.id', 'left');
                $builder->join('members mem', 'er.member_id = mem.id', 'left');
                $builder->join('data_event_groups deg', 'er.group_id = deg.id', 'left');
                $builder->join('data_events de', 'deg.event_id = de.id', 'left');
                $builder->where('de.status_event', 'active');
                return $builder;
        
    }

     public function dashboardDatatablesJadwalWawancaraByPsikologID($id=null)
    {
          $builder = $this->_baseQueryDashboardJadwalWawancara();
          $builder->where('eia.psikolog_user_id', $id);
          $searchValue = service('request')->getPost('search')['value'];
        if ($searchValue) {
            $builder->groupStart();
            foreach ($this->$columnSearch as $item) {
                $builder->orLike($item, $searchValue);
            }
            $builder->groupEnd();
        }

        // Handle Ordering
        $order = service('request')->getPost('order');
        if ($order) {
                $columnIndex = $order[0]['column'];
                $columnName = $this->$columnOrder[$columnIndex];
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

      public function countFiltered()
    {
        $builder = $this->_baseQueryDashboardJadwalWawancara();
        $searchValue = service('request')->getPost('search')['value'];
        if ($searchValue) {
            $builder->groupStart();
            foreach ($this->$columnSearch as $item) {
                $builder->orLike($item, $searchValue);
            }
            $builder->groupEnd();
        }
        return $builder->countAllResults();
    }

    /**
     * Method untuk menghitung total semua record
     */
    public function countAll($userID)
    {
        $builder = $this->db->table('event_interview_assignments')->where('psikolog_user_id',$userID);
        $builder->where('deleted_at', null);
        return $builder->countAllResults();
    }

    public function getRegistrationIDByPsikologAssignmentID($id)
    {
            $builder = $this->db->table('event_interview_assignments');
            $builder->where('id', $id);
           return $builder->get()->getRow();
            
    }
}