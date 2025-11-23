<?php
if (! function_exists('vite_asset')) {
    /**
     * Muat aset Vite (JS + seluruh CSS termasuk import/imports).
     * $entryPoints: string|string[] -> path sumber persis seperti di manifest (contoh: 'assets/js/event.js')
     */
    function vite_asset($entryPoints): string
    {
        // --- KONFIG ---
        $outputDirectory = 'build';
        $viteServer      = 'http://localhost:5174';

        $isDev   = (ENVIRONMENT === 'development');
        $html    = '';
        $entries = is_array($entryPoints) ? $entryPoints : [$entryPoints];

        if ($isDev) {
            $html .= '<script type="module" src="'. $viteServer .'/@vite/client"></script>' . PHP_EOL;
            foreach ($entries as $e) {
                $html .= '<script type="module" src="'. $viteServer .'/'. ltrim($e, '/') .'"></script>' . PHP_EOL;
            }
            return $html;
        }

        // --- PRODUKSI ---
        // Vite v4/v5 dapat menaruh manifest di ".vite/manifest.json" atau "manifest.json"
        $manifestPaths = [
            FCPATH . $outputDirectory . '/.vite/manifest.json',
            FCPATH . $outputDirectory . '/manifest.json',
        ];

        $manifest = null;
        foreach ($manifestPaths as $mp) {
            if (is_file($mp)) {
                $manifest = json_decode(file_get_contents($mp), true);
                break;
            }
        }
        if (! $manifest) {
            return 'manifest.json tidak ditemukan. Jalankan build Vite.';
        }

        $base = rtrim(base_url($outputDirectory . '/'), '/') . '/';

        // Kumpulkan CSS & JS secara dedup
        $cssSet = [];
        $jsList = [];

        // rekursif kumpulkan css dari entry & imports
        $collect = function($key) use (&$collect, $manifest, &$cssSet, &$jsList) {
            if (!isset($manifest[$key])) return;
            $chunk = $manifest[$key];

            // CSS yang langsung di chunk
            if (!empty($chunk['css'])) {
                foreach ($chunk['css'] as $c) { $cssSet[$c] = true; }
            }
            // Simpan file JS utama untuk nanti (hanya untuk entry paling atas biasanya)
            if (!empty($chunk['file'])) {
                $jsList[] = $chunk['file'];
            }
            // Telusuri imports (rekursif)
            if (!empty($chunk['imports'])) {
                foreach ($chunk['imports'] as $imp) {
                    $collect($imp);
                }
            }
        };

        foreach ($entries as $entry) {
            if (!isset($manifest[$entry])) {
                $html .= "<!-- Aset untuk '{$entry}' tidak ditemukan di manifest -->" . PHP_EOL;
                continue;
            }
            $collect($entry);

            // 1) cetak semua CSS dulu (hindari FOUC)
            foreach (array_keys($cssSet) as $css) {
                $html .= '<link rel="stylesheet" href="'. $base . $css .'">'. PHP_EOL;
            }
            // 2) lalu cetak JS utama dari entry
            $file = $manifest[$entry]['file'] ?? null;
            if ($file) {
                // preload module (opsional, membantu perf)
                $html .= '<link rel="modulepreload" href="'. $base . $file .'">'. PHP_EOL;
                $html .= '<script type="module" src="'. $base . $file .'"></script>' . PHP_EOL;
            }
        }

        return $html;
    }
}