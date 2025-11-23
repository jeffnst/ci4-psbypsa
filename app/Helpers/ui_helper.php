<?php
// app/Helpers/ui_helper.php

/**
 * Utility kecil untuk membentuk atribut data-* dari array.
 */
if (! function_exists('ui_data_attrs')) {
    function ui_data_attrs(array $data): string
    {
        $out = '';
        foreach ($data as $k => $v) {
            if ($v === null || $v === false) continue;
            $val = is_scalar($v) ? (string) $v : json_encode($v);
            $out .= ' data-' . esc($k) . '="' . esc($val) . '"';
        }
        return $out;
    }
}

// -------------------------
// Head button

/**
 * Toolbar head tabel: pilih tombol yang ingin ditampilkan.
 *
 * @param string $label  Label/konteks (mis. "Data Psikolog") -> dimasukkan ke data-label
 * @param array  $opts   Opsi:
 *  - buttons: array daftar tombol yang ingin tampil (default semua).
 *      Nilai yang didukung: reload, add, bulkDelete, excel, pdf
 *  - excel:  bool|array  true = tampil Import & Export;
 *            ['import'=>true,false, 'export'=>true,false]
 *  - size:   'sm'|'md'|'lg' (default 'sm')
 *  - scope:  string unik per toolbar (mis. 'psikolog'), akan jadi data-scope
 *  - data:   array data-* tambahan di wrapper (mis. ['table' => '#tblPsikolog'])
 *  - classes: string kelas tambahan untuk wrapper
 *  - extra:  string HTML tambahan di akhir toolbar
 *
 * Contoh:
 *  echo ui_table_head_btns('Data Psikolog', [
 *      'buttons' => ['reload','add','excel','pdf'],
 *      'excel'   => ['import'=>true, 'export'=>true],
 *      'scope'   => 'psikolog',
 *      'data'    => ['table' => '#tblPsikolog']
 *  ]);
 */
if (! function_exists('ui_table_head_btns')) {
    function ui_table_head_btns(string $label, array $opts = []): string
    {
        $defaults = [
            'buttons' => ['reload'],
            'excel'   => ['import' => true, 'export' => true],
            'size'    => 'sm',
            'scope'   => null,
            'data'    => [],
            'classes' => '',
            'extra'   => '',
        ];
        $o = array_replace_recursive($defaults, $opts);

        // Normalisasi
        $buttons = array_map('strtolower', (array) $o['buttons']);
        $sizeCls = in_array($o['size'], ['sm', 'md', 'lg']) ? 'btn-' . $o['size'] : 'btn-sm';
        $escLabel = esc($label);

        // data-* wrapper
        $wrapperData = $o['data'];
        if (! empty($o['scope'])) $wrapperData['scope'] = $o['scope'];
        $wrapAttrs = ui_data_attrs($wrapperData);

        $html  = '<div class="ui-toolbar d-flex gap-2 flex-wrap align-items-center ' . esc($o['classes']) . '"' . $wrapAttrs . '>';

        // Reload
        if (in_array('reload', $buttons, true)) {
            $html .= '<button type="button" class="btn btn-secondary ' . $sizeCls . ' ReloadBtn" data-label="' . $escLabel . '">
                        <i class="fas fa-sync-alt me-1"></i> Reload
                      </button>';
        }

        // Tambah
        if (in_array('add', $buttons, true)) {
            $html .= '<button type="button" class="btn btn-primary ' . $sizeCls . ' AddBtn" data-label="' . $escLabel . '">
                        <i class="fa fa-plus me-1"></i> Tambah Data
                      </button>';
        }

        // Hapus Masal
        if (in_array('bulkdelete', $buttons, true)) {
            $html .= '<button type="button" class="btn btn-danger ' . $sizeCls . ' BulkDeleteBtn" data-label="' . $escLabel . '">
                        <i class="fas fa-trash me-1"></i> Hapus Masal
                      </button>';
        }

        // Excel (dropdown)
        if (in_array('excel', $buttons, true)) {
            // bolehan excel sebagai bool -> keduanya true
            $excel = is_array($o['excel']) ? $o['excel'] : ['import' => (bool)$o['excel'], 'export' => (bool)$o['excel']];
            $showImport = $excel['import'] ?? true;
            $showExport = $excel['export'] ?? true;

            if ($showImport || $showExport) {
                $html .= '<div class="btn-group">
                            <button type="button" class="btn btn-success ' . $sizeCls . ' dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-file-excel me-1"></i> Excel
                            </button>
                            <ul class="dropdown-menu">';
                if ($showImport) {
                    $html .= '<li><button type="button" class="dropdown-item ImportexcelBtn" data-label="' . $escLabel . '">Impor Excel</button></li>';
                }
                if ($showExport) {
                    $html .= '<li><button type="button" class="dropdown-item ExportexcelBtn" data-label="' . $escLabel . '">Ekspor Excel</button></li>';
                }
                $html .=     '</ul>
                          </div>';
            }
        }

        // PDF (ekspor)
        if (in_array('pdf', $buttons, true)) {
            $html .= '<button type="button" class="btn btn-outline-danger ' . $sizeCls . ' ExportpdfBtn" data-label="' . $escLabel . '">
                        <i class="far fa-file-pdf me-1"></i> PDF
                      </button>';
        }

        if (! empty($o['extra'])) $html .= $o['extra'];

        return $html . '</div>';
    }
}


