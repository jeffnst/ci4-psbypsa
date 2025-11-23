<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthAdmin implements FilterInterface
{
    /**
     * This method is called before the controller is executed.
     * It checks if the user is an admin. If not, it redirects them.
     *
     * @param RequestInterface $request
     * @param array|null       $arguments
     *
     * @return mixed
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // 1. Cek apakah session 'auth' ada
        // 2. Cek apakah 'guard' di dalam session 'auth' adalah 'admin'
        if (!$session->has('auth') || $session->get('auth.guard') !== 'admin') {
            if ($request->isAJAX()) {
                // Untuk AJAX, kirim error 401 (Unauthorized)
                // Ini akan memicu 'error' callback di jQuery/Fetch
                return \Config\Services::response()
                    ->setStatusCode(401)
                    ->setJSON(['status' => 'error', 'message' => 'Sesi Anda telah berakhir. Silakan login kembali.']);
            }

            // Simpan pesan error di flashdata untuk ditampilkan di halaman login
            $session->setFlashdata('error', 'You must be logged in as an admin to access this page.');
            
            // Redirect ke halaman login admin (sesuaikan URL jika perlu)
            return redirect()->to('/login-admin');
        }
        // --- LANGKAH 2: Cek Level/Role (jika ada argumen) ---
        if (!empty($arguments)) {
            $userLevel = $session->get('auth.level');

            if (empty($userLevel) || !in_array($userLevel, $arguments)) {
                
                if ($request->isAJAX()) {
                    // Untuk AJAX, kirim error 403 (Forbidden)
                    return \Config\Services::response()
                        ->setStatusCode(403)
                        ->setJSON(['status' => 'error', 'message' => 'Akses ditolak. Anda tidak memiliki izin untuk melakukan aksi ini.']);
                }

                // Untuk request biasa, redirect
                $session->setFlashdata('error', 'Anda tidak memiliki hak akses (level) untuk halaman ini.');
                return redirect()->to('/admin/dashboard'); // Arahkan ke dashboard admin
            }
        }
    }

    /**
     * This method is called after the controller is executed.
     * We don't need to do anything here for this filter.
     *
     * @param RequestInterface  $request
     * @param ResponseInterface $response
     * @param array|null        $arguments
     *
     * @return mixed
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada aksi yang perlu dilakukan setelah controller
    }
}