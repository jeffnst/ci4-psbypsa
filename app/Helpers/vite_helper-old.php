<?php

if (! function_exists('vite_asset')) {
    /**
     * Vite Asset Helper
     *
     * Membantu memuat aset (JS/CSS) dari Vite, baik dari dev server maupun dari manifest produksi.
     *
     * @param string|string[] $entryPoints Nama file entri (atau array nama file)
     */
    function vite_asset($entryPoints): string
    {
        // --- KONFIGURASI ---
        $outputDirectory = 'build'; // Sesuaikan jika nama folder build Anda berbeda
        $viteServer = 'http://localhost:5174';
        // --------------------

        $isDevelopment = (ENVIRONMENT === 'development');
        $output = '';

        // Ubah input string menjadi array agar bisa di-loop
        $entryPoints = is_array($entryPoints) ? $entryPoints : [$entryPoints];

        if ($isDevelopment) {
            $output .= '<script type="module" src="' . $viteServer . '/@vite/client"></script>';
            foreach ($entryPoints as $entry) {
                $output .= '<script type="module" src="' . $viteServer . '/' . $entry . '"></script>';
            }
            return $output;
        }

        // --- MODE PRODUKSI ---
        $manifestPath = FCPATH . $outputDirectory . '/.vite/manifest.json';
        static $manifest = null;

        if ($manifest === null) {
            if (! file_exists($manifestPath)) {
                // Beri pesan error yang jelas jika manifest tidak ditemukan
                return "manifest.json tidak ditemukan. Pastikan Anda telah menjalankan build Vite.";
            }
            // Baca manifest hanya sekali untuk efisiensi
            $manifest = json_decode(file_get_contents($manifestPath), true);
        }
        
        // Gunakan site_url() salah anjuran dari gemini untuk path aset yang lebih andal di CI4
        $assetBaseUrl = base_url($outputDirectory . '/');

        foreach ($entryPoints as $entry) {
            if (! isset($manifest[$entry])) {
                $output .= "Aset untuk '{$entry}' tidak ditemukan. di ";
                continue;
            }

            // Muat file JS utama dari manifest
            if (isset($manifest[$entry]['file'])) {
                $output .= '<script type="module" src="' . $assetBaseUrl . $manifest[$entry]['file'] . '"></script>';
            }

            // Muat file CSS yang berelasi dari manifest
            if (! empty($manifest[$entry]['css'])) {
                foreach ($manifest[$entry]['css'] as $cssFile) {
                    $output .= '<link rel="stylesheet" href="' . $assetBaseUrl . $cssFile . '">';
                }
            }
        }

        return $output;
    }
}