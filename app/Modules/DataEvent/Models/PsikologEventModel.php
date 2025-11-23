<?php

namespace App\Modules\DataEvent\Models;

use CodeIgniter\Model;

class PsikologEventModel extends Model
{
    protected $table            = 'event_psikolog';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = ['uuid','users_id','data_events_id'];

    protected $useTimestamps = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [
        'id'                    => 'permit_empty|is_natural_no_zero',
        'users_id'              => 'required|check_composite_unique[event_psikolog.users_id.data_events_id]',
        'data_events_id'        => 'required|is_natural_no_zero',
    ];
    protected $validationMessages = [
        'users_id' => [
            'check_composite_unique' => 'Psikolog tersebut sudah terdaftar pada  event ini.', // <-- TAMBAHKAN INI
            'required' => 'Pilih Psikolog',
        ],
        'data_events_id' => [
            'required' => 'Pilih  Event',
        ],
    ];
    protected $skipValidation     = false;

     // Variabel untuk DataTables
    private $column_order = [
    null,                   // 0: Checkbox (tidak bisa diurutkan)
    null,                   // 1: No (tidak bisa diurutkan)
    
    'de.kode_event',        // 2: Kode Event
    'users.email',             // 3: Email
    'users.fullname',              // 4: Nama
    
    null                    // 5: Aksi (tidak bisa diurutkan)
    ];
    private $column_search = [ 'de.kode_event',  'users.email','users.fullname'];
    private $order = ['ep.id' => 'DESC'];

    public function _baseQueryPsikologEvent($var = '')
    {
            
            /* 
            SELECT ep.id, ep.users_id, ep.data_event_groups_id, usersfullname, usersemail, deg.event_id, deg.kode_group, de.nama_event, de.kode_event FROM event_psikolog AS ep LEFT JOIN members AS mem ON ep.users_id = usersid LEFT JOIN data_event_groups AS deg ON ep.event_groups_id = deg.id LEFT JOIN data_events AS de ON deg.event_id = de.id;
            
            */
            $builder = $this->db->table($this->table .' as ep');
            $builder->select('ep.id, ep.users_id, ep.data_events_id, users.fullname, users.email,  de.nama_event, de.kode_event');
            $builder->join('users','ep.users_id = users.id', 'left');
           
            $builder->join('data_events AS de','ep.data_events_id = de.id', 'left');
            $builder->where('ep.deleted_at', null); // Hanya ambil data yang tidak terhapus (soft delete)
            return $builder;
            
    }
    

     /**
     * Method utama untuk server-side processing DataTables
     */
    public function getDataTables()
    {
        $builder = $this->_baseQueryPsikologEvent();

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
        $builder = $this->_baseQueryPsikologEvent();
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

    

    public function deleteByID($id){

        /* TODO: 
        cek apakah user sudah ditugaskan pada event dan sudah melakukan wawancara
        jika sudah, maka tidak dapat dihapus lagi,
        jika belum, maka bisa dihapus 
        
        */
        return $this->where('id',$id)->delete();
    }

    public function findPsikologByEventID($eventID){
        $builder = $this->db->table('event_psikolog as ep');
        $builder->select('ep.id, ep.users_id, ep.data_events_id, users.fullname, users.email');
        $builder->join('users','ep.users_id = users.id', 'left');
        $builder->where('ep.data_events_id', $eventID);
        $builder->where('ep.deleted_at', null);
        return $builder->get()->getResult();
    }

}