/* file: biodata2 + datadiri5 */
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
 */
const tableConfigs = {
    // data_pendidikan (dari biodata2Konten.php)
    'data_pendidikan': {
        tableId: '#tabel_data_pendidikan',
        modalId: '#modal_data_pendidikan',
        formId: '#form_data_pendidikan',
        scope: 'dataPendidikan',
        columns: [
            { data: null, orderable: false, searchable: false }, // No.
            { data: 'jenjang' },
            { data: 'nama_institusi' },
            { data: 'kota' },
            { data: 'tahun' },
            { data: 'id', orderable: false, searchable: false } // Aksi
        ],
        columnDefs: [
            { targets: 0, render: (d, t, r, m) => m.row + 1 },
            { targets: -1, render: renderActionButtons }
        ]
    },
    // data_pekerjaan (dari biodata2Konten.php)
    'data_pekerjaan': {
        tableId: '#tabel_data_pekerjaan',
        modalId: '#modal_data_pekerjaan',
        formId: '#form_data_pekerjaan',
        scope: 'dataPekerjaan',
        columns: [
            { data: null, orderable: false, searchable: false }, // No.
            { data: 'instansi' },
            { data: 'alamat_instansi' },
            { data: 'jabatan' },
            { data: 'tgl_masuk' }, // Diubah dari "Dari Tahun"
            { data: 'tgl_keluar' }, // Diubah dari "Sampai Tahun"
            { data: 'gaji' },
            { data: 'alasan_berhenti' },
            { data: 'id', orderable: false, searchable: false } // Aksi
        ],
        columnDefs: [
            { targets: 0, render: (d, t, r, m) => m.row + 1 },
            { targets: -1, render: renderActionButtons }
        ]
    },
    // data_organisasi (dari biodata2Konten.php)
    'data_organisasi': {
        tableId: '#tabel_data_organisasi',
        modalId: '#modal_data_organisasi',
        formId: '#form_data_organisasi',
        scope: 'dataOrganisasi',
        columns: [
            { data: null, orderable: false, searchable: false }, // No.
            { data: 'nama_organisasi' },
            { data: 'jenis_organisasi' },
            { data: 'jabatan' },
            { data: 'tahun' },
            { data: 'id', orderable: false, searchable: false } // Aksi
        ],
        columnDefs: [
            { targets: 0, render: (d, t, r, m) => m.row + 1 },
            { targets: -1, render: renderActionButtons }
        ]
    },
};

// --- Pemetaan dari Tab ID ke Collection Name ---
const tabCollectionMap = {
    'rpendidikan-tab': 'data_pendidikan',
    'rpekerjaan-tab': 'data_pekerjaan',
    'organisasi-tab': 'data_organisasi',
    'deskripsi_diri-tab': 'deskripsi_diri'
};

/**
 * Helper function untuk membuat link file (PDF/Gambar)
 * (Disertakan untuk kompatibilitas, meskipun form ini tidak memiliki upload file)
 */
function createFileLink(value) {
    if (!value || typeof value !== 'string') return '';
    const fullUrl = baseUploadUrl + value;
    const extension = value.split('.').pop().toLowerCase();
    if (['jpg', 'jpeg', 'png', 'gif'].includes(extension)) {
        return `<a href="${fullUrl}" target="_blank"><img src="${fullUrl}" alt="preview" style="width: 60px; height: auto; border-radius: 4px;" /></a>`;
    } else if (extension === 'pdf') {
        return `<a href="${fullUrl}" target="_blank" class="btn btn-sm btn-outline-danger"><i class="fas fa-file-pdf"></i> Lihat PDF</a>`;
    } else {
        return `<a href="${fullUrl}" target="_blank">Lihat File</a>`;
    }
}

$(function () {

    // Inisialisasi Summernote untuk tab Inventori Diri
    $('#form_deskripsi_diri .summernote').summernote({
        height: 150, // Dibuat lebih pendek
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']]
        ]
    });


    /**
     * Memuat data form awal (semua yang tipe 'forms' + 'deskripsi_diri')
     */
    function loadInitialData() {
        console.log("Memuat data form...");

        $.ajax({
            url: formDataLoadUrl,
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                if (response.success && response.data) {
                    const data = response.data;
                    console.log("Data diterima:", data);

                    // 1. Isi form 'data_biodata' (dari biodata2Konten)
                    if (data.data_biodata) {
                        $.each(data.data_biodata, function (key, value) {
                            const $field = $(`#form_data_biodata [name="${key}"]`);
                            if ($field.length === 0) return;
                            const fieldType = $field.prop('type');

                            if (fieldType === 'radio') {
                                $(`input[name="${key}"][value="${value}"]`).prop('checked', true);
                            } else if (fieldType === 'checkbox') {
                                // Handle checkbox 'valid_agreement'
                                if (key === 'valid_agreement' && value == "1") {
                                    $('[name="valid_agreement"]').prop('checked', true);
                                }
                            } else {
                                $field.val(value);
                            }
                        });
                        console.log("Form 'data_biodata' telah diisi.");
                    }

                    // 2. Isi form 'data_keahlian' (dari biodata2Konten)
                    if (data.data_keahlian && data.data_keahlian.keahlian) {
                        $('#form_data_keahlian #keahlian').val(data.data_keahlian.keahlian);
                        console.log("Form 'data_keahlian' telah diisi.");
                    }

                    // 3. Isi form 'data_kegiatan' (dari biodata2Konten)
                    if (data.data_kegiatan) {
                        if (data.data_kegiatan.hobi) $('#form_data_kegiatan #hobi').val(data.data_kegiatan.hobi);
                        if (data.data_kegiatan.pengalaman_memimpin) $('#form_data_kegiatan #pengalaman_memimpin').val(data.data_kegiatan.pengalaman_memimpin);
                        console.log("Form 'data_kegiatan' telah diisi.");
                    }



                } else if (response.success && $.isEmptyObject(response.data)) {
                    console.log("Tidak ada data form sebelumnya.");
                } else {
                    console.error("Gagal memuat data:", response.message);
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.error("AJAX Error (load):", textStatus, errorThrown);
            }
        });
    }

    // --- Logika Autosave untuk 'deskripsi_diri' ---
    const $deskripsiForm = $('#form_deskripsi_diri');
    let autosaveTimer = null;
    let isDirty = false;
    let isAutosaving = false;

    /**
     * Inisialisasi DataTable saat tab di-klik
     */
    $('a[data-bs-toggle="pill"]').on('shown.bs.tab', function (e) {
        const tabId = $(e.target).attr('id'); // e.g., 'rpendidikan-tab'
        const collectionName = tabCollectionMap[tabId];

        // Hentikan autosave jika pindah dari tab deskripsi_diri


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

        }
        // Skenario 2: Ini adalah tab collection (DataTable)
        else if (collectionName && tableConfigs[collectionName] && !activeDataTables[tabId]) {
            console.log("Memuat DataTable untuk koleksi:", collectionName);
            const config = tableConfigs[collectionName];

            const dt = $(config.tableId).DataTable({
                processing: true,
                serverSide: false, // Data dimuat sekali via AJAX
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
            activeDataTables[tabId] = dt;
        }
    });



    // Panggil fungsi load saat halaman dibuka
    loadInitialData();

});