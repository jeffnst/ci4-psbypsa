import 'summernote/dist/summernote-bs5.css';
import 'daterangepicker/daterangepicker.css';
import  '../../css/summernote-font.css';
import $ from 'jquery';

window.$ = window.jQuery = $;
import Swal from 'sweetalert2';

import '../../js/common/jquery-bs5-bridge.js';
import 'datatables.net-bs5';

import 'daterangepicker';
import 'summernote/dist/summernote-bs5';
const SITE_URL = window.App?.SITE_URL || (window.SITE_URL ?? '/');


const tableDataPpds = $('#table_data_ppds');
const tableDataKedokteran = $('#table_data_kedokteran');
const tableDataKaryaTulis = $('#table_data_karya_tulis');
const tableDataPrestasi = $('#table_data_prestasi');
const tableDataPekerjaan = $('#table_data_pekerjaan');
const tableDataReferensi = $('#table_data_referensi');

const formDataBiodata = $('#form_data_biodata');

const dataPPDSModal = $('#modal_data_ppds');
const formDataPPDS = $('#form_data_ppds');

const dataKedokteranModal = $('#modal_data_kedokteran');
const dataKaryaTulisModal = $('#modal_data_karya_tulis');
const dataPrestasiModal = $('#modal_data_prestasi');
const dataPekerjaanModal = $('#modal_data_pekerjaan');
const dataReferensiModal = $('#modal_data_referensi');

// Pastikan file ini dimuat SETELAH jQuery dan DataTables
// Asumsi uiButtons.js sudah di-init secara global

// URL Endpoints
const saveUrl = '/member/form/save';
const dataLoadUrl = '/member/form/data'; // Endpoint untuk DataTables
const formDataLoadUrl = '/member/form/load'; // Endpoint BARU untuk memuat form
const deleteItemUrl = '/member/form/delete-item';
let baseUploadUrl = '/member/file/show?path=';




// Variabel untuk menyimpan instance DataTables
const activeDataTables = {};

/**
 * Helper function untuk merender tombol Aksi (Edit/Delete)
 */
function renderActionButtons(data, type, row) {
    return `
        <button type="button" class="btn btn-sm btn-warning btn-edit" title="Edit">
            <i class="fas fa-pencil-alt"></i>
        </button>
        <button type="button" class="btn btn-sm btn-danger btn-delete" title="Hapus">
            <i class="fas fa-trash"></i>
        </button>
    `;
}

/**
 * Konfigurasi kolom untuk setiap DataTable
 * Ini harus sesuai dengan 'collection_name' di skema Anda
 */
