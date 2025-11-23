<?php

namespace App\Libraries;

use Aws\S3\S3Client;
use Aws\Exception\AwsException;
use Config\Services;

class S3Service
{
    private $s3;
    private $bucket;

    public function __construct()
    {
        // Pastikan Anda sudah memuat .env di App.php atau otomatis
        // (CI4 biasanya melakukannya secara otomatis)

        $this->bucket = getenv('AWS_BUCKET');

        $this->s3 = new S3Client([
            'version'     => 'latest',
            'region'      => getenv('AWS_DEFAULT_REGION'),
            'credentials' => [
                'key'    => getenv('AWS_ACCESS_KEY_ID'),
                'secret' => getenv('AWS_SECRET_ACCESS_KEY'),
            ],
        ]);
    }

    /**
     * Upload file ke S3
     *
     * @param string $sourceFilePath Path lokal ke file
     * @param string $s3Key          Nama/path file di S3 (cth: 'uploads/file.jpg')
     * @return string|null           URL file di S3 jika berhasil, null jika gagal
     */
    public function uploadFile(string $sourceFilePath, string $s3Key): ?string
    {
        try {
            $result = $this->s3->putObject([
                'Bucket'     => $this->bucket,
                'Key'        => $s3Key,
                'SourceFile' => $sourceFilePath,
                // 'ACL'    => 'public-read' // Opsional: jika ingin file bisa diakses publik
            ]);

            // Mengembalikan URL objek
            return $result['ObjectURL'] ?? null;
        } catch (AwsException $e) {
            // Tangani error
            log_message('error', $e->getMessage());
            return null;
        }
    }

    /**
     * Menghapus file dari S3
     *
     * @param string $s3Key Nama/path file di S3
     * @return bool         True jika berhasil, false jika gagal
     */
    public function deleteFile(string $s3Key): bool
    {
        try {
            $this->s3->deleteObject([
                'Bucket' => $this->bucket,
                'Key'    => $s3Key,
            ]);

            return true;
        } catch (AwsException $e) {
            log_message('error', $e->getMessage());
            return false;
        }
    }

    /**
     * Mendapatkan URL (bisa publik atau presigned)
     * Catatan: Untuk file privat, gunakan createPresignedRequest
     *
     * @param string $s3Key Nama/path file di S3
     * @return string       URL ke file
     */
    public function getFileUrl(string $s3Key): string
    {
        // Ini mengembalikan URL publik standar.
        // Asumsi bucket Anda di-setting untuk akses publik
        // atau file di-upload dengan ACL 'public-read'.
        return $this->s3->getObjectUrl($this->bucket, $s3Key);

        /* // --- Untuk URL Presigned (Akses sementara ke file privat) ---
        try {
            $cmd = $this->s3->getCommand('GetObject', [
                'Bucket' => $this->bucket,
                'Key'    => $s3Key
            ]);

            $request = $this->s3->createPresignedRequest($cmd, '+10 minutes'); // Berlaku 10 menit

            return (string) $request->getUri();

        } catch (AwsException $e) {
            log_message('error', $e->getMessage());
            return '';
        }
        */
    }

    /**
     * Method "all-in-one" untuk DRY.
     * Menerima file, membuat thumbnail, meng-upload keduanya ke S3.
     *
     * @param \CodeIgniter\Files\File $fileObject Objek file dari $this->request->getFile()
     * @param string $s3Prefix Path prefix di S3 (cth: 'uploads/user_123/')
     * @param string $baseFileName Nama file dasar (tanpa ekstensi), cth: 'foto_profil'
     * * @return array|null Array berisi ['original_key', 'thumb_key'] jika sukses, null jika gagal
     */
    public function uploadImageWithThumbnail(
        \CodeIgniter\Files\File $fileObject,
        string $s3Prefix,
        string $baseFileName
    ): ?array {

        // 0. Validasi dasar (meskipun controller juga harus memvalidasi)
        if (!$fileObject->isValid() || $fileObject->hasMoved()) {
            log_message('error', 'File tidak valid atau sudah dipindahkan.');
            return null;
        }

        $originalTempPath = $fileObject->getTempName();
        $extension = $fileObject->guessExtension(); // cth: 'jpg'

        // 1. BUAT THUMBNAIL
        $thumbTempPath = WRITEPATH . 'uploads/' . $baseFileName . '_thumb.' . $extension;

        try {
            $image = Services::image(); // Panggil service image CI4
            $image->withFile($originalTempPath)
                ->fit(150, 150, 'center') // Buat thumbnail 150x150
                ->save($thumbTempPath);

            // 2. TENTUKAN NAMA KEY S3
            $s3Prefix = rtrim($s3Prefix, '/') . '/'; // Pastikan ada slash di akhir

            $originalS3Key = $s3Prefix . $baseFileName . '.' . $extension;
            $thumbS3Key    = $s3Prefix . $baseFileName . '_thumb.' . $extension;

            // 3. UPLOAD KEDUA FILE (menggunakan method internal)
            $this->uploadFile($originalTempPath, $originalS3Key);
            $this->uploadFile($thumbTempPath, $thumbS3Key);

            // 4. HAPUS FILE TEMPORER LOKAL
            // Kita tidak perlu @unlink($originalTempPath) karena itu file /tmp
            // yang otomatis dihapus CI4/PHP. Kita HANYA perlu hapus thumbnail kita.
            @unlink($thumbTempPath);

            // 5. KEMBALIKAN NAMA KEY UNTUK DISIMPAN KE DB
            return [
                'original_key' => $originalS3Key,
                'thumb_key'    => $thumbS3Key
            ];
        } catch (\Exception $e) {
            log_message('error', '[S3Service] Gagal membuat thumbnail atau upload: ' . $e->getMessage());
            // Pastikan bersih-bersih jika gagal
            @unlink($thumbTempPath);
            return null;
        }
    }

    /* 
        === contoh penggunaan  di controller ===


        public function uploadProfilePic($userID)
    {
        // 1. Validasi
        $validationRule = [
            'profile_pic' => [
                'label' => 'Profile Picture',
                'rules' => 'uploaded[profile_pic]'
                    . '|is_image[profile_pic]'
                    . '|max_size[profile_pic,1024]', // Max 1MB
            ],
        ];

        if (!$this->validate($validationRule)) {
            return redirect()->back()->with('error', $this->validator->getErrors());
        }

        // 2. Ambil File
        $file = $this->request->getFile('profile_pic');

        // 3. Tentukan Parameter
        $s3Prefix = 'users/' . $userID . '/avatar/';
        $baseFileName = 'avatar_' . time(); // Nama unik
        
        // 4. Panggil Service
        $s3 = new S3Service();
        $result = $s3->uploadImageWithThumbnail($file, $s3Prefix, $baseFileName);

        // 5. Simpan ke DB dan Beri Respon
        if ($result) {
            // $result['original_key'] -> 'users/123/avatar/avatar_167888.jpg'
            // $result['thumb_key']    -> 'users/123/avatar/avatar_167888_thumb.jpg'
            
            $userModel = new UserModel();
            $userModel->update($userID, [
               'avatar_original' => $result['original_key'],
               'avatar_thumb'    => $result['thumb_key']
            ]);

            return redirect()->back()->with('success', 'Upload berhasil!');
        }

        return redirect()->back()->with('error', 'Upload gagal.');
    }
    */
}