<?php

namespace App\Modules\DataEvent\Models;

use CodeIgniter\Model;

class EventRegistrationModel extends Model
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

    // Variabel untuk DataTables
    private $column_order = [
    null,                   // 0: Checkbox (tidak bisa diurutkan)
    null,                   // 1: No (tidak bisa diurutkan)
    'er.registration_code',
    'de.kode_event',        // 2: Kode Event
    'mem.email',             // 3: Email
    'mem.fullname',              // 4: Nama
    'er.status',
    null                    // 5: Aksi (tidak bisa diurutkan)
    ];
    private $column_search = [ 'de.kode_event',  'mem.email','mem.fullname'];
    private $order = ['er.id' => 'DESC'];


    public function  _baseQueryEventRegistration() {
        /* 
        SELECT er.id, er.event_id, er.group_id, er.member_id, er.registration_code, er.status, de.kode_event, de.nama_event, deg.kode_group, deg.nama_group, mem.fullname, mem.email FROM event_registrations er LEFT JOIN data_events de ON er.event_id = de.id LEFT JOIN data_event_groups deg ON er.group_id = deg.id LEFT JOIN members mem ON er.member_id = mem.id;
        
        
        */
        $builder =$this->db->table($this->table .' AS er')
        ->select(' er.id, er.event_id, er.group_id, er.member_id, er.registration_code, er.status, de.kode_event, de.nama_event, deg.kode_group, deg.nama_group, mem.fullname, mem.email')
        ->join('data_events de', 'er.event_id = de.id', 'left')
        ->join('data_event_groups deg ',' er.group_id = deg.id','left')
        ->join('members mem ',' er.member_id = mem.id','left')
       
        ->where('er.deleted_at', null);

        return $builder;
    }

    /**
 * Fungsi untuk mengambil data event yang diikuti oleh member
 * berdasarkan kode event yang dicari oleh member
 *
 * @return array
 */
    public function getDataTablesEventRegistration(){
       
        $builder = $this->_baseQueryEventRegistration();

        // Handle Searching
        $searchValue = service('request')->getPost('search')['value'];
        if ($searchValue) {
            $builder->groupStart();
            foreach ($this->column_search as $item) {
                $builder->orLike($item, $searchValue);
            }
            $builder->groupEnd();
        }

        // handle ordering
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
            $builder->limit((int) $length, (int) $start);
        }
        $builder->groupBy('');
        
         
       return  $builder->get()->getResult();
        // write_log('pesertalist','query : '. $builder->getLastQuery());
        // return $builder;
    }

     /**
     * Method untuk menghitung total record yang terfilter
     */
    public function countFiltered()
    {
        $builder = $this->_baseQueryEventRegistration();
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
        $builder = $this->_baseQueryEventRegistration();
        $builder->where('er.deleted_at', null);
        return $builder->countAllResults();
    }

}