const tableConfigs = {
    // riwayat_ppds
    'riwayat_ppds': {
        tableId: '#tabel_data_ppds',
        modalId: '#modal_data_ppds',
        formId: '#form_data_ppds',
        scope: 'dataPPDS', // Tambahkan scope
        columns: [
            { data: null, orderable: false, searchable: false }, // No.
            { data: 'program_spesialis' },
            { data: 'perguruan_tinggi' },
            { data: 'bulan' },
            { data: 'tahun' },
            { data: 'id', orderable: false, searchable: false } // Aksi
        ],
        columnDefs: [
            { // Kolom No.
                targets: 0,
                render: function (data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            { // Kolom Aksi
                targets: -1,
                render: renderActionButtons
            }
        ]
    },
    // pendidikan_dokter
    'pendidikan_dokter': {
        tableId: '#tabel_data_kedokteran',
        modalId: '#modal_data_kedokteran',
        formId: '#form_data_kedokteran',
        scope: 'dataKedokteran', // Tambahkan scope
        columns: [
            { data: null, orderable: false, searchable: false }, // No.
            { data: 'jenjang' },
            { data: 'tahun_masuk' },
            { data: 'tahun_keluar' },
            { data: 'perguruan_tinggi' },
            { data: 'ipk' },
            { data: 'ijazah' }, // Tampilkan nama file
            { data: 'id', orderable: false, searchable: false } // Aksi
        ],
        columnDefs: [
            { targets: 0, render: (d, t, r, m) => m.row + 1 },
            { targets: 6, orderable: false, searchable: false, render: createFileLink },
            { targets: -1, render: renderActionButtons }
            // Tambahkan render untuk 'ijazah' jika perlu (misal, buat link)
        ]
    },
    // pendidikan_nonformal
    'pendidikan_nonformal': {
        tableId: '#tabel_data_nonformal',
        modalId: '#modal_data_nonformal',
        formId: '#form_data_nonformal',
        scope: 'dataNonformal', // Tambahkan scope
        columns: [
            { data: null, orderable: false, searchable: false }, // No.
            { data: 'kursus' },
            { data: 'penyelenggara' },
            { data: 'kota' },
            { data: 'waktu_pelaksanaan' },
            { data: 'sertifikat' }, // Tampilkan nama file
            { data: 'id', orderable: false, searchable: false } // Aksi
        ],
        columnDefs: [
            { targets: 0, render: (d, t, r, m) => m.row + 1 },
            { targets: 5, orderable: false, searchable: false, render: createFileLink },
            { targets: -1, render: renderActionButtons }
        ]
    },
    // organisasi
    'organisasi': {
        tableId: '#tabel_data_organisasi',
        modalId: '#modal_data_organisasi',
        formId: '#form_data_organisasi',
        scope: 'dataOrganisasi', // Tambahkan scope
        columns: [
            { data: null, orderable: false, searchable: false }, // No.
            { data: 'nama_organisasi' },
            { data: 'bidang' },
            { data: 'jabatan' },
            { data: 'tingkat' },
            { data: null }, // Masa Kegiatan (Gabungan)
            { data: 'id', orderable: false, searchable: false } // Aksi
        ],
        columnDefs: [
            { targets: 0, render: (d, t, r, m) => m.row + 1 },
            { // Gabungkan tahun dan bulan
                targets: 5,
                render: (d, t, r) => `${r.tahun || 0} Tahun, ${r.bulan || 0} Bulan`
            },
            { targets: -1, render: renderActionButtons }
        ]
    },
    // karya_tulis
    'karya_tulis': {
        tableId: '#table_data_karya_tulis',
        modalId: '#modal_data_karyatulis',
        formId: '#form_data_karyatulis',
        scope: 'dataKaryaTulis', // Tambahkan scope
        columns: [
            { data: null, orderable: false, searchable: false }, // No.
            { data: 'judul' },
            { data: 'penerbit' },
            { data: 'cover' },
            { data: 'hal_pertama' },
            { data: 'id', orderable: false, searchable: false } // Aksi
        ],
        columnDefs: [
            { targets: 0, render: (d, t, r, m) => m.row + 1 },
            { targets: 3, orderable: false, searchable: false, render: createFileLink }, // Render File
            { targets: 4, orderable: false, searchable: false, render: createFileLink },
            { targets: -1, render: renderActionButtons }
        ]
    },
    // prestasi
    'prestasi': {
        tableId: '#tabel_data_prestasi',
        modalId: '#modal_data_prestasi',
        formId: '#form_data_prestasi',
        scope: 'dataPrestasi', // Tambahkan scope
        columns: [
            { data: null, orderable: false, searchable: false }, // No.
            { data: 'bidang' },
            { data: 'tingkat' },
            { data: 'capaian' }, // Ubah dari 'tahun' ke 'capaian'
            { data: 'sertifikat' },
            { data: 'id', orderable: false, searchable: false } // Aksi
        ],
        columnDefs: [
            { targets: 0, render: (d, t, r, m) => m.row + 1 },
            { targets: 4, orderable: false, searchable: false, render: createFileLink },
            { targets: -1, render: renderActionButtons }
        ]
    },
    // pengalaman_kerja
    'pengalaman_kerja': {
        tableId: '#tabel_data_pekerjaan',
        modalId: '#modal_data_pekerjaan',
        formId: '#form_data_pekerjaan',
        scope: 'dataPekerjaan', // Tambahkan scope
        columns: [
            { data: null, orderable: false, searchable: false }, // No.
            { data: 'instansi' },
            { data: 'jabatan' },
            { data: 'uraian_tugas' },
            { data: null }, // Masa Kerja
            { data: 'id', orderable: false, searchable: false } // Aksi
        ],
        columnDefs: [
            { targets: 0, render: (d, t, r, m) => m.row + 1 },
            { // Gabungkan tgl_masuk dan tgl_keluar
                targets: 4,
                render: (d, t, r) => `${r.tgl_masuk || ''} s/d ${r.tgl_keluar || 'Sekarang'}`
            },
            { targets: -1, render: renderActionButtons }
        ]
    },
    // referensi
    'referensi': {
        tableId: '#tabel_data_referensi',
        modalId: '#modal_data_referensi',
        formId: '#form_data_referensi',
        scope: 'dataReferensi', // Tambahkan scope
        columns: [
            { data: null, orderable: false, searchable: false }, // No.
            { data: 'nama' },
            { data: 'hubungan' },
            { data: 'alamat' },
            { data: 'no_hp' },
            { data: 'id', orderable: false, searchable: false } // Aksi
        ],
        columnDefs: [
            { targets: 0, render: (d, t, r, m) => m.row + 1 },
            { targets: -1, render: renderActionButtons }
        ]
    },
};

// --- PERBAIKAN: Buat mapping dari Tab ID ke Collection Name ---
const tabCollectionMap = {
    'rppds-tab': 'riwayat_ppds',
    'rpdokter-tab': 'pendidikan_dokter',
    'rnonformal-tab': 'pendidikan_nonformal',
    'organisasi-tab': 'organisasi',
    'karyatulis-tab': 'karya_tulis',
    'prestasi-tab': 'prestasi',
    'rpekerjaan-tab': 'pengalaman_kerja',
    'referensi-tab': 'referensi',
    'deskripsi_diri-tab': 'deskripsi_diri'
};
// -----------------------------------------------------------

/**
 * Helper function untuk membuat link file (PDF/Gambar)
 */
function createFileLink(value) {
    if (!value || typeof value !== 'string') {
        return ''; // Tidak ada file
    }

    // value sekarang adalah path RELATIF (misal: 123/456/file.pdf)
    // baseUploadUrl akan menjadi (misal: /member/file/show?path=)
    const fullUrl = baseUploadUrl + value;

    // Tentukan tipe file dari ekstensi
    const extension = value.split('.').pop().toLowerCase();

    if (['jpg', 'jpeg', 'png', 'gif'].includes(extension)) {
        // Jika gambar, buat thumbnail yang bisa diklik
        return `<a href="${fullUrl}" target="_blank">
                    <img src="${fullUrl}" alt="preview" style="width: 60px; height: auto; border-radius: 4px;" />
                </a>`;
    } else if (extension === 'pdf') {
        // Jika PDF, buat link
        return `<a href="${fullUrl}" target="_blank" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-file-pdf"></i> Lihat PDF
                </a>`;
    } else {
        // File lain
        return `<a href="${fullUrl}" target="_blank">Lihat File</a>`;
    }
}

$(function () {

    $('#form_deskripsi_diri .summernote').summernote({
        height: 200,
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']]
        ]
    });


    /**
     * FUNGSI BARU: Memuat data form (datadiri, pernah_ppds)
     */
    function loadInitialData() {
        console.log("Memuat data form...");

        $.ajax({
            url: formDataLoadUrl,
            type: 'GET',
            dataType: 'json',
            data: {}, // Kirim CSRF via GET
            success: function (response) {
                if (response.success && response.data) {
                    const data = response.data;
                    console.log("Data diterima:", data);

                    // 1. Isi form 'datadiri'
                    if (data.datadiri) {
                        $.each(data.datadiri, function (key, value) {
                            const $field = $(`[name="${key}"]`);
                            if ($field.length === 0) return; // Skip jika tidak ada field
                            const fieldType = $field.prop('type'); // Gunakan .prop('type')
                            if ($field.length > 0) {
                                if (fieldType === 'radio') {
                                    // --- HANDLER BARU UNTUK RADIO ---
                                    // Cari radio button dengan nama dan value yang cocok
                                    $(`input[name="${key}"][value="${value}"]`).prop('checked', true);
                                } else if (fieldType === 'file') {
                                    // --- HANDLER UNTUK FILE ---
                                    if (value) {
                                        // Jika ini field file dan ada nilainya (path)
                                        // Tampilkan preview
                                        const fullUrl = baseUploadUrl + value;
                                        if (key === 'foto') {
                                            $('#imgUser').attr('src', fullUrl);
                                        } else if (key === 'bukti_bayar') {
                                            $('#imgBukti').attr('src', fullUrl);
                                        }
                                        // Isi hidden field _path
                                        $(`input[name="${key}_path"]`).val(value);
                                    }
                                } else {
                                    // --- HANDLER LAMA (teks, select, dll) ---
                                    $field.val(value);
                                }
                            }
                        });
                        console.log("Form 'datadiri' telah diisi.");
                    }

                    // 2. Isi form 'pernah_ppds'
                    if (data.pernah_ppds && data.pernah_ppds.pernah_ppds) {
                        $('#pernah_ppds').val(data.pernah_ppds.pernah_ppds);
                        console.log("Form 'pernah_ppds' telah diisi.");
                    }

                    // 3. Isi form 'deskripsi_diri' (BARU)
                    if (data.deskripsi_diri) {
                        const $form = $('#form_deskripsi_diri');
                        // Isi hidden item_id
                        $form.find('input[name="item_id"]').val(data.deskripsi_diri.id);

                        $.each(data.deskripsi_diri, function (key, value) {
                            const $field = $form.find(`[name="${key}"]`);
                            if ($field.length > 0) {
                                if ($field.hasClass('summernote')) {
                                    // Handle summernote
                                    $field.summernote('code', value);
                                } else {
                                    // Handle text input (15a, 16e, dll)
                                    $field.val(value);
                                }
                            }
                        });
                        console.log("Form 'deskripsi_diri' telah diisi.");
                    }

                } else if (response.success && $.isEmptyObject(response.data)) {
                    console.log("Tidak ada data form sebelumnya.");
                } else {
                    console.error("Gagal memuat data:", response.message);
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.error("AJAX Error (load):", textStatus, errorThrown);
                // Tampilkan pesan error ke user jika perlu
            },
            complete: function (response) {
                // Perbarui hash CSRF jika server mengirim yang baru

            }
        });
    }

    // --- Logika Autosave ---
    // --- Variabel Logika Autosave ---
    const $deskripsiForm = $('#form_deskripsi_diri');
    let autosaveTimer = null; // ID untuk setInterval
    let isDirty = false; // Tandai jika ada perubahan
    let isAutosaving = false; // Tandai jika sedang proses AJAX save


    /**
     * Mulai timer autosave.
     * Dipanggil saat tab 'deskripsi_diri' dibuka.
     */
    function startAutosaveTimer() {
        stopAutosaveTimer(); // Hentikan timer sebelumnya (jaga-jaga)

        console.log("Memulai timer autosave (10 detik)...");
        autosaveTimer = setInterval(function () {
            // Cek kondisi
            if (!isDirty) {
                // console.log("Autosave skipped: No changes.");
                return; // Jangan simpan jika tidak ada perubahan
            }
            if (isAutosaving) {
                console.log("Autosave skipped: Save already in progress.");
                return; // Jangan simpan jika sedang dalam proses save
            }

            // Set flag
            isAutosaving = true;
            isDirty = false; // Reset flag. Perubahan baru akan set jadi true lagi.

            // Panggil fungsi autosave
            performAutosave();

        }, 10000); // 10 detik
    }

    /**
     * Hentikan timer autosave.
     * Dipanggil saat pindah tab.
     */
    function stopAutosaveTimer() {
        if (autosaveTimer) {
            clearInterval(autosaveTimer);
            autosaveTimer = null;
            console.log("Timer autosave dihentikan.");
        }
        $('#autosave-status').text(''); // Bersihkan status
    }

    /**
     * Fungsi yang menjalankan AJAX save secara "silent"
     */
    function performAutosave() {
        console.log('Autosaving draft...');
        const $statusEl = $('#autosave-status'); // Elemen status (opsional)
        $statusEl.text('Menyimpan draft...').css('color', '');

        // 1. Sinkronisasi Summernote
        $deskripsiForm.find('.summernote').each(function () {
            $(this).val($(this).summernote('code'));
        });

        // 2. Ambil data form
        const formData = new FormData($deskripsiForm[0]);

        // 3. Ambil info dari tombol Simpan manual
        const $saveButton = $deskripsiForm.closest('.card').find('.SaveBtn');
        const formName = $saveButton.data('label'); // 'deskripsi_diri'
        const formType = $saveButton.data('tipe'); // 'collections'

        formData.append('form_name', formName);
        formData.append('form_type', formType);

        // 4. Kirim AJAX (silent)
        $.ajax({
            url: saveUrl,
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.success) {
                    console.log('Autosave successful.');
                    // Tampilkan feedback visual
                    $statusEl.text('Draft tersimpan.').css('color', 'green').delay(2000).fadeOut('slow', function () {
                        $(this).text('').css('color', '').show();
                    });

                    // Update item_id di form jika ini adalah save pertama
                    if (response.itemId && !$deskripsiForm.find('input[name="item_id"]').val()) {
                        $deskripsiForm.find('input[name="item_id"]').val(response.itemId);
                        console.log('Autosave: item_id di-set ke', response.itemId);
                    }
                } else {
                    // Gagal di sisi server (tapi bukan error)
                    console.warn('Autosave failed:', response.message);
                    $statusEl.text('Gagal menyimpan draft.').css('color', 'red');
                    isDirty = true; // Set 'dirty' lagi agar dicoba ulang
                }
            },
            error: function (jqXHR) {
                console.error('Autosave AJAX error:', jqXHR.responseText);
                $statusEl.text('Error. Menyimpan ulang...').css('color', 'red');
                isDirty = true; // Set 'dirty' lagi agar dicoba ulang
            },
            complete: function () {
                isAutosaving = false; // Izinkan save berikutnya
            }
        });
    }

    // --- Akhir Logika Autosave ---


    /**
     * Inisialisasi DataTable saat tab di-klik
     */
    $('a[data-bs-toggle="pill"]').on('shown.bs.tab', function (e) {
        const tabId = $(e.target).attr('id'); // e.g., 'rppds-tab'
        console.log("Tab " + tabId + " di-klik.");
        // Ambil nama koleksi dari pemetaan
        const collectionName = tabCollectionMap[tabId];

        // Hentikan timer autosave dari tab sebelumnya
        stopAutosaveTimer();

        // Skenario 1: Ini adalah tab 'deskripsi_diri'
        if (collectionName === 'deskripsi_diri') {
            // Cek jika data sudah dimuat (untuk menghindari reload)
            if ($('#form_deskripsi_diri').data('loaded') === true) {
                console.log("'deskripsi_diri' sudah dimuat sebelumnya.");
                return;
            }

            console.log("Memuat data 'deskripsi_diri'...");
            $.ajax({
                url: `${dataLoadUrl}?collection=${collectionName}`,
                type: 'GET',
                dataType: 'json',
                // data: {} (CSRF ditangani global)
                success: function (response) {
                    console.log("Response 'deskripsi_diri':", response);

                    // Gunakan logika parsing dari 'selected code' Anda di sini
                    if (response.data && response.data.length > 0) {
                        const item = response.data[0]; // Data ada di item pertama
                        const $form = $('#form_deskripsi_diri');

                        // Isi hidden item_id
                        $form.find('input[name="item_id"]').val(item.id);

                        // Loop data item dan isi form
                        $.each(item, function (key, value) {
                            const $field = $form.find(`[name="${key}"]`);
                            if ($field.length > 0) {
                                if ($field.hasClass('summernote')) {
                                    // Handle summernote
                                    $field.summernote('code', value);
                                } else {
                                    // Handle text input (15a, 16e, dll)
                                    $field.val(value);
                                }
                            }
                        });

                        $form.data('loaded', true); // Tandai sebagai sudah dimuat
                        console.log("Form 'deskripsi_diri' telah diisi.");
                    } else {
                        console.log("Tidak ada data 'deskripsi_diri' yang ditemukan.");
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.error("Gagal memuat 'deskripsi_diri':", textStatus, errorThrown);
                    alert("Gagal memuat data deskripsi diri.");
                }
            });
            // Mulai timer autosave
            startAutosaveTimer();
        }

        else if (collectionName && tableConfigs[collectionName] && !activeDataTables[tabId]) {
            console.log("Memuat DataTable untuk koleksi:", collectionName);
            const config = tableConfigs[collectionName];

            const dt = $(config.tableId).DataTable({
                processing: true,
                serverSide: false,
                ajax: {
                    url: `${dataLoadUrl}?collection=${collectionName}`,
                    dataSrc: 'data'
                },
                columns: config.columns,
                columnDefs: config.columnDefs,
                responsive: true,
                language: {
                    emptyTable: "Tidak ada data"
                }
            });

            // Simpan instance DT
            activeDataTables[tabId] = dt;
        }
    });

    /**
     * Membersihkan error validasi
     */
    function clearValidationErrors(formId) {
        $(`${formId} .help-block`).text('');
        $(`${formId} .form-control`).removeClass('is-invalid'); // Jika Anda pakai Bootstrap 5
    }

    /**
      * Menampilkan error validasi
      */
    function showValidationErrors(formId, errors) {
        // --- PERBAIKAN DIMULAI DI SINI ---
        $.each(errors, function (key, value) {
            // 1. Dapatkan field
            const $field = $(`${formId} [name="${key}"]`);
            if ($field.length === 0) {
                console.warn(`showValidationErrors: Tidak dapat menemukan field untuk key "${key}"`);
                return; // Lanjut ke field berikutnya
            }

            $field.addClass('is-invalid');

            let $helpBlock;

            if ($field.attr('type') === 'radio') {
                // Skenario 1: Radio button (struktur: <div> <input> <input> <span.help-block> </div>)
                $helpBlock = $field.closest('div').find('.help-block');
            } else {
                // Skenario 2: Input/Select/Textarea standar
                // Coba cari sibling (saudara) dulu
                $helpBlock = $field.siblings('.help-block');

                if ($helpBlock.length === 0) {
                    // Skenario 3: Input di dalam input-group (struktur: <div.input-group> <input> </div> <span.help-block>)
                    $helpBlock = $field.closest('.input-group').siblings('.help-block');
                }

                if ($helpBlock.length === 0) {
                    // Skenario 4: Fallback ke parent (struktur: <div.col-md-3> <input> <span.help-block> </div>)
                    $helpBlock = $field.parent().find('.help-block');
                }
            }

            // 5. Tampilkan error
            if ($helpBlock.length > 0) {
                // Ambil <span> pertama yang ditemukan
                $helpBlock.first().text(value).addClass('text-danger');
            } else {
                console.warn(`showValidationErrors: Tidak dapat menemukan .help-block untuk field "${key}"`);
            }
        });
        // --- AKHIR PERBAIKAN ---
    }


    /**
     * Mengosongkan form modal dan hidden item_id
     */
    function resetModalForm(formId) {
        $(formId)[0].reset(); // Reset form
        $(formId).find('input[name="item_id"]').val(''); // Kosongkan item_id
        clearValidationErrors(formId);
    }

    /**
     * Meng-handle submit AJAX (untuk Forms dan Collections)
     */
    function submitAjax(formId, $button) {
        const $form = $(formId);
        const formData = new FormData($form[0]);

        const formName = $button.data('label');
        const formType = $button.data('tipe');



        formData.append('form_name', formName);
        formData.append('form_type', formType);

        // Cek jika item_id ada (untuk edit collection)
        const itemId = $form.find('input[name="item_id"]').val();
        if (itemId) {
            formData.append('item_id', itemId);
        }

        // Tampilkan loading
        $button.prop('disabled', true).text('Menyimpan...');
        clearValidationErrors(formId);

        $.ajax({
            url: saveUrl,
            type: 'POST',
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.success) {
                    // Sukses!
                    // Tampilkan notifikasi (misal: SweetAlert/Toastr)
                    // alert(response.message || 'Data berhasil disimpan.');
                    Swal.fire({
                        title: 'Berhasil',
                        text: response.message || 'Data berhasil disimpan.',
                        icon: 'success',
                    })

                    if (formType === 'collections') {
                        if ($button.closest('.modal').length > 0) {
                            // Ini dari MODAL (DataTables)
                            $form.find('input[name="item_id"]').val(response.itemId);

                            const tabId = $('.nav-pills .nav-link.active').attr('id');
                            if (activeDataTables[tabId]) {
                                activeDataTables[tabId].ajax.reload();
                            }
                            $form.closest('.modal').modal('hide');
                        } else {
                            // Ini dari FORM COLLECTION (Deskripsi Diri)
                            // Update item_id jika ini adalah 'insert' pertama
                            if (!$form.find('input[name="item_id"]').val()) {
                                $form.find('input[name="item_id"]').val(response.itemId);
                            }
                        }
                    } else if (formType === 'forms' && formName === 'datadiri') {
                        // Jika save 'datadiri' sukses, perbarui preview gambar
                        // Ini penting jika user baru saja upload file
                        loadInitialData();
                    }
                } else {
                    // Gagal (tapi bukan validasi)
                    alert(response.message || 'Terjadi kesalahan.');
                    Swal.fire({ title: 'Gagal', text: response.message || 'Terjadi kesalahan.', icon: 'error' });
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                const response = jqXHR.responseJSON;
                if (response && response.errors) {
                    // Error validasi
                    showValidationErrors(formId, response.errors);
                } else {
                    // Error server
                    //alert(response.message || 'Error: ' + errorThrown);
                    alert(response.message || 'Terjadi kesalahan.');
                    Swal.fire({ title: 'Gagal', text: response.message || 'Terjadi kesalahan. ' + errorThrown, icon: 'error' });
                }
            },
            complete: function (response) {
                // Selesai (sukses atau gagal)
                $button.prop('disabled', false).text('Simpan');

            }
        });
    }




    // --- Event Handlers ---

    // 1. Tombol "Simpan" (di dalam modal)
    $('.modal .SaveBtn').on('click', function (e) {
        e.preventDefault();
        const $button = $(this);
        const formId = '#' + $button.closest('.modal-content').find('form').attr('id');
        submitAjax(formId, $button);
    });

    // 2. Tombol "Simpan" (di tab 'datadiri' dan 'deskripsi_diri')
    // Handler ini sekarang menangani KEDUA form non-modal
    $('.tab-pane .SaveBtn').on('click', function (e) {
        e.preventDefault();
        const $button = $(this);
        const formName = $button.data('label');
        let formId;

        // Tentukan formId berdasarkan data-label tombol
        if (formName === 'datadiri') { // data_biodata untuk backward compatibility
            formId = '#form_datadiri';
        } else if (formName === 'deskripsi_diri') {
            formId = '#form_deskripsi_diri';
        } else {
            console.error("Unknown form label on tab button:", formName);
            return;
        }

        submitAjax(formId, $button);
    });

    // 3. Select 'pernah_ppds' (auto-save)
    $('#pernah_ppds').on('change', function () {
        const $field = $(this);
        const formName = 'pernah_ppds';
        const formType = 'forms';
        const value = $field.val();

        // Kirim data
        const postData = {

            form_name: formName,
            form_type: formType,
            pernah_ppds: value
        };

        // Nonaktifkan field saat menyimpan
        $field.prop('disabled', true);
        clearValidationErrors('#rppds'); // Hapus error di tab

        $.ajax({
            url: saveUrl,
            type: 'POST',
            data: postData,
            dataType: 'json',
            success: function (response) {
                // Tampilkan notifikasi (opsional)
                // console.log("Data 'pernah_ppds' disimpan.");
            },
            error: function (jqXHR, textStatus, errorThrown) {
                const response = jqXHR.responseJSON;
                if (response && response.errors) {
                    showValidationErrors('#rppds', response.errors);
                } else {
                    alert('Gagal menyimpan: ' + errorThrown);
                }
            },
            complete: function (response) {
                $field.prop('disabled', false);

            }
        });
    });

    // 4. Tombol "Tambah" (dari uiButtons.js)
    // HAPUS handler '.btn-add' yang lama
    // $(document).on('click', '.btn-add', function() { ... });

    // GANTI DENGAN HANDLER EVENT ui:add
    $(document).on('ui:add', function (e, ctx) {
        // ctx.scope akan berisi 'dataPPDS', 'dataKedokteran', dll.
        if (!ctx.scope) return;

        // Cari config berdasarkan scope
        const config = Object.values(tableConfigs).find(c => c.scope === ctx.scope);

        if (config && config.formId && config.modalId) {
            resetModalForm(config.formId); // Kosongkan form
            $(config.modalId).modal('show'); // Tampilkan modal
        } else {
            console.error("Tidak bisa menemukan config modal untuk scope:", ctx.scope);
        }
    });


    // 5. Tombol "Edit" (di dalam baris DataTable)
    $(document).on('click', '.btn-edit', function () {
        const $row = $(this).closest('tr');
        const $table = $(this).closest('table.tableData');
        const tableId = $table.attr('id');

        const tabId = $('.nav-pills .nav-link.active').attr('id');
        const collectionName = tabCollectionMap[tabId];

        if (!collectionName || !activeDataTables[tabId]) {
            console.error("Instance DataTable tidak ditemukan untuk tabel:", tableId);
            return;
        }

        const rowData = activeDataTables[tabId].row($row).data();
        const config = tableConfigs[collectionName];

        if (rowData && config && config.formId && config.modalId) {
            resetModalForm(config.formId);

            $.each(rowData, function (key, value) {
                const $field = $(`${config.formId} [name="${key}"]`);
                if ($field.length > 0 && $field.attr('type') !== 'file') {
                    $field.val(value);
                } else if (value) {
                    // Ini adalah field file, isi _path
                    $(`${config.formId} [name="${key}_path"]`).val(value);
                }
                // TODO: Tampilkan preview/link file yang ada
            });

            $(`${config.formId} input[name="item_id"]`).val(rowData.id);
            $(config.modalId).modal('show');
        } else {
            console.error("Gagal mendapatkan data baris atau config modal.");
        }
    });

    // 6. FUNGSI BARU: Tombol "Hapus" (di dalam baris DataTable)
    $(document).on('click', '.btn-delete', function () {
        const $btn = $(this);
        const $row = $btn.closest('tr');
        const $table = $btn.closest('table.tableData');

        // Dapatkan instance DataTable
        const tabId = $('.nav-pills .nav-link.active').attr('id');
        const collectionName = tabCollectionMap[tabId];
        const dtInstance = activeDataTables[tabId];

        if (!collectionName || !dtInstance) {
            console.error("Tidak dapat menemukan instance DataTable aktif.");
            return;
        }

        // Dapatkan data untuk baris ini
        const rowData = dtInstance.row($row).data();
        const itemId = rowData.id;

        // Tampilkan konfirmasi SweetAlert
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Anda akan menghapus data ini. Tindakan ini tidak dapat dibatalkan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // User menekan "Ya, hapus!"

                // Tampilkan loading
                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

                $.ajax({
                    url: deleteItemUrl, // Endpoint baru
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        collection_name: collectionName,
                        item_id: itemId
                        // CSRF akan ditangani secara global
                    },
                    success: function (response) {
                        if (response.success) {
                            Swal.fire(
                                'Dihapus!',
                                response.message || 'Data Anda telah dihapus.',
                                'success'
                            );
                            // Reload DataTable
                            dtInstance.ajax.reload();
                        } else {
                            Swal.fire('Gagal', response.message || 'Gagal menghapus item.', 'error');
                            $btn.prop('disabled', false).html('<i class="fas fa-trash"></i>');
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        const response = jqXHR.responseJSON;
                        Swal.fire('Error', response.message || 'Terjadi kesalahan: ' + errorThrown, 'error');
                        $btn.prop('disabled', false).html('<i class="fas fa-trash"></i>');
                    }
                });
            }
        });
    });

    // 7. HANDLER BARU: Tombol "Reload" (dari uiButtons.js)
    $(document).on('ui:reload', function (e, ctx) {
        if (!ctx.scope) return;
        const config = Object.values(tableConfigs).find(c => c.scope === ctx.scope);

        if (config) {
            const collectionName = Object.keys(tableConfigs).find(key => tableConfigs[key].scope === ctx.scope);
            const tabId = Object.keys(tabCollectionMap).find(key => tabCollectionMap[key] === collectionName);

            if (tabId && activeDataTables[tabId]) {
                activeDataTables[tabId].ajax.reload(null, false);
            }
        }
    });


    // --- PANGGIL FUNGSI LOAD SAAT HALAMAN DIBUKA ---
    loadInitialData();

});

