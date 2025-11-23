<?php

namespace App\Modules\Dashboard\Models;

use CodeIgniter\Model;

class DashboardModel extends Model
{
    protected $table = 'dashboard';
    protected $primaryKey = 'id';
    protected $allowedFields = [];
    
    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Variabel untuk DataTables
    private $columnOrderPendaftaranHariIni = [
   
    null,                   // 1: No (tidak bisa diurutkan)
    'er.registration_code',        // 2: Kode Event
    'mem.email',             // 3: Email
    'mem.fullname',              // 4: Nama
    null                    // 5: Aksi (tidak bisa diurutkan)
    ];
    private $columnSearchPendaftaranHariIni = [ 'de.kode_event',  'mem.email','mem.fullname'];
    private $orderPendaftaranHariIni = ['er.id' => 'DESC'];

   


    public function _baseQueryPendaftaranHariIni($var = '')
    {
          /*  SELECT er.id, er.event_id, er.group_id, er.member_id, er.registration_code, er.status, de.kode_event, de.nama_event, deg.kode_group, deg.nama_group, mem.fullname, mem.email, er.registered_at FROM event_registrations er LEFT JOIN data_events de ON er.event_id = de.id LEFT JOIN data_event_groups deg ON er.group_id = deg.id LEFT JOIN members mem ON er.member_id = mem.id */

        $builder =$this->db->table('event_registrations AS er')
        ->select(' er.id, er.event_id, er.group_id, er.member_id, er.registration_code, er.status, de.kode_event, de.nama_event, deg.kode_group, deg.nama_group, mem.fullname, mem.email')
        ->join('data_events de', 'er.event_id = de.id', 'left')
        ->join('data_event_groups deg ',' er.group_id = deg.id','left')
        ->join('members mem ',' er.member_id = mem.id','left')
       
        ->where('er.deleted_at', null)
        ->where('er.registered_at', 'CURDATE()', false);

        return $builder;
    }

    

    public function _baseQueryDashboardJadwalEventAdmin($var = '')
    {
        // tampilkan data sebulan kedepan
        $builder = $this->db->table('data_events');
        $builder->select('*'); 
        $builder->where('start_event >=', 'CURDATE()', false);
        // Hingga 30 hari ke depan
        $builder->where('start_event <=', 'CURDATE() + INTERVAL 30 DAY', false);
        return $builder->get()->getResult();
    }
        
    public function dashboardJadwalEvent()
    {
           return $this->_baseQueryDashboardJadwalEventAdmin();
    }

    public function getDashboardMainCard($var = '')
    {
            # code...
    }

    public function dataTablesPendaftaranHariIni(){
        $builder = $this->_baseQueryPendaftaranHariIni();
         // Handle Searching
        $searchValue = service('request')->getPost('search')['value'];
        if ($searchValue) {
            $builder->groupStart();
            foreach ($this->$columnSearchPendaftaranHariIni as $item) {
                $builder->orLike($item, $searchValue);
            }
            $builder->groupEnd();
        }

        // Handle Ordering
        $order = service('request')->getPost('order');
        if ($order) {
                $columnIndex = $order[0]['column'];
                $columnName = $this->$columnOrderPendaftaranHariIni[$columnIndex];
            $dir = $order[0]['dir'];
            $builder->orderBy($columnName, $dir);
        } else if ($this->orderPendaftaranHariIni) {
            $order = $this->orderPendaftaranHariIni;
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

     public function countFilteredPendaftaranHariIni()
    {
        $builder = $this->_baseQueryPendaftaranHariIni();
        $searchValue = service('request')->getPost('search')['value'];
        if ($searchValue) {
            $builder->groupStart();
            foreach ($this->$columnSearchPendaftaranHariIni as $item) {
                $builder->orLike($item, $searchValue);
            }
            $builder->groupEnd();
        }
        return $builder->countAllResults();
    }

    /**
     * Method untuk menghitung total semua record
     */
    public function countAllPendaftaranHariIni()
    {
        $builder = $this->db->table('event_registrations')->where('registered_at', date('Y-m-d'));
        $builder->where('deleted_at', null);
        return $builder->countAllResults();
    }


   

    
}