<?php

namespace App\Modules\DataEvent\Models;

use CodeIgniter\Model;

class DaftarEventModel extends Model
{
    protected $table            = 'data_events';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;

    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields = [
        'uuid',
        'kode_event','nama_event','deskripsi_event',
        'start_event','stop_event',
        'start_form','stop_form',
        'form_packages_id',
        'jenis_event','jenis_pendaftaran_event', 
        'maksimal_member','client_id',
        'status_event','created_by',
        'created_at','updated_at','deleted_at'
    ];

    protected $useTimestamps = true; // will map to created_at/updated_at by default

    // Validasi server-side
    protected $validationRules = [
        'id'                      => 'permit_empty|is_natural_no_zero',
        'kode_event'               =>  'required|min_length[3]|max_length[100]|is_unique[data_events.kode_event,id,{id}]',
        'nama_event'               => 'required|min_length[3]|max_length[255]',
        'start_event'              => 'required|valid_date[Y-m-d H:i:s]',
        'stop_event'               => 'required|valid_date[Y-m-d H:i:s]',
        'jenis_event'              => 'required|in_list[once,monthly,yearly,custom]',
        'start_form'               => 'required|valid_date[Y-m-d H:i:s]',
        'stop_form'                => 'required|valid_date[Y-m-d H:i:s]',
        'form_packages_id'         => 'permit_empty|integer',
        'jenis_pendaftaran_event'  => 'required|in_list[self_open, self_closed, client]',
        'status_event'             => 'permit_empty|in_list[draft,active,archived]',
        'maksimal_member'          => 'required|integer',
        'client_id'                => 'required|is_natural_no_zero',
       // 'created_by'               => 'required|is_natural_no_zero',
    ];

    protected $validationMessages = [
        'jenis_event' => [
            'in_list' => 'jenis_event harus salah satu dari: once, monthly, yearly, custom.'
        ],
        'jenis_pendaftaran_event' => [
            'in_list' => 'jenis_pendaftaran_event harus self atau client.'
        ],
        
        'kode_event' => [
            'required'  => 'Kode event wajib diisi.',
            'is_unique' => 'Kode event sudah digunakan.',
        ],
        'start_event' => [
            'valid_date' => 'Format waktu mulai tidak valid.',
        ],
        'stop_event' => [
            'valid_date' => 'Format waktu selesai tidak valid.',
        ],
    ];

    protected $skipValidation = false;

    // Helper rule tambahan: start < stop
    public function validateDateRange(array $data): bool
    {
        if (empty($data['start_event']) || empty($data['stop_event'])) {
            return true;
        }
        return strtotime($data['start_event']) < strtotime($data['stop_event']);
    }
}