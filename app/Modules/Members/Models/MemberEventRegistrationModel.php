<?php

namespace App\Modules\Members\Models;

use CodeIgniter\Model;
use Exception; 

class MemberEventRegistrationModel extends Model
{
    protected $table            = 'event_registrations';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = ['event_id','group_id','member_id','registration_code','status','registered_at','verified_at','notes'];

    protected $useTimestamps = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    /**
     * Menghasilkan kode registrasi yang unik dan berurutan berdasarkan event_id
     *
     * @param int $eventId
     * @return string
     * @throws \Exception
     */
    public function generateRegistrationCode(int $eventId): string
    {
        // 1. Dapatkan Prefix (kode_event) dari tabel 'data_events'
        // Gunakan koneksi database model ($this->db)
        $event = $this->db->table('data_events')
            ->where('id', $eventId) // Asumsi 'id' adalah primary key di data_events
            ->get()
            ->getRow();

        if (!$event || empty($event->kode_event)) {
            // Jika event tidak ditemukan atau tidak ada kode_event, lempar error
            // atau gunakan prefix default
            throw new Exception("Event prefix (kode_event) tidak ditemukan untuk event_id: $eventId");
        }
        $prefix = $event->kode_event;

        // 2. Dapatkan Nomor Urut Berikutnya
        // Model memanggil dirinya sendiri menggunakan $this
        $count = $this->where('event_id', $eventId)->countAllResults();
        $nextNumber = $count + 1;

        // 3. Format Kode (misal: EVENT-0001)
        // Menggunakan 4 digit padding (0001, 0002, ... 0010)
        // Anda bisa ubah '4' jika ingin padding yang berbeda (misal: 5 untuk 00001)
        $suffix = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        $newCode = $prefix . '-' . $suffix;

        // 4. (Rekomendasi) Cek ulang duplikasi untuk keamanan
        // Ini untuk menangani jika ada 2 user mendaftar bersamaan (concurrency)
        $isDuplicate = $this->where('registration_code', $newCode)->first();
        if ($isDuplicate) {
            // Jika duplikat (sangat jarang terjadi), lempar error agar user bisa coba lagi
            throw new Exception("Terjadi duplikasi kode registrasi. Mohon coba lagi.");
        }

        return $newCode;
    }

    public function getByGroupIdAndMemberId($groupId, $memberId) {
        return $this->where('group_id', $groupId)->where('member_id', $memberId)->first();
    }
}