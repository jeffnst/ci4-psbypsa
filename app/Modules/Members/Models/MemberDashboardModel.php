<?php

namespace App\Modules\Members\Models;

use CodeIgniter\Model;

use App\Modules\Members\Models\MemberEventModel;
use App\Modules\Members\Models\MemberKandidatEventModel;
use App\Modules\Members\Models\MemberEventGroupModel;
class MemberDashboardModel extends Model
{
    protected $MemberEventModel, $MemberKandidatEventModel, $MemberEventGroupModel;
    public function __construct() {
        parent::__construct();
        
        $this->MemberEventGroupModel = new MemberEventGroupModel();
        $this->MemberEventModel = new MemberEventModel();
        $this->MemberKandidatEventModel = new MemberKandidatEventModel();
    }

    protected $table = 'data_event_registrations';
    

    public function findEventMember($eventCode){
        return $this->where('event_code', $eventCode)->findAll();
    }

    public function findEventById($id){
        return $this->MemberEventModel->findEventById($id);
    }

    public function findEventByGroupId($groupEventID){
        $result = $this->MemberEventGroupModel->findEventGroupDetailByid($groupEventID);
        return $result;
    }

    // Variabel untuk DataTables
     /* head table:
            0: checkbox No.,
            1: Event (kode_event - nama_event. deskripsi),
            2: Schedule event,
            3: status,
            4: aksi */
    private $column_order = [
        null,                   // 1: No (tidak bisa diurutkan)
        'de.kode_event',        
        'de.start_event',      
        'er.status',   
        null                   
    ];

    private $column_search = [ 'de.kode_event',  'de.start_event'];
    private $order = ['de.id' => 'DESC'];

    public function _baseQueryEventMember($where=[]){
        /* 
            SELECT kp.email, kp.data_event_groups_id, de.kode_event, de.nama_event, de.deskripsi_event, de.start_event, de.stop_event, de.status_event, der.member_id, der.registration_status, der.registration_code FROM kandidat_peserta kp 
            LEFT JOIN data_event_groups deg ON kp.data_event_groups_id = deg.id
            LEFT JOIN data_events de ON deg.event_id = de.id 
            LEFT JOIN members me ON kp.email = me.email
            LEFT JOIN data_event_registrations der ON der.member_id = me.id;

            =====

            SELECT `kp`.`email`, `kp`.`data_event_groups_id`, `de`.`kode_event`, `de`.`nama_event`, `de`.`deskripsi_event`, `de`.`start_event`, `de`.`stop_event`, `de`.`status_event`, `er`.`member_id`, `er`.`status`, `er`.`registration_code`
            FROM `kandidat_peserta` AS `kp`
            LEFT JOIN `data_event_groups` AS `deg` ON `kp`.`data_event_groups_id` = `deg`.`id`
            LEFT JOIN `data_events` AS `de` ON `deg`.`event_id` = `de`.`id`
            LEFT JOIN `members` AS `me` ON `kp`.`email` = `me`.`email`
            LEFT JOIN `event_registrations` AS `er` ON `er`.`member_id` = `me`.`id` AND `kp`.`data_event_groups_id` = er.group_id
            WHERE 
            `kp`.`deleted_at` IS NULL
            ORDER BY `de`.`id` DESC;
        */
            $query = $this->db->table('kandidat_peserta AS kp')
            ->select('kp.email, kp.data_event_groups_id, de.kode_event, de.nama_event, de.deskripsi_event, de.start_event, de.stop_event, de.status_event, er.member_id, er.status as registration_status, er.registration_code')
            ->join('data_event_groups AS deg','kp.data_event_groups_id = deg.id', 'left')
            ->join('data_events AS de', 'deg.event_id = de.id','left')
            ->join('members AS me', 'kp.email = me.email','left')
            ->join('event_registrations AS er', 'er.member_id = me.id AND `kp`.`data_event_groups_id` = er.group_id ','left')
            ->where($where)
            ->where('kp.deleted_at', null);
            

        return $query;
    }

/**
 * Fungsi untuk mengambil data event yang diikuti oleh member
 * berdasarkan kode event yang dicari oleh member
 *
 * @return array
 */
    public function getDataTablesEventMember($memberEmail=''){
       
        $builder = $this->_baseQueryEventMember(array('kp.email' => $memberEmail));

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
            $builder->limit($length, $start);
        }

        return $builder->get()->getResult();
    }

     /**
     * Method untuk menghitung total record yang terfilter
     */
    public function countFiltered($memberEmail='')
    {
        $builder = $this->_baseQueryEventMember();
        $searchValue = service('request')->getPost('search')['value'];
        if ($searchValue) {
            $builder->groupStart();
            foreach ($this->column_search as $item) {
                $builder->orLike($item, $searchValue);
            }
            $builder->groupEnd();
        }
        if($memberEmail){
            $builder->where(array('kp.email' => $memberEmail));
        }
        return $builder->countAllResults();
    }

    /**
     * Method untuk menghitung total semua record
     */
    public function countAll($memberEmail='')
    {
        $builder = $this->_baseQueryEventMember();
        $builder->where('kp.deleted_at', null);
         if($memberEmail){
            $builder->where(array('kp.email' => $memberEmail));
        }
        return $builder->countAllResults();
    }

    public function cekKandidatByEmail($email=''){
        $builder = $this->_baseQueryEventMember(array('kp.email' => $email));
        return $builder->get()->getResult();
    }

    

}