<?php

namespace App\Modules\DataEvent\Models;

use CodeIgniter\Model;

class GrupEventModel extends Model
{
    protected $table            = 'data_event_groups';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = ['uuid','event_id','kode_group','nama_group', 'deskripsi_group','form_package_id', 'kuota','is_active','created_by'];

    protected $useTimestamps = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [
        'id'                => 'permit_empty|integer',
        'event_id'          => 'required|integer',
        'kode_group'        => 'required|min_length[3]|max_length[100]|is_unique[data_event_groups.kode_group,id,{id}]',
        'nama_group'        => 'required|min_length[3]|max_length[255]',
        'form_package_id'   => 'permit_empty|integer',
        'kuota'             => 'permit_empty|integer'
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;


    public function grupEventDetailById($id)
    {
        // Gunakan builder milik Model ($this)
        

        // 2. Panggil select(), join(), where() langsung
        $this->from('data_event_groups deg');
        $this->select('deg.*, de.kode_event, de.nama_event, fp.code as kode_form_packages');
        $this->join('data_events de', 'deg.event_id = de.id', 'left');
        $this->join('form_packages fp', 'deg.form_package_id = fp.id', 'left');
        $this->where('deg.id', $id);

        // 3. Gunakan first()
        // first() akan mengambil 1 baris data dan mengembalikannya
        // sesuai format $returnType (dalam kasus Anda, 'array').
        // Ini juga akan otomatis menambahkan "AND deg.deleted_at IS NULL"
        return $this->first();
    }

   
}