import 'summernote/dist/summernote-bs5.css';
import 'daterangepicker/daterangepicker.css';
import '../../css/summernote-font.css';
import $ from 'jquery';
import Swal from 'sweetalert2';

import '../common/jquery-bs5-bridge.js';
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

const registrationID = $('#registration_id').val();

// URL Endpoints
//const saveUrl = '/member/form/save';
const dataLoadUrl = `/events/form/data/${registrationID}`; // Endpoint untuk DataTables
const formDataLoadUrl = `/events/form/load/${registrationID}`; // Endpoint BARU untuk memuat form
//const deleteItemUrl = '/member/form/delete-item';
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







    /**
     * Inisialisasi DataTable saat tab di-klik
     */
    $('a[data-bs-toggle="pill"]').on('shown.bs.tab', function (e) {
        const tabId = $(e.target).attr('id'); // e.g., 'rppds-tab'
        console.log("Tab " + tabId + " di-klik.");
        // Ambil nama koleksi dari pemetaan
        const collectionName = tabCollectionMap[tabId];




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