// ------------------------------------------------------------------------
// Action Button

/**
 * (Bonus) Tombol kolom Action standar (lihat/edit/hapus) untuk daftar.
 * Aman untuk dipakai berkali-kali (tanpa id, pakai data-id).
 */
if (! function_exists('ui_action_btns')) {
    function ui_action_btns($id, array $opts = []): string
    {
        $o = array_replace([
            'view'    => true,
            'edit'    => true,
            'delete'  => true,
            'size'    => 'sm',
            'idField' => 'id',
            'extra'   => '',
        ], $opts);

        $size  = in_array($o['size'], ['sm', 'lg']) ? 'btn-' . $o['size'] : 'btn-sm';
        $idVal = esc((string) $id);
        $attr  = ' data-' . esc($o['idField']) . '="' . $idVal . '"';

        $html = '<div class="btn-group" role="group">';
        if ($o['view'])   $html .= '<button type="button" class="btn btn-outline-secondary ' . $size . ' act-view ActViewBtn"' . $attr . '><i class="far fa-eye"></i></button>';
        if ($o['edit'])   $html .= '<button type="button" class="btn btn-outline-primary ' . $size . ' act-edit ActEditBtn"' . $attr . '><i class="far fa-edit"></i></button>';
        if ($o['delete']) $html .= '<button type="button" class="btn btn-outline-danger ' . $size . ' act-delete ActDeleteBtn"' . $attr . '><i class="fas fa-trash"></i></button>';
        if (! empty($o['extra'])) $html .= $o['extra'];
        return $html . '</div>';
    }
}

if (! function_exists('btn_edit')) {
    /**
     * Generate tombol Edit
     *
     * @param int|string $id
     * @param string $mode    'icon-text' | 'text' | 'icon'
     * @param string $size    bootstrap size: 'sm', 'lg', ''
     * @return string
     */
    function btn_edit($id, string $mode = 'icon-text', string $size = 'btn-sm'): string
    {
        $icon = '<i class="fa fa-edit"></i>';
        $text = ' Edit';

        switch ($mode) {
            case 'text':
                $label = $text;
                break;
            case 'icon':
                $label = $icon;
                break;
            case 'icon-text':
            default:
                $label = $icon . $text;
                break;
        }

        return '<button type="button" class="btn btn-primary mx-1 ' . $size . ' act-edit" data-id="' . $id . '">' . $label . '</button>';
    }
}

if (! function_exists('btn_delete')) {
    /**
     * Generate tombol Delete
     *
     * @param int|string $id
     * @param string $mode    'icon-text' | 'text' | 'icon'
     * @param string $size
     * @return string
     */
    function btn_delete($id, string $mode = 'icon-text', string $size = 'btn-sm'): string
    {
        $icon = '<i class="fa fa-trash"></i>';
        $text = ' Hapus';

        switch ($mode) {
            case 'text':
                $label = $text;
                break;
            case 'icon':
                $label = $icon;
                break;
            case 'icon-text':
            default:
                $label = $icon . $text;
                break;
        }

        return '<button type="button" class="btn btn-danger mx-1 ' . $size . ' act-del" data-id="' . $id . '">' . $label . '</button>';
    }
}


