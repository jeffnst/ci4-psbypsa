<?php

namespace App\Modules\Pesan\Models;

use CodeIgniter\Model;

class QueueJobsModel extends Model
{
    protected $table            = 'queue_jobs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = ['queue', 'payload', 'priority', 'status', 'attempts', 'available_at', 'created_at'];

    protected $useTimestamps = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = '';
    protected $deletedField   = '';

    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    public function insertJobsEmailScheduler()
    {
        $queryBuilder = $this->db->table('queue_jobs')
            ->insert([
                'queue' => 'emailscheduler',
                'payload' => json_encode([
                    'job' => 'emailScheduler',
                    'data' => ['id' => '1', 'dateTime' => date('Y-m-d H:i:s')],
                    'metadata' => []
                ]),
                'priority' => 'default',
                'status' => '0',
                'attempts' => '0',
                'available_at' => time() + 60,
                'created_at' => time()
            ]);

        return $queryBuilder;
    }
    public function findEmailScheduler()
    {
        $queryBuilder = $this->db->table('queue_jobs')
            ->where('queue', 'emailscheduler')
            ->get();
        return $queryBuilder;
    }
}
