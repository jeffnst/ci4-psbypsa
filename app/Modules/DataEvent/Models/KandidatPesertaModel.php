<?php

namespace App\Modules\DataEvent\Models;

use CodeIgniter\Model;

class KandidatPesertaModel extends Model
{
    protected $table            = 'kandidat_peserta';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = ['nama', 'email', 'data_event_groups_id'];

    protected $useTimestamps   = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [
        'email'    => 'required|valid_email|max_length[191]|is_unique[kandidat_peserta.email,id,{id},data_event_groups_id,{data_event_groups_id}]',
        'data_event_groups_id' => 'required|is_natural_no_zero',
        'nama'     => 'permit_empty|max_length[191]',
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;


    // Variabel untuk DataTables
    private $column_order = [
        null,                   // 0: Checkbox (tidak bisa diurutkan)
        null,                   // 1: No (tidak bisa diurutkan)
        'de.kode_event',        // 2: Kode Event
        'kp.email',             // 3: Email
        'kp.nama',              // 4: Nama
        null                    // 5: Aksi (tidak bisa diurutkan)
    ];
    private $column_search = ['de.kode_event',  'kp.email', 'kp.nama'];
    private $order = ['kp.id' => 'DESC'];

    private function _getBaseQuery()
    {
        // Gunakan alias 'kp' untuk kandidat_peserta dan 'de' untuk data_events
        $builder = $this->db->table($this->table . ' as kp');
        $builder->select('kp.id, kp.nama, kp.email, de.kode_event, deg.kode_group');
        $builder->join('data_event_groups deg', 'kp.data_event_groups_id = deg.id', 'left');
        $builder->join('data_events as de', 'de.id = deg.event_id', 'left'); // LEFT JOIN untuk jaga-jaga jika event terhapus
        $builder->where('kp.deleted_at', null); // Hanya ambil data yang tidak terhapus (soft delete)
        return $builder;
    }

    /**
     * Method utama untuk server-side processing DataTables
     */
    public function getDataTables()
    {
        $builder = $this->_getBaseQuery();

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
        $builder = $this->_getBaseQuery();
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

    public function findKandidatRegistration($kandidatID = 0)
    {
        /* 
            SELECT kp.id, kp.nama, kp.email, mb.id mb_id, mb.fullname, er.id as er_id, er.registration_code FROM kandidat_peserta kp LEFT JOIN members mb ON kp.email = mb.email LEFT JOIN event_registrations er ON mb.id = er.member_id;
        */

        $builder = $this->from($this->table . ' kp');
        $builder->select('kp.id, kp.nama, kp.email, mb.id mb_id, mb.fullname, er.id as er_id, er.registration_code')
            ->join('members mb', 'kp.email = mb.email', 'left')
            ->join('event_registrations er', 'mb.id = er.member_id', 'left')
            ->where('kp.id', $kandidatID);
        return $builder->get()->getRow();

        //dd($builder->getLastQuery());

    }

    public function deleteKandidatByID($id)
    {
        return $this->delete(['id' => $id]);
    }
}
