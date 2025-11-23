<?php
namespace App\Modules\AppConfiguration\Models;

use CodeIgniter\Model;
class JenisFormModel extends Model
{
    protected $table = 'form_templates';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useSoftDeletes   = true;
    protected $returnType       = 'array';
    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $allowedFields = [
        'code',
        'name',
        'is_active',
        'view_path',
        'description_templates',
        'preview_route',

        'created_at',
        'updated_at',
        'deleted_at',
    ];

    // Validasi server-side
    protected $validationRules = [
        'id'                        => 'permit_empty|is_natural_no_zero',
        'code'                      =>  'required|min_length[3]|max_length[100]|is_unique[form_templates.code,id,{id}]',
        'name'                      => 'required|min_length[3]',
        'is_active'                 => 'required|in_list[0,1]',
        'view_path'                 => 'required',
        'description_templates'     => 'permit_empty',
        'preview_route'             => 'permit_empty',
    ];

    protected $validationMessages = [
        'code' => [
            'is_unique' => 'Kode Jenis Form sudah ada.',
            'required'  => 'Kode Jenis Form harus diisi.',
        ],
        'name' => [
            'required' => 'Nama Jenis Form harus diisi.',
        ],
        'view_path' => [
            'required' => 'View Path harus diisi.',
        ],
        'description_templates' => [
            'required' => 'Deskripsi Template harus diisi.',
        ],
        'preview_route' => [
            'required' => 'Preview Route harus diisi.',
        ],
        'is_active' => [
            'required' => 'Status harus dipilih.',
            'in_list'  => 'Status harus dipilih.',
        ],
    ];

}

/* End of file: JenisFormModel.php */