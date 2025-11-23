<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthClient implements FilterInterface
{
    /**
     * Do whatever processing this filter needs to do.
     * By default it should not return anything during
     * normal execution. However, when an abnormal state
     * is found, it should return an instance of
     * CodeIgniter\HTTP\Response. If it does, script
     * execution will end and that Response will be
     * sent back to the client, allowing for error pages,
     * redirects, etc.
     *
     * @param RequestInterface request
     * @param array|null       arguments
     *
     * @return mixed
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // 1. Cek apakah session 'auth' ada
        // 2. Cek apakah 'guard' di dalam session 'auth' adalah 'client'
        if (!$session->has('auth') || $session->get('auth.guard') !== 'client') {
            // Simpan pesan error di flashdata untuk ditampilkan di halaman login
            $session->setFlashdata('error', 'You must be logged in as an client to access this page.');
            
            // Redirect ke halaman login 
            return redirect()->to('/login-client');
        }
    }

    /**
     * Allows After filters to inspect and modify the response
     * object as needed. This method does not allow any way
     * to stop execution of other after filters, short of
     * throwing an Exception or Error.
     *
     * @param RequestInterface  request
     * @param ResponseInterface response
     * @param array|null        arguments
     *
     * @return mixed
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //
    }
}
