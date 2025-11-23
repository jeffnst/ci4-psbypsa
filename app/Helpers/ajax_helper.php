<?php

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\Response;


if (! function_exists('csrf_payload')) {
    function csrf_payload(): array {
        return ['key' => csrf_token(), 'hash' => csrf_hash()];
    }
}

/**
 * Guard untuk memastikan request adalah AJAX + method yg diizinkan.
 * Return: ResponseInterface|null  -> jika tidak valid, langsung kembalikan JSON error.
 */
if (! function_exists('ajax_guard')) {
    /**
     * @param IncomingRequest $request
     * @param Response        $response
     * @param string|array    $methods  'post' | ['post','put',...]
     * @param array           $payload  payload tambahan untuk JSON ketika ditolak
     */
    function ajax_guard(IncomingRequest $request, Response $response, $methods = 'post', array $payload = []): ?ResponseInterface
    {
        $methods = array_map('strtolower', (array) $methods);

        if (! $request->isAJAX() || ! in_array(strtolower($request->getMethod()), $methods, true)) {
            $body = array_merge([
                'title'   => 'Method Not Allowed',
                'message' => 'Gunakan AJAX ' . strtoupper(implode('/', $methods)) . '.',
                'csrf'    => [
                    'key'  => csrf_token(),
                    'hash' => csrf_hash(),
                ],
            ], $payload);

            return $response->setStatusCode(ResponseInterface::HTTP_METHOD_NOT_ALLOWED)
                            ->setJSON($body);
        }
        return null;
    }
}

/**
 * Sukses (gaya baru):
 * - json_ok(array $data = [], string $message = 'OK', int $status = 200, array $extra = [])
 * - $extra akan di-merge ke payload akhir (untuk fleksibilitas).
 *
 * Contoh:
 * return json_ok(['row' => $row], 'OK');                      // 200
 * return json_ok(['id' => $id],  'Created', 201);             // 201
 * return json_ok([], 'OK', 200, ['paging' => $pg]);           // tambah field lain
 */
if (! function_exists('json_ok')) {
    function json_ok(
        array $data = [],
        string $message = 'OK',
        int $status = 200,
        array $extra = []
    ): ResponseInterface {
        $resp = service('response');

        $payload = array_merge([
            'success' => true,
            'message' => $message,
            'data'    => $data,
            'csrf'    => csrf_payload(),
        ], $extra);

        return $resp->setStatusCode($status)->setJSON($payload);
    }
}

/**
 * Gagal (gaya baru):
 * - json_fail(string $message = 'Error', array $errors = [], int $status = 400, array $extra = [])
 * - $errors: map field => pesan (untuk validasi) atau struktur lain
 * - $extra: field tambahan (mis. 'code' khusus, 'hint', dll)
 *
 * Contoh:
 * return json_fail('Validasi gagal.', $validation->getErrors(), 422);
 * return json_fail('Data tidak ditemukan.', [], 404);
 * return json_fail('Rate limited', [], 429, ['retry_after' => 30]);
 */
if (! function_exists('json_fail')) {
    function json_fail(
        string $message = 'Error',
        array $errors = [],
        int $status = 400,
        array $extra = []
    ): ResponseInterface {
        $resp = service('response');

        $payload = array_merge([
            'success' => false,
            'message' => $message,
            'errors'  => $errors,
            'csrf'    => csrf_payload(),
        ], $extra);

        return $resp->setStatusCode($status)->setJSON($payload);
    }
}
