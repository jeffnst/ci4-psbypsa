<?php
namespace App\Modules\AppConfiguration\Models;

use CodeIgniter\Model;

class PackageModel extends Model
{
    protected $table            = 'form_packages';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true; // Otomatis menggunakan deleted_at

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Kolom yang diizinkan untuk diisi/diupdate
    protected $allowedFields = [
        'code',
        'name',
        'template_id',
        'version',
        'schema_json',
        'ui_config_json',
        'is_locked',
    ];

    // Aturan Validasi
    protected $validationRules = [
        'id'             => 'permit_empty|is_natural_no_zero',
        'code'           => 'required|min_length[3]|max_length[100]|is_unique[form_packages.code,id,{id}]',
        'name'           => 'required|min_length[3]',
        'template_id'    => 'required|is_natural_no_zero',
        'version'        => 'required|is_natural_no_zero',
        'is_locked'      => 'required|in_list[0,1]',
        'schema_json'    => 'permit_empty|valid_json',
        'ui_config_json' => 'permit_empty|valid_json',
    ];

    // Pesan Error Validasi
    protected $validationMessages = [
        'code' => [
            'required'  => 'Kode Package harus diisi.',
            'is_unique' => 'Kode Package sudah ada.',
        ],
        'name' => [
            'required' => 'Nama Package harus diisi.',
        ],
        'template_id' => [
            'required' => 'Template harus dipilih.',
        ],
        'is_locked' => [
            'required' => 'Status Kunci harus dipilih.',
        ],
        'schema_json' => [
            'valid_json' => 'Schema harus dalam format JSON yang valid.'
        ],
        'ui_config_json' => [
            'valid_json' => 'UI Config harus dalam format JSON yang valid.'
        ]
    ];
}