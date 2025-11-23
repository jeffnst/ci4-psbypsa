<?php

namespace App\Modules\Login\Controllers;

use App\Controllers\BaseController;
use App\Modules\Login\Models\MemberModel;
use CodeIgniter\HTTP\ResponseInterface;
use Ramsey\Uuid\Uuid; // <— ramsey/uuid

class RegisterMemberController extends BaseController
{
    protected MemberModel $members;

    public function __construct()
    {
        helper(['text', 'security', 'http']); // <— load helper http agar ajax_guard tersedia
        $this->members = new MemberModel();
    }

    /**
     * POST /auth/register
     */
    public function register()
    {
        // Gunakan helper guard agar DRY
        if ($resp = ajax_guard($this->request, $this->response, 'post')) {
            return $resp;
        }

        $data = [
            'fullname'     => trim((string) $this->request->getPost('fullname')),
            'no_whatsapp' => trim((string) $this->request->getPost('no_whatsapp')),
            'email'    => trim((string) $this->request->getPost('email')),
            'password' => (string) $this->request->getPost('password'),
        ];

        $rules = [
            'fullname'     => [
                'label' => 'Nama Lengkap', 
                'rules' => 'required|min_length[3]|max_length[120]',
                'errors' => [
                        'required'   => '{field} wajib diisi.',
                        'min_length' => 'Minimal {field} {param} karakter.',
                        'max_length'  => 'Maksimal {field} {param} karakter.',
                ]
            ],
            'no_whatsapp' => [
                'label' => 'No. Whatsapp',
                'rules' => [
                    'required',
                    'regex_match[/^(?:\+?62|0)8[1-9][0-9]{6,11}$/]',
                ],
                'errors' => [
                        'required'   => '{field} wajib diisi.',
                        'regex_match' => 'Format {field} tidak valid.',
                          ],
            ],
            'email'    => [
                'label' => 'Email', 
                'rules' => 'required|valid_email|is_unique[members.email]',
                'errors' => [
                        'required'   => '{field} wajib diisi.',
                        'valid_email' => 'Format {field} tidak valid.',
                        'is_unique'  => '{field} sudah digunakan.', // <--- Custom message
                          ],
                ],
            'password' => [
                'label' => 'Password', 
                'rules' => 'required|min_length[8]|max_length[72]',
                'errors' => [
                        'required'   => '{field} wajib diisi.',
                        'min_length' => 'Minimal Password {param} karakter.',
                        'max_length'  => 'Maksimal Password {param} karakter.', // <--- Custom message
                          ],
            ],
        ];

        if (! $this->validate($rules)) {
            // return 422 Unprocessable Entity
            return json_fail(
                'Validasi gagal',
                //ResponseInterface::HTTP_UNPROCESSABLE_ENTITY,   // 422
                //'Validasi gagal',
               // 'Periksa kembali data yang diisi.',
               $this->validator->getErrors(),
               422     // <-- taruh errors di $extra
            );
        }

        // Normalisasi & siapkan data simpan
        $normalizedWhatsapp = $this->normalizeWA($data['no_whatsapp']);

        // UUID v4 via ramsey/uuid
        $uuid = Uuid::uuid4()->toString();

        $saveData = [
            'uuid'            => $uuid,
            'fullname'      => $data['fullname'],
            'no_whatsapp'   => $normalizedWhatsapp,
            'email'         => strtolower($data['email']),
            'password'      => password_hash($data['password'], PASSWORD_DEFAULT),
           
            'status_user'        => 'pending',
            'whatsapp_verified_at'   => null,
            'email_verified_at'      => null,
        ];

        try {
            $this->members->insert($saveData);
        } catch (\Throwable $e) {

            // return 500 Internal Server Error
            return json_fail('Registrasi Gagal',
                     $e->getMessage(),
                    ResponseInterface::HTTP_INTERNAL_SERVER_ERROR,  // 500
                    //'Error',
                    //'Gagal menyimpan data. ' . $e->getMessage()
                    // tidak perlu extra; tambahkan jika mau (misal 'hint' => '...')
            );
        }

        return json_ok(
            //$this->response,
            ['redirect' => site_url('login'), 'status'=>true],
            //[],
            'Registrasi berhasil',
            201,
            ['Akun berhasil dibuat. Silakan cek email/WA untuk verifikasi.'],
                             // <-- extra payload
            //ResponseInterface::HTTP_CREATED                    // 201
        );
    }

    /**
     * POST /auth/check-email
     */
    public function checkEmailAvailability()
    {
        if ($resp = ajax_guard($this->request, $this->response, 'post')) {
            return $resp;
        }

        $email  = strtolower(trim((string) $this->request->getPost('email')));
        $exists = $this->members->where('email', $email)->countAllResults() > 0;

        return $this->response->setJSON([
            'available' => ! $exists,
            'csrf' => [
                'key'  => csrf_token(),
                'hash' => csrf_hash(),
            ],
        ]);
    }

    private function normalizeWA(string $raw): string
    {
        $onlyDigits = preg_replace('/\D+/', '', $raw ?? '');
        if (str_starts_with($onlyDigits, '62')) {
            return $onlyDigits;
        }
        if (str_starts_with($onlyDigits, '0')) {
            return '62' . substr($onlyDigits, 1);
        }
        if (str_starts_with($onlyDigits, '8')) {
            return '62' . $onlyDigits;
        }
        return $onlyDigits;
    }
}