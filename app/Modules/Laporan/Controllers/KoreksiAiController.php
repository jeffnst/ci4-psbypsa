<?php
namespace App\Modules\Laporan\Controllers;

use App\Controllers\BaseController;

class KoreksiAiController extends BaseController
{
    protected $request;
    protected $session;

    public function __construct()
    {
        helper(['form','text']);
        $this->session = session();
    }

    public function index()
    {
        return view('folder/view', [
            'title' => 'Page Title',
        ]);
    }

    /**
     * Menerima teks via POST, mengirim ke Gemini, dan mengembalikan koreksi.
     */
    public function koreksi()
    {
        // 1. Ambil teks mentah dari request (misal dari form/AJAX)
        $teksMentah = $this->request->getPost('teks_laporan');

        if (empty($teksMentah)) {
            return $this->response->setJSON(['error' => 'Tidak ada teks untuk dikoreksi.'])->setStatusCode(400);
        }

        // 2. Siapkan API Key dan Endpoint
        // Pastikan Anda menggunakan model gemini-1.5-flash atau pro
        $apiKey  = env('GEMINI_API_KEY');
        $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . $apiKey;

        // 3. Buat PROMPT yang spesifik
        // Ini adalah bagian terpenting!
        $prompt = "Anda adalah seorang editor ahli Bahasa Indonesia yang sangat teliti.
        Tugas Anda adalah mengoreksi teks berikut.
        PERATURAN:
        1. Perbaiki semua kesalahan pengetikan (tipo) ke dalam ejaan Bahasa Indonesia yang benar.
        2. Perbaiki semua penggunaan huruf kapital yang tidak tepat (misalnya di awal kalimat, nama orang, nama tempat, dll) sesuai PUEBI.
        3. Identifikasi semua istilah/bahasa asing (misalnya Bahasa Inggris) dan bahasa serapan yang belum sepenuhnya baku, lalu terapkan format cetak miring menggunakan tag HTML `<i>` dan `</i>`. Contoh: `<i>default</i>`, `<i>online</i>`.
        4. JANGAN mengubah makna, isi, atau struktur kalimat.
        5. Kembalikan HANYA teks yang sudah dikoreksi, tanpa tambahan kalimat pembuka atau penutup dari Anda.

        TEKS YANG HARUS DIKOREKSI:
        ---
        " . $teksMentah;

        // 4. Siapkan payload untuk Gemini API
        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            // Opsi tambahan untuk mengontrol output
            'generationConfig' => [
                'temperature'     => 0.2, // Rendah agar lebih presisi dan tidak kreatif
                'topK'            => 1,
                'maxOutputTokens' => 8192,
            ]
        ];

        // 5. Gunakan HTTP Client bawaan CI4 (CURLRequest)
        $client = Services::curlrequest([
            'baseURI' => $apiUrl,
            'timeout' => 30, // Waktu tunggu request
        ]);

        try {
            $response = $client->post($apiUrl, [
                'headers' => [
                    'Content-Type' => 'application/json'
                ],
                'json' => $payload
            ]);

            $body = json_decode($response->getBody());

            // 6. Ambil hasil teks yang dikoreksi dari respons JSON
            if (isset($body->candidates[0]->content->parts[0]->text)) {
                $teksTerkoreksi = $body->candidates[0]->content->parts[0]->text;

                // Kadang AI masih membungkusnya dengan markdown, bersihkan jika perlu
                $teksTerkoreksi = trim($teksTerkoreksi, " \n\r\t\v\0`");
                
                return $this->response->setJSON(['koreksi' => $teksTerkoreksi]);
            } else {
                // Tangani jika AI tidak memberikan respons yang diharapkan
                $errorMsg = $body->error->message ?? 'Gagal memproses teks (kemungkinan konten diblokir).';
                log_message('error', 'Gemini API Error: ' . json_encode($body));
                return $this->response->setJSON(['error' => $errorMsg])->setStatusCode(500);
            }

        } catch (\Exception $e) {
            log_message('error', '[Gemini API] ' . $e->getMessage());
            return $this->response->setJSON(['error' => 'Gagal terhubung ke layanan AI.'])->setStatusCode(500);
        }
    }
}
/* location : web\app\Modules\Laporan\Controllers\KoreksiAiController.php */