if (! function_exists('btn_daftar')) {
    /**
     * Tombol Daftar
     *
     * @param int|string $id
     * @param string $mode 'icon-text' | 'text' | 'icon'
     * @param string $size bootstrap size: 'btn-sm', 'btn-lg', ''
     */
    function btn_daftar($id, string $mode = 'icon-text', string $size = 'btn-sm'): string
    {
        $icon = '<i class="fa fa-user-plus"></i>';
        $text = ' Daftar';

        switch ($mode) {
            case 'text':
                $label = $text;
                break;
            case 'icon':
                $label = $icon;
                break;
            case 'icon-text':
            default:
                $label = $icon . $text;
                break;
        }

        return '<button type="button" class="btn btn-success ' . $size . ' act-daftar" data-id="' . $id . '">' . $label . '</button>';
    }
}


if (! function_exists('btn_printpdf')) {
    /**
     * Tombol Print PDF
     *
     * @param int|string $id
     * @param string $mode 'icon-text' | 'text' | 'icon'
     * @param string $size bootstrap size: 'btn-sm', 'btn-lg', ''
     */
    function btn_printpdf($id, string $mode = 'icon-text', string $size = 'btn-sm'): string
    {
        $icon = '<i class="fa fa-file-pdf"></i>';
        $text = ' PDF';

        switch ($mode) {
            case 'text':
                $label = $text;
                break;
            case 'icon':
                $label = $icon;
                break;
            case 'icon-text':
            default:
                $label = $icon . $text;
                break;
        }

        return '<button type="button" class="btn btn-outline-danger ' . $size . ' act-printpdf" data-id="' . $id . '">' . $label . '</button>';
    }
}

/**
 * Komposer tombol sesuai status pendaftaran
 *
 * @param int|string $id
 * @param string     $status   contoh: 'open', 'registered', 'completed', 'active', 'pending'
 * @param array      $opts     ['mode'=>'icon-text','size'=>'btn-sm','map'=>[status=>[btn,...]]]
 *
 * @return string HTML <div class="btn-group">...</div>
 */
if (! function_exists('memberEventActionsGroups')) {
    function memberEventActionsGroups($id, string $status, array $opts = []): string
    {
        $mode = $opts['mode'] ?? 'icon-text';
        $size = $opts['size'] ?? 'btn-sm';

        // Mapping default: bebas kamu sesuaikan
        $defaultMap = [
            'open'       => ['daftar'],                 // belum daftar
            'registered' => ['edit', 'printpdf'],       // sudah daftar
            'active'     => ['edit', 'printpdf'],       // aktif berjalan
            'pending'    => ['edit'],                   // menunggu verifikasi
            'completed'  => ['printpdf'],               // selesai
            // fallback untuk status lain
            '*'          => ['edit'],
        ];

        $map = $opts['map'] ?? $defaultMap;
        $buttons = $map[$status] ?? $map['*'];

        $htmlBtns = [];
        foreach ($buttons as $btn) {
            switch ($btn) {
                case 'daftar':
                    $htmlBtns[] = btn_daftar($id, $mode, $size);
                    break;
                case 'edit':
                    $htmlBtns[] = btn_edit($id, $mode, $size);
                    break;
                case 'printpdf':
                    $htmlBtns[] = btn_printpdf($id, $mode, $size);
                    break;
            }
        }

        return '<div class="btn-group" role="group">' . implode('', $htmlBtns) . '</div>';
    }
}

if (! function_exists('memberEventActions')) {
    /**
     * @param int|string $id
     * @param string     $status_event  options: 'draft', 'active', 'closed', 'archived'
     * @param string    $status_registrasi options: 'pending', 'submitted', 'rejected', 'canceled', 'verified'
     * @param array      $opts     ['mode'=>'icon-text','size'=>'btn-sm','map'=>[status=>[btn,...]], 'wrap'=>true]
     * @return string HTML tombol-tombol terpisah
     */
    function memberEventActions($id, string $status_event,  $status_registrasi = '', array $opts = []): string
    {
        $mode = $opts['mode'] ?? 'icon-text';       // pastikan ada teks
        $size = $opts['size'] ?? 'btn-sm';
        $wrap = $opts['wrap'] ?? true;              // jika true, dibungkus d-flex gap-1

        // Mapping default — silakan sesuaikan
        $defaultMap = [
            'open'         => ['daftar'],                 // belum daftar
            'pending' => ['edit'], // udah klik daftar tapi blum submit
            'registered'   => ['edit', 'printpdf'],       // sudah daftar
            'active'       => ['edit', 'printpdf'],
            'submitted'    => ['edit'],
            'verified'     => ['printpdf'],
            'closed'       => [],
        ];
        if ($status_event == 'active') {
            /* 
                status event aktif , boleh daftar, edit, print pdf
            */

            if ($status_registrasi == '') {
                $status = 'open';
            } else if ($status_registrasi == 'pending') {
                $status = 'pending';
            } else if ($status_registrasi == 'submitted') {
                $status = 'submitted';
            } else if ($status_registrasi == 'verified') {
                $status = 'verified';
            } else {
                $status = 'closed';
            }
        } else if ($status_event == 'closed') {
            $status = 'closed';
        } else if ($status_event == 'archived') {
            $status = 'closed';
        }

        $map = $opts['map'] ?? $defaultMap;
        $buttons = $map[$status] ?? $map['*'];

        $htmlBtns = [];
        foreach ($buttons as $btn) {
            switch ($btn) {
                case 'daftar':
                    $htmlBtns[] = btn_daftar($id, $mode, $size);
                    break;
                case 'edit':
                    $htmlBtns[] = btn_edit($id, $mode, $size);
                    break;
                case 'printpdf':
                    $htmlBtns[] = btn_printpdf($id, $mode, $size);
                    break;
            }
        }

        $html = implode("\n", $htmlBtns);

        // Tambah spacing antar tombol tanpa btn-group
        if ($wrap) {
            // Flex wrap + gap agar rapih di mobile
            return '<div class="d-flex flex-wrap gap-1">' . $html . '</div>';
        }
        // Atau langsung kembalikan tombol mentah (dipisah oleh newline)
        return $html;
    }
}


