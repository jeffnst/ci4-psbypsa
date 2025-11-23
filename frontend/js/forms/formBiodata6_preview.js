/* file: biodata3Konten (tanpa deskripsi diri) */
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
    // data_pendidikan (dari biodata3Konten.php)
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
    // data_pelatihan (BARU dari biodata3Konten.php)
    'data_pelatihan': {
        tableId: '#tabel_data_pelatihan',
        modalId: '#modal_data_pelatihan',
        formId: '#form_data_pelatihan',
        scope: 'dataPelatihan',
        columns: [
            { data: null, orderable: false, searchable: false }, // No.
            { data: 'nama_kegiatan' },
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
    // data_pekerjaan (dari biodata3Konten.php)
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
    // data_organisasi (dari biodata3Konten.php)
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
    'rpelatihan-tab': 'data_pelatihan',
    'rpekerjaan-tab': 'data_pekerjaan',
    'organisasi-tab': 'data_organisasi'
    // Tidak ada deskripsi_diri
};

/**
 * Helper function untuk membuat link file (PDF/Gambar)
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

    // Tidak ada summernote di form ini

    /**
     * Memuat data form awal (hanya data_biodata)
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

                    // 1. Isi form 'data_biodata' (dari biodata3Konten)
                    if (data.data_biodata) {
                        $.each(data.data_biodata, function (key, value) {
                            const $field = $(`#form_data_biodata [name="${key}"]`);
                            if ($field.length === 0) return;
                            const fieldType = $field.prop('type');

                            if (fieldType === 'radio') {
                                $(`input[name="${key}"][value="${value}"]`).prop('checked', true);
                            } else if (fieldType === 'checkbox') {
                                if (key === 'valid_agreement' && value == "1") {
                                    $('[name="valid_agreement"]').prop('checked', true);
                                }
                            } else if (fieldType === 'file') {
                                // Handle file preview
                                if (key === 'foto' && value) {
                                    $('#imgUser').attr('src', baseUploadUrl + value);
                                }
                            } else {
                                $field.val(value);
                            }
                        });
                        // Handle radio/checkbox di luar form
                        if (data.data_biodata.valid_agreement == "1") $('[name="valid_agreement"]').prop('checked', true);
                        if (data.data_biodata.inform_concern) $(`[name="inform_concern"][value="${data.data_biodata.inform_concern}"]`).prop('checked', true);

                        console.log("Form 'data_biodata' telah diisi.");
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

    // --- Logika Autosave Dihapus ---


    /**
     * Inisialisasi DataTable saat tab di-klik
     */
    $('a[data-bs-toggle="pill"]').on('shown.bs.tab', function (e) {
        const tabId = $(e.target).attr('id'); // e.g., 'rpendidikan-tab'
        const collectionName = tabCollectionMap[tabId];

        // Skenario: Ini adalah tab collection (DataTable)
        if (collectionName && tableConfigs[collectionName] && !activeDataTables[tabId]) {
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