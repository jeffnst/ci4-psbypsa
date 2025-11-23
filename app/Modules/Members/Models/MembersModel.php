<?php

namespace App\Modules\Members\Models;

use CodeIgniter\Model;

class MembersModel extends Model
{
    protected $table = 'members';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'fullname',
        'no_whatsapp',
        'password',
        'whatsapp_verified_at',
        'email_verified_at' // Ditambahkan untuk verifikasi OTP
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // ATURAN VALIDASI BARU (sesuai form)
    protected $validationRules = [
        'fullname' => 'required|string|max_length[255]',
        'whatsapp' => 'permit_empty|string|max_length[20]',
        'password' => 'permit_empty|min_length[8]', // Boleh kosong
    ];

    // PESAN VALIDASI BARU (Bahasa Indonesia)
    protected $validationMessages = [
        'fullname' => [
            'required'   => 'Nama Lengkap wajib diisi.',
            'max_length' => 'Nama Lengkap tidak boleh lebih dari 255 karakter.',
        ],
        'whatsapp' => [
            'max_length' => 'No. Whatsapp tidak boleh lebih dari 20 karakter.',
        ],
        'password' => [
            'min_length' => 'Password minimal harus 8 karakter.',
        ],
    ];

    public function findMemberById($id)
    {
        return $this->where('id', $id)->first();
    }
    public function findMemberByEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    public function findMemberByUuid($uuid)
    {
        return $this->where('uuid', $uuid)->first();
    }
}
