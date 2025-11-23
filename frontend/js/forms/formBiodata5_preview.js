/* file: biodataPMB + inventoryPMB */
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
    // data_pendidikan (dari biodataPMB.php)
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
    // data_keluarga (dari biodataPMB.php)
    'data_keluarga': {
        tableId: '#tabel_data_keluarga',
        modalId: '#modal_data_keluarga',
        formId: '#form_data_keluarga',
        scope: 'dataKeluarga',
        columns: [
            { data: 'posisi' },
            { data: 'nama' },
            { data: 'gender' },
            { data: 'usia' },
            { data: 'pendidikan' },
            { data: 'pekerjaan' },
            { data: 'id', orderable: false, searchable: false } // Aksi
        ],
        columnDefs: [
            { targets: -1, render: renderActionButtons }
        ]
    },
    // data_organisasi (dari biodataPMB.php)
    'data_organisasi': {
        tableId: '#tabel_data_organisasi',
        modalId: '#modal_data_organisasi',
        formId: '#form_data_organisasi',
        scope: 'dataOrganisasi',
        columns: [
            { data: null, orderable: false, searchable: false }, // No.
            { data: 'nama_organisasi' },
            { data: 'jenis_organisasi' }, // Sesuai HTML, 'Bidang' diisi ke 'jenis_organisasi'
            { data: 'jabatan' },
            { data: 'tahun' },
            { data: 'id', orderable: false, searchable: false } // Aksi
        ],
        columnDefs: [
            { targets: 0, render: (d, t, r, m) => m.row + 1 },
            { targets: -1, render: renderActionButtons }
        ]
    },
    // data_prestasi (dari biodataPMB.php)
    'data_prestasi': {
        tableId: '#tabel_data_prestasi',
        modalId: '#modal_data_prestasi',
        formId: '#form_data_prestasi',
        scope: 'dataPrestasi',
        columns: [
            { data: null, orderable: false, searchable: false }, // No.
            { data: 'tahun' },
            { data: 'capaian' },
            { data: 'tingkat' },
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
    'keluarga-tab': 'data_keluarga',
    'prestasi-tab': 'data_prestasi',
    'lainnya-tab': 'data_organisasi', // Tab 'Lainnya' berisi tabel 'data_organisasi'
    'pilihan_pendidikan-tab': 'pilihan_pendidikan', // Form naratif
    'tuntutan_akademik-tab': 'tuntutan_akademik', // Form naratif
    'kendala-tab': 'data_kendala', // Form naratif
    'rencana_belajar-tab': 'data_rencana_belajar', // Form naratif
    'deskripsi_diri-tab': 'deskripsi_diri' // Form naratif (autosave)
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

    // Inisialisasi Summernote untuk SEMUA tab naratif
    $('.tab-content .summernote').summernote({
        height: 150,
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']]
        ]
    });


    /**
     * Mengisi form dengan data yang sudah ada
     */
    function fillForm(formId, data) {
        const $form = $(formId);
        // Set item_id jika ini adalah collection
        if (data.id) {
            $form.find('input[name="item_id"]').val(data.id);
        }

        $.each(data, function (key, value) {
            const $field = $form.find(`[name="${key}"]`);
            if ($field.length > 0) {
                if ($field.hasClass('summernote')) {
                    $field.summernote('code', value);
                } else if ($field.prop('type') === 'radio') {
                    $form.find(`input[name="${key}"][value="${value}"]`).prop('checked', true);
                } else if ($field.prop('type') === 'checkbox') {
                    if (value == "1") $field.prop('checked', true);
                } else {
                    $field.val(value);
                }
            }
        });
    }

    /**
     * Memuat data form awal (semua yang tipe 'forms' + 'collections' non-datatable)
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

                    // 1. Isi form 'data_biodata' (forms)
                    if (data.data_biodata) {
                        fillForm('#form_data_biodata', data.data_biodata);
                        // Handle checkbox/radio di luar form
                        if (data.data_biodata.valid_agreement == "1") $('[name="valid_agreement"]').prop('checked', true);
                        if (data.data_biodata.inform_concern) $(`[name="inform_concern"][value="${data.data_biodata.inform_concern}"]`).prop('checked', true);

                        console.log("Form 'data_biodata' telah diisi.");
                    }

                    // 2. Isi form 'pilihan_pendidikan' (collections)
                    if (data.pilihan_pendidikan) {
                        fillForm('#form_pilihan_pendidikan', data.pilihan_pendidikan);
                        console.log("Form 'pilihan_pendidikan' telah diisi.");
                    }

                    // 3. Isi form 'tuntutan_akademik' (collections)
                    if (data.tuntutan_akademik) {
                        fillForm('#form_tuntutan_akademik', data.tuntutan_akademik);
                        console.log("Form 'tuntutan_akademik' telah diisi.");
                    }

                    // 4. Isi form 'data_kendala' (collections)
                    if (data.data_kendala) {
                        fillForm('#form_data_kendala', data.data_kendala);
                        console.log("Form 'data_kendala' telah diisi.");
                    }

                    // 5. Isi form 'data_rencana_belajar' (collections)
                    if (data.data_rencana_belajar) {
                        fillForm('#form_data_rencana_belajar', data.data_rencana_belajar);
                        console.log("Form 'data_rencana_belajar' telah diisi.");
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