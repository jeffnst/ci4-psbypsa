<?php

namespace App\Modules\Members\Models;

use CodeIgniter\Model;

class MemberProfileModel extends Model
{
    protected $table            = 'members_profile';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = [
        'members_id',
        'photo',
        'gender',
        'dob',
        'pob',
        'marital',
        'nik',
        'alamat_ktp',
        'agama',
        'suku_bangsa',
        'pendidikan_akhir',
        'gelar_depan',
        'gelar_belakang',
        'jumlah_anak',
        'bahasa_ibu',
        'kewarganegaraan',
        'no_passport',

    ];

    protected $useTimestamps = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';



    protected $skipValidation     = false;

    // PERBAIKAN: Rules validasi disesuaikan dengan form di Controller
    // Key (cth: 'foto') merujuk pada 'name' di form HTML, bukan nama kolom DB
    protected $validationRules = [
        'gender'   => 'required|in_list[laki-laki,perempuan]',
        'dob'      => 'permit_empty|valid_date',
        'pob'      => 'permit_empty|string|max_length[100]',
        'nik'      => 'permit_empty|string|max_length[20]',
        'alamat_ktp' => 'permit_empty|string',
        'agama'    => 'permit_empty|string|max_length[25]',
        'suku_bangsa'     => 'permit_empty|string|max_length[100]',
        'pendidikan_akhir' => 'permit_empty|string|max_length[20]',
        'marital'  => 'permit_empty|string|max_length[25]',
        'foto'     => 'permit_empty|uploaded[foto]|max_size[foto,1024]|ext_in[foto,jpg,jpeg,png]|max_dims[foto,2500,1600]',
        'gelar_depan' => 'permit_empty|string|max_length[50]',
        'gelar_belakang' => 'permit_empty|string|max_length[50]',
        'no_passport' => 'permit_empty|string|max_length[50]',
        'kewarganegaraan' => 'permit_empty|string|max_length[50]',
        'bahasa_ibu' => 'permit_empty|string|max_length[50]',
        'jumlah_anak' => 'permit_empty|numeric|max_length[2]',
    ];

    // PERBAIKAN: Pesan validasi dalam Bahasa Indonesia
    protected $validationMessages = [
        'gender' => [
            'required' => 'Jenis Kelamin wajib dipilih.',
            'in_list'  => 'Pilihan Jenis Kelamin tidak valid.',
        ],
        'dob' => [
            'valid_date' => 'Format Tanggal Lahir tidak valid.',
        ],
        'pob' => [
            'max_length' => 'Tempat Lahir tidak boleh lebih dari 100 karakter.',
        ],
        'nik' => [
            'max_length' => 'NIK tidak boleh lebih dari 20 karakter.',
        ],
        'foto' => [
            'max_size' => 'Ukuran file Foto tidak boleh lebih dari 1 MB.',
            'ext_in'   => 'File Foto harus berekstensi .jpg, .jpeg, atau .png.',
            'max_dims' => 'Resolusi Foto terlalu besar (maks 2500x1600 piksel).',
            'uploaded' => 'Terjadi kesalahan saat mengunggah foto.',
        ],
        'jumlah_anak' => [
            'numeric'    => 'Jumlah Anak harus berupa angka.',
            'max_length' => 'Jumlah Anak tidak boleh lebih dari 2 digit.',
        ],
        // Pesan default untuk field lain (jika diperlukan)
        'agama'    => ['max_length' => 'Agama tidak boleh lebih dari 25 karakter.'],
        'suku_bangsa'     => ['max_length' => 'Suku Bangsa tidak boleh lebih dari 100 karakter.'],
        'pendidikan_akhir' => ['max_length' => 'Pendidikan Akhir tidak boleh lebih dari 20 karakter.'],
        'marital'  => ['max_length' => 'Status Marital tidak boleh lebih dari 25 karakter.'],
        'gelar_depan' => ['max_length' => 'Gelar Depan tidak boleh lebih dari 50 karakter.'],
        'gelar_belakang' => ['max_length' => 'Gelar Belakang tidak boleh lebih dari 50 karakter.'],
        'no_passport' => ['max_length' => 'No. Passport tidak boleh lebih dari 50 karakter.'],
        'kewarganegaraan' => ['max_length' => 'Kewarganegaraan tidak boleh lebih dari 50 karakter.'],
        'bahasa_ibu' => ['max_length' => 'Bahasa Ibu tidak boleh lebih dari 50 karakter.'],
    ];

    public function getMemberProfileByMemberID($id)
    {
        /* 
    select mp.id, mp.members_id, members.fullname, members.email, members.no_whatsapp, members.whatsapp_verified_at, members.email_verified_at, mp.photo, mp.gender, mp.dob, mp.pob, mp.marital, mp.nik, mp.alamat_ktp, mp.agama, mp.gelar_depan, mp.gelar_belakang, mp.suku_bangsa, mp.kewarganegaraan, mp.no_passport, mp.bahasa_ibu, mp.jumlah_anak, mp.pendidikan_akhir FROM members_profile mp LEFT JOIN members ON mp.members_id = members.id

    */

        $builder = $this->from($this->table . ' as mp');
        $builder->select('mp.id, mp.members_id, members.fullname, members.email, members.no_whatsapp, members.whatsapp_verified_at, members.email_verified_at, mp.photo, mp.gender, mp.dob, mp.pob, mp.marital, mp.nik, mp.alamat_ktp, mp.agama, mp.gelar_depan, mp.gelar_belakang, mp.suku_bangsa, mp.kewarganegaraan, mp.no_passport, mp.bahasa_ibu, mp.jumlah_anak, mp.pendidikan_akhir');
        $builder->join('members', 'mp.members_id = members.id');
        $builder->where('members.id', $id);
        return $builder->get()->getRowArray();
    }
}