// -----    
// check box dan radio

if (! function_exists('checklist_table')) {
    /**
     * Generate tombol Delete
     *
     * @param int|string $id
     * @param string $mode    'icon-text' | 'text' | 'icon'
     * @param string $size
     * @return string
     */
    function checklist_table($id): string
    {
        return '<input type="checkbox" class="row-check" value="' . $id . '">';
    }
}


// ------
// Badges

if (! function_exists('ui_badge')) {
    function ui_badge(string $text, string $variant = 'secondary', bool $pill = true, string $extraClass = ''): string
    {
        $classes = 'badge bg-' . esc($variant);
        if ($pill) $classes .= ' rounded-pill';
        if ($extraClass) $classes .= ' ' . trim($extraClass);
        return '<span class="' . $classes . '">' . esc($text) . '</span>';
    }
}

/** Jenis Event → badge */
if (! function_exists('ui_pretty_jenis_event')) {
    function ui_pretty_jenis_event(?string $val): string
    {
        $map = [
            'once'   => ['Sekali',   'primary'],
            'monthly' => ['Bulanan',  'info'],
            'yearly' => ['Tahunan',  'warning'],
            'custom' => ['Custom',   'secondary'],
        ];
        [$t, $c] = $map[$val ?? ''] ?? [$val ?: '-', 'secondary'];
        return ui_badge($t, $c);
    }
}

/** Jenis Pendaftaran → badge */
if (! function_exists('ui_pretty_jenis_pendaftaran')) {
    function ui_pretty_jenis_pendaftaran(?string $val): string
    {
        $map = [
            'self_open'         => ['Mandiri Terbuka', 'success'],
            'client'            => ['Client', 'dark'],
            'self_closed'       => ['Mandiri Tertutup', 'secondary'],
        ];
        [$t, $c] = $map[$val ?? ''] ?? [$val ?: '-', 'secondary'];
        return ui_badge($t, $c);
    }
}

/** Status Event → badge */
if (! function_exists('ui_pretty_status_event')) {
    function ui_pretty_status_event(?string $val): string
    {
        $map = [
            'draft'    => ['Draft',    'secondary'],
            'active'   => ['Aktif',   'success'],
            'archived' => ['Archived', 'dark'],
        ];
        [$t, $c] = $map[$val ?? ''] ?? [$val ?: '-', 'secondary'];
        return ui_badge($t, $c);
    }
}

/**
 * Waktu mulai–selesai → 2 baris rapi.
 * Default format human: d/m/Y H:i (tanpa detik, sesuai kebijakan kita)
 */
if (! function_exists('ui_pretty_waktu')) {
    function ui_pretty_waktu(?string $start, ?string $stop, string $pattern = 'd-m-Y H:i'): string
    {
        helper('dt'); // pakai dt_fmt
        $s = $start ? dt_fmt($start, $pattern) : '';
        $e = $stop  ? dt_fmt($stop,  $pattern) : '';

        return
            '<div class="lh-sm text-nowrap">' .
            '<div class="fw-semibold">' . esc($s) . '</div>' .
            '<div class="text-muted small">s/d ' . esc($e) . '</div>' .
            '</div>';
    }
}
