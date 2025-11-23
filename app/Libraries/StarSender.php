<?php

namespace App\Libraries;

use Config\Services;
use Exception;

/**
 * Class StarSender
 *
 * Library untuk berinteraksi dengan StarSender WhatsApp API Gateway.
 * Dokumentasi API: https://docs.starsender.online/docs/home
 *
 * @package App\Libraries
 */
class StarSender
{
    /**
     * @var string
     */
    protected $apiKey;

    /**
     * @var string
     */
    protected $baseUrl = 'https://starsender.online/api/';

    /**
     * @var \CodeIgniter\HTTP\CURLRequest
     */
    protected $client;

    /**
     * StarSender constructor.
     * Menginisialisasi HTTP Client dan API Key dari file .env.
     *
     * @throws Exception
     */
    public function __construct()
    {
        // Ambil API Key dari file environment (.env)
        $this->apiKey = getenv('STARSENDER_API_KEY');

        if (empty($this->apiKey)) {
            throw new Exception('StarSender API Key (STARSENDER_API_KEY) tidak ditemukan di file .env.');
        }

        // Inisialisasi HTTP Client bawaan CodeIgniter 4
        $this->client = Services::curlrequest([
            'base_uri' => $this->baseUrl,
            'http_errors' => false, // Jangan melempar exception pada error 4xx/5xx, biar kita tangani manual
        ]);
    }

    /**
     * Mengirim pesan teks biasa.
     * Sesuai dokumentasi: https://docs.starsender.online/docs/send-message/send-regular-text
     *
     * @param string $recipient Nomor tujuan (format: 628xxxxxxxxxx)
     * @param string $message   Isi pesan yang akan dikirim
     * @return mixed|null       Objek response dari API atau null jika gagal
     */
    public function sendMessage(string $recipient, string $message)
    {
        try {
            $response = $this->client->post('send', [
                'headers' => [
                    'apikey' => $this->apiKey,
                ],
                'form_params' => [
                    'tujuan' => $recipient,
                    'message' => $message,
                ]
            ]);

            return json_decode($response->getBody());
        } catch (Exception $e) {
            log_message('error', '[StarSender] ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Mengirim pesan media (gambar, video, dokumen) dari URL.
     * Sesuai dokumentasi: https://docs.starsender.online/docs/send-message/send-media-from-url
     *
     * @param string $recipient Nomor tujuan (format: 628xxxxxxxxxx)
     * @param string $message   Caption atau isi pesan
     * @param string $url       URL publik dari file media
     * @param string $filename  Nama file beserta ekstensinya (e.g., "gambar.jpg", "dokumen.pdf")
     * @return mixed|null       Objek response dari API atau null jika gagal
     */
    public function sendMedia(string $recipient, string $message, string $url, string $filename)
    {
        try {
            $response = $this->client->post('send-media', [
                'headers' => [
                    'apikey' => $this->apiKey,
                ],
                'form_params' => [
                    'tujuan' => $recipient,
                    'message' => $message,
                    'url' => $url,
                    'filename' => $filename,
                ]
            ]);

            return json_decode($response->getBody());
        } catch (Exception $e) {
            log_message('error', '[StarSender] ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Memeriksa status perangkat WhatsApp yang terhubung.
     * Sesuai dokumentasi: https://docs.starsender.online/docs/device/get-status-device
     *
     * @return mixed|null Objek response dari API atau null jika gagal
     */
    public function getStatus()
    {
        try {
            $response = $this->client->get('status', [
                'headers' => [
                    'apikey' => $this->apiKey,
                ]
            ]);

            return json_decode($response->getBody());
        } catch (Exception $e) {
            log_message('error', '[StarSender] ' . $e->getMessage());
            return null;
        }
    }
}