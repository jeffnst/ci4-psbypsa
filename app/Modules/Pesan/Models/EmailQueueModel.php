<?php

namespace App\Modules\Pesan\Models;

use CodeIgniter\Model;

class EmailQueueModel extends Model
{
    protected $table            = 'mail_queue';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = ['recipient_email', 'subject', 'body_html', 'body_text', 'cc_json', 'bcc_json', 'attachments_json', 'status', 'last_error', 'tags_json', 'scheduled_at', 'attempts', 'sent_at', 'created_at', 'updated_at', 'deleted_at'];

    protected $useTimestamps = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [
        'recipient_email'  => 'required|valid_email',
        'subject' => 'required|max_length[255]',

    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;
}
