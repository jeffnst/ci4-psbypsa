/* file: biodataPMB + inventoryPMB */
import 'summernote/dist/summernote-bs5.css';
import 'daterangepicker/daterangepicker.css';
import '../../css/summernote-font.css';
import $ from 'jquery';
import Swal from 'sweetalert2';

import '../../js/common/jquery-bs5-bridge.js';
import 'datatables.net-bs5';

import 'daterangepicker';
import 'summernote/dist/summernote-bs5';
const SITE_URL = window.App?.SITE_URL || (window.SITE_URL ?? '/');


// URL Endpoints
const saveUrl = '/member/form/save';
const dataLoadUrl = '/member/form/data'; // Endpoint untuk DataTables
const formDataLoadUrl = '/member/form/load'; // Endpoint untuk memuat form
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

    // Tandai 'dirty' saat ada input di form deskripsi
    $deskripsiForm.on('input change', 'input, textarea, select', function () {
        isDirty = true;
    });
    // Handler khusus untuk Summernote
    $deskripsiForm.find('.summernote').on('summernote.change', function (we, contents, $editable) {
        isDirty = true;
    });

    function startAutosaveTimer() {
        stopAutosaveTimer();
        console.log("Memulai timer autosave (10 detik)...");
        autosaveTimer = setInterval(function () {
            if (!isDirty || isAutosaving) return;
            isAutosaving = true;
            isDirty = false;
            performAutosave();
        }, 10000); // 10 detik
    }

    function stopAutosaveTimer() {
        if (autosaveTimer) {
            clearInterval(autosaveTimer);
            autosaveTimer = null;
            console.log("Timer autosave dihentikan.");
        }
        $('#autosave-status').text('');
    }

    function performAutosave() {
        console.log('Autosaving draft...');
        const $statusEl = $('#autosave-status');
        $statusEl.text('Menyimpan draft...').css('color', '');

        // 1. Sinkronisasi Summernote
        $deskripsiForm.find('.summernote').each(function () {
            $(this).val($(this).summernote('code'));
        });

        // 2. Ambil data form
        const formData = new FormData($deskripsiForm[0]);

        // 3. Ambil info dari tombol Simpan manual
        const $saveButton = $('#btnSaveDeskripsi'); // Tombol simpan di form deskripsi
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
                    $statusEl.text('Draft tersimpan.').css('color', 'green').delay(2000).fadeOut('slow', function () {
                        $(this).text('').css('color', '').show();
                    });
                    if (response.itemId && !$deskripsiForm.find('input[name="item_id"]').val()) {
                        $deskripsiForm.find('input[name="item_id"]').val(response.itemId);
                        console.log('Autosave: item_id di-set ke', response.itemId);
                    }
                } else {
                    console.warn('Autosave failed:', response.message);
                    $statusEl.text('Gagal menyimpan draft.').css('color', 'red');
                    isDirty = true;
                }
            },
            error: function (jqXHR) {
                console.error('Autosave AJAX error:', jqXHR.responseText);
                $statusEl.text('Error. Menyimpan ulang...').css('color', 'red');
                isDirty = true;
            },
            complete: function () {
                isAutosaving = false;
            }
        });
    }
    // --- Akhir Logika Autosave ---


    /**
     * Inisialisasi DataTable saat tab di-klik
     */
    $('a[data-bs-toggle="pill"]').on('shown.bs.tab', function (e) {
        const tabId = $(e.target).attr('id'); // e.g., 'rpendidikan-tab'
        const collectionName = tabCollectionMap[tabId];

        // Hentikan autosave jika pindah dari tab deskripsi_diri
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

    /**
     * Membersihkan error validasi
     */
    function clearValidationErrors(formId) {
        $(`${formId} .help-block`).text('');
        $(`${formId} .form-control`).removeClass('is-invalid');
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
        $(formId)[0].reset();
        $(formId).find('input[name="item_id"]').val('');
        clearValidationErrors(formId);
    }

    /**
     * Meng-handle submit AJAX (untuk Forms dan Collections)
     */
    function submitAjax(formId, $button) {
        const $form = $(formId);
        const $statusEl = $('#autosave-status'); // Untuk feedback simpan manual DSD

        let postData;

        if (formId === '#form_data_biodata') {
            postData = $form.serializeArray(); // Ambil data form
            postData.push({ name: 'form_name', value: $button.data('label') });
            postData.push({ name: 'form_type', value: $button.data('tipe') });
            postData.push({
                name: 'valid_agreement',
                value: $('[name="valid_agreement"]').is(':checked') ? '1' : ''
            });
            postData.push({
                name: 'inform_concern',
                value: $('[name="inform_concern"]:checked').val() || ''
            });
        } else {
            // Untuk semua form lain (modal, naratif, deskripsi_diri)
            // Sinkronkan summernote jika ada
            $form.find('.summernote').each(function () {
                $(this).val($(this).summernote('code'));
            });

            postData = new FormData($form[0]);
            postData.append('form_name', $button.data('label'));
            postData.append('form_type', $button.data('tipe'));

            const itemId = $form.find('input[name="item_id"]').val();
            if (itemId) {
                postData.append('item_id', itemId);
            }
        }

        // Tampilkan loading
        $button.prop('disabled', true).text('Menyimpan...');
        clearValidationErrors(formId);

        const isFormData = (postData instanceof FormData);

        $.ajax({
            url: saveUrl,
            type: 'POST',
            data: postData,
            dataType: 'json',
            processData: isFormData ? false : undefined,
            contentType: isFormData ? false : undefined,
            success: function (response) {
                if (response.success) {
                    //alert(response.message || 'Data berhasil disimpan.');
                    Swal.fire({
                        titel: 'Berhasil',
                        text: response.message || 'Data berhasil disimpan.',
                        icon: 'success',
                    })

                    const formType = $button.data('tipe');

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
                            // Ini dari FORM COLLECTION (Naratif / Deskripsi Diri)
                            if (response.itemId && !$form.find('input[name="item_id"]').val()) {
                                $form.find('input[name="item_id"]').val(response.itemId);
                            }
                            // Handle autosave feedback jika ini deskripsi_diri
                            if ($button.attr('id') === 'btnSaveDeskripsi') {
                                isDirty = false;
                                $statusEl.text('Tersimpan.').css('color', 'green').delay(2000).fadeOut('slow', function () {
                                    $(this).text('').css('color', '').show();
                                });
                            }
                        }
                    }
                } else {
                    // alert(response.message || 'Terjadi kesalahan.');
                    Swal.fire({
                        title: 'Gagal',
                        text: response.message || 'Terjadi kesalahan.',
                        icon: 'error',
                    });
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                const response = jqXHR.responseJSON;
                if (response && response.errors) {
                    showValidationErrors(formId, response.errors);
                } else {
                    //alert(response.message || 'Error: ' + errorThrown);
                    Swal.fire({
                        title: 'Gagal',
                        text: response.message || 'Terjadi kesalahan. ' + errorThrown,
                        icon: 'error',
                    });
                }
            },
            complete: function () {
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

    // 2. Tombol "Simpan" (di tab)
    $('.tab-pane .SaveBtn').on('click', function (e) {
        e.preventDefault();
        const $button = $(this);
        const formLabel = $button.data('label');

        let actualFormId;
        if (formLabel === 'data_biodata') {
            actualFormId = '#form_data_biodata';
        } else if (formLabel === 'pilihan_pendidikan') {
            actualFormId = '#form_pilihan_pendidikan';
        } else if (formLabel === 'tuntutan_akademik') {
            actualFormId = '#form_tuntutan_akademik';
        } else if (formLabel === 'data_kendala') {
            actualFormId = '#form_data_kendala';
        } else if (formLabel === 'data_rencana_belajar') {
            actualFormId = '#form_data_rencana_belajar';
        } else if (formLabel === 'deskripsi_diri') {
            actualFormId = '#form_deskripsi_diri';
        } else {
            // Fallback
            actualFormId = '#' + $button.closest('.tab-pane').find('form').attr('id');
        }

        submitAjax(actualFormId, $button);
    });


    // 3. Tombol "Tambah" (dari uiButtons.js)
    $(document).on('ui:add', function (e, ctx) {
        if (!ctx.scope) return;
        const config = Object.values(tableConfigs).find(c => c.scope === ctx.scope);
        if (config && config.formId && config.modalId) {
            resetModalForm(config.formId);
            $(config.modalId).modal('show');
        } else {
            console.error("Tidak bisa menemukan config modal untuk scope:", ctx.scope);
        }
    });

    // 4. Tombol "Edit" (di dalam baris DataTable)
    $(document).on('click', '.btn-edit', function () {
        const $row = $(this).closest('tr');
        const tabId = $('.nav-pills .nav-link.active').attr('id');
        const collectionName = tabCollectionMap[tabId];
        if (!collectionName || !activeDataTables[tabId]) return;
        const rowData = activeDataTables[tabId].row($row).data();
        const config = tableConfigs[collectionName];

        if (rowData && config && config.formId && config.modalId) {
            resetModalForm(config.formId);
            $.each(rowData, function (key, value) {
                const $field = $(`${config.formId} [name="${key}"]`);
                if ($field.length > 0 && $field.attr('type') !== 'file') {
                    $field.val(value);
                }
            });
            $(`${config.formId} input[name="item_id"]`).val(rowData.id);
            $(config.modalId).modal('show');
        } else {
            console.error("Gagal mendapatkan data baris atau config modal.");
        }
    });

    // 5. Tombol "Hapus" (di dalam baris DataTable)
    $(document).on('click', '.btn-delete', function () {
        const $btn = $(this);
        const $row = $btn.closest('tr');
        const tabId = $('.nav-pills .nav-link.active').attr('id');
        const collectionName = tabCollectionMap[tabId];
        const dtInstance = activeDataTables[tabId];
        if (!collectionName || !dtInstance) return;

        const rowData = dtInstance.row($row).data();
        const itemId = rowData.id;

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
                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
                $.ajax({
                    url: deleteItemUrl,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        collection_name: collectionName,
                        item_id: itemId
                    },
                    success: function (response) {
                        if (response.success) {
                            Swal.fire('Dihapus!', 'Data Anda telah dihapus.', 'success');
                            dtInstance.ajax.reload();
                        } else {
                            Swal.fire('Gagal', response.message || 'Gagal menghapus item.', 'error');
                            $btn.prop('disabled', false).html('<i class="fas fa-trash"></i>');
                        }
                    },
                    error: function (jqXHR) {
                        const response = jqXHR.responseJSON;
                        Swal.fire('Error', response.message || 'Terjadi kesalahan.', 'error');
                        $btn.prop('disabled', false).html('<i class="fas fa-trash"></i>');
                    }
                });
            }
        });
    });

    // 6. Tombol "Reload" (dari uiButtons.js)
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

    // Panggil fungsi load saat halaman dibuka
    loadInitialData();

});