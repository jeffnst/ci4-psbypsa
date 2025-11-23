<?php

namespace App\Modules\Pesan\Models;

use CodeIgniter\Model;

class EmailTemplateModel extends Model
{
    protected $table            = 'email_template';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = ['uuid', 'kode_template', 'nama_template', 'body_template'];

    protected $useTimestamps = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [
        'id'                    => 'permit_empty',
        'kode_template'         => 'required|is_unique[email_template.kode_template,id,{id}]|min_length[3]|max_length[100]',
        'nama_template'         => 'required|max_length[200]',
        'body_template'         => 'required'
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;
}
