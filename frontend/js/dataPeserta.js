// frontend/js/pesertaEvent.js
import $ from 'jquery';
import Swal from 'sweetalert2';
import './common/jquery-bs5-bridge.js';
import 'datatables.net-bs5';

window.$ = window.jQuery = $;

// konstanta

const SITE_URL = window.App?.SITE_URL || (window.SITE_URL ?? '/');

const $modal = $('#importKandidatModal');
const kandidatModal = $('#kandidatModal');
const $formKandidat = $('#kandidatForm');
const $formImportKandidat = $('#importKandidatForm');
const tblKandidat = $('#kandidatEventTable');
const tblDataPesertaEvent = $('#pesertaEventTable');

const R = {
    psList: `${SITE_URL}events/data-peserta/list`,
    psDetail: `${SITE_URL}events/data-peserta/detail`,

    kdStore: `${SITE_URL}events/data-peserta/kandidat/store`,
    kdDetail: `${SITE_URL}events/data-peserta/kandidat/detail`,

    kdTemplate: `${SITE_URL}events/data-peserta/kandidat/template`,
    kdImport: `${SITE_URL}events/data-peserta/kandidat/import`,
    kdEventOption: `${SITE_URL}events/data-peserta/kandidat/event-option`,
    kdGroupEventOption: `${SITE_URL}events/data-peserta/kandidat/group-event-options/`,
    kdList: `${SITE_URL}events/data-peserta/kandidat/list`,
};

// fungsi
function populateSelectEvent(selectedVal = null, form = null) {
    const $select = (form ?? $formImportKandidat).find('[name="event_id"]');
    $select.html('<option value="">Pilih...</option>');
    $.ajax({
        url: R.kdEventOption,
        type: 'GET',
        dataType: 'json'
    }).done((res) => {
        if (res?.success && Array.isArray(res.data)) {
            res.data.forEach(item => {
                const option = new Option(item.kode_event, item.id); // Format: (teks, nilai)
                $select.append(option);
            });
            if (selectedVal) {
                $select.val(selectedVal);
            }
        } else {
            $select.html('<option value="">Pilih...</option>');
        }
    }).fail((xhr) => {
        console.error('event-option error', xhr);
        // fallback minimal
        $select.html('<option value="">Pilih...</option>');
    }).always(() => {
        $select.prop('disabled', false);
    });

}

function populateSelectGroupEvent(selectedVal = null, eventID = 0, form = null) {
    const $select = (form ?? $formImportKandidat).find('[name="data_event_groups_id"]');
    $select.html('<option value="">Pilih...</option>');
    $.ajax({
        url: `${R.kdGroupEventOption}/${eventID}`,
        type: 'GET',
        dataType: 'json'
    }).done((res) => {
        if (res?.success && Array.isArray(res.data)) {
            res.data.forEach(item => {
                const option = new Option(item.kode_group, item.id); // Format: (teks, nilai)
                $select.append(option);
            });
            if (selectedVal) {
                $select.val(selectedVal);
            }
        } else {
            $select.html('<option value="">Pilih...</option>');
        }
    }).fail((xhr) => {
        console.error('event-option error', xhr);
        // fallback minimal
        $select.html('<option value="">Pilih...</option>');
    }).always(() => {
        $select.prop('disabled', false);
    });

}

function resetForm($form) {
    $form[0].reset();
    $form.find('#id').val('');
    $form.find('input[type="hidden"]').val('');
    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('.help-block').text('');
}

// === bagian data peserta ================

const tablePesertaEvent = tblDataPesertaEvent.DataTable({
    processing: true,
    serverSide: true,
    searching: true,
    //ordering: true,
    lengthChange: true,
    responsive: true,

    ajax: {
        url: R.psList,
        type: 'POST',
        dataSrc: (json) => {

            return json.data;
        }
    },
    "order": [],
    "columnDefs": [{
        "targets": [0, 1], // Target kolom Checkbox, No, dan Aksi
        "orderable": false,   // Membuatnya tidak bisa diurutkan
    }],
});

tblDataPesertaEvent.on('click', '.act-view', function () {
    const id = $(this).data('id');
    window.location.href = R.psDetail + `/${id}`;
});


// ===== bagian Tab Kandidat ==================

$(function () {
    $formImportKandidat.on('change', '#event_id', function () {
        let eventID = $(this).val();
        populateSelectGroupEvent(null, eventID, $formImportKandidat);
    })
    $formKandidat.on('change', '#event_id', function () {
        let eventID = $(this).val();
        populateSelectGroupEvent(null, eventID, $formKandidat);
    })

    // button import excel kandidat
    $(document).on('ui:importExcel:KandidatEvent', (_e, ctx) => {
        //console.log('importExcel', ctx);
        $formImportKandidat[0].reset();
        $formImportKandidat.find('.is-invalid').removeClass('is-invalid');
        $formImportKandidat.find('.help-block').text('');
        populateSelectEvent();
        $modal.bsModal('show');

    });

    // button Add kandidat
    $(document).on('ui:add:KandidatEvent', (_e, ctx) => {
        console.log('ui:add:KandidatEvent', ctx);
        resetForm($formKandidat);
        populateSelectEvent(null, $formKandidat);
        kandidatModal.bsModal('show');
    });

});

// ** BARU: Event handler untuk SIMPAN (Create / Update) **
$(document).on('click', '#btnSaveKandidat', function () {
    const $btn = $(this);
    // ** URL SELALU SAMA: kdStore **
    let url = R.kdStore;
    let method = 'POST';

    $btn.prop('disabled', true).html('Menyimpan...');
    $formKandidat.find('.is-invalid').removeClass('is-invalid');
    $formKandidat.find('.help-block').text('');

    $.ajax({
        url: url,
        method: method,
        data: $formKandidat.serialize(), // Kirim data form (termasuk ID jika update)
        dataType: 'json'
    }).done(res => {
        if (res?.success) {
            Swal.fire({
                icon: 'success',
                title: 'Sukses',
                text: res.message || 'Data berhasil disimpan.',
                timer: 1500,
                showConfirmButton: false
            });
            kandidatModal.bsModal('hide');
            tableKandidat.ajax.reload(null, false); // Reload table
        } else {
            Swal.fire({ icon: 'error', title: 'Gagal', text: res.message || 'Terjadi kesalahan.' });
        }
    }).fail(xhr => {
        if (xhr.status === 422 && xhr.responseJSON?.errors) {
            // Handle validation errors
            const errors = xhr.responseJSON.errors;
            Object.entries(errors).forEach(([field, msg]) => {
                // Cari field group berdasarkan class (e.g., .mb-3.email)
                const $fieldGroup = $formKandidat.find(`.mb-3.${field}`);
                if ($fieldGroup.length) {
                    $fieldGroup.find('.help-block').text(msg);
                    $fieldGroup.find('.form-control, .form-select').addClass('is-invalid');
                } else {
                    // Fallback jika nama field tidak cocok
                    const $input = $formKandidat.find(`[name="${field}"]`);
                    $input.addClass('is-invalid');
                    $input.closest('.mb-3').find('.help-block').text(msg);
                }
            });
            Swal.fire({ icon: 'warning', title: 'Validasi Gagal', text: xhr.responseJSON.message || 'Periksa kembali isian Anda.' });
        } else {
            Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: xhr.statusText || 'Request gagal.' });
        }
    }).always(() => {
        $btn.prop('disabled', false).html('Simpan');
    });
});

// ** BARU: Event handler untuk EDIT **
tblKandidat.on('click', '.act-edit', function () {
    const id = $(this).data('id');
    if (!id) return;

    resetForm($formKandidat);
    kandidatModal.find('.modal-title').text('Edit Kandidat Peserta');

    // Tampilkan loading
    kandidatModal.find('.modal-body').LoadingOverlay('show');

    $.ajax({
        url: `${R.kdDetail}/${id}`,
        method: 'GET',
        dataType: 'json'
    }).done(res => {
        if (res?.success && res.data) {
            const data = res.data;
            // Populate form
            $formKandidat.find('#kandidat_id').val(data.id);
            $formKandidat.find('[name="nama"]').val(data.nama);
            $formKandidat.find('[name="email"]').val(data.email);

            // Handle dependent selects
            // 1. Populate dan set Event
            populateSelectEvent(data.event_id, $formKandidat);
            // 2. Populate dan set Group Event
            // Kita perlu memastikan populateSelectGroupEvent dipanggil SETELAH populateSelectEvent selesai
            // Untuk simple-nya, kita panggil langsung di sini
            populateSelectGroupEvent(data.data_event_groups_id, data.event_id, $formKandidat);

            kandidatModal.bsModal('show');
        } else {
            Swal.fire({ icon: 'error', title: 'Gagal', text: res.message || 'Data tidak ditemukan.' });
        }
    }).fail(xhr => {
        Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: 'Gagal memuat data.' });
    }).always(() => {
        kandidatModal.find('.modal-body').LoadingOverlay('hide');
    });
});

// ** BARU: Event handler untuk DELETE **
tblKandidat.on('click', '.act-delete', function () {
    const id = $(this).data('id');
    if (!id) return;

    Swal.fire({
        title: 'Anda Yakin?',
        text: "Data kandidat ini akan dihapus.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            
            // Siapkan data untuk dikirim
            const postData = {
                id: id,
                // (Hapus penambahan CSRF)
            };

            $.ajax({
                url: R.kdDelete, // Menggunakan URL dari R object
                method: 'POST',
                data: postData, // Kirim ID
                dataType: 'json'
            }).done(res => {
                // (Hapus update CSRF)
                if (res?.success) {
                    Swal.fire({ 
                        icon: 'success', 
                        title: 'Dihapus!', 
                        text: res.message || 'Data berhasil dihapus.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    tableKandidat.ajax.reload(null, false);
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: res.message || 'Gagal menghapus data.' });
                }
            }).fail(xhr => {
                 // (Hapus update CSRF)
                 const msg = xhr.responseJSON?.message || 'Terjadi kesalahan server.';
                 Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: msg });
            });
        }
    });
});

$('#btnOpenImportKandidat').on('click', () => {
    // reset minimal
    $formImportKandidat[0].reset();
    $formImportKandidat.find('.is-invalid').removeClass('is-invalid');
    $formImportKandidat.find('.help-block').text('');
    $modal.modal('show');
});

$('#btnImportKandidat').on('click', function () {
    const $btn = $(this);
    $btn.prop('disabled', true).data('old', $btn.html()).html('Mengimpor...');

    // bersihkan error
    $formImportKandidat.find('.is-invalid').removeClass('is-invalid');
    $formImportKandidat.find('.help-block').text('');

    const fd = new FormData($formImportKandidat[0]);

    $.ajax({
        url: R.kdImport,
        type: 'POST',
        data: fd,
        dataType: 'json',
        processData: false,
        contentType: false
    })
        .done((res, _t, xhr) => {


            if (res?.success) {
                const ins = res?.data?.inserted ?? 0;
                const skp = res?.data?.skipped ?? 0;
                let msg = `Berhasil import ${ins} baris.`;
                if (skp > 0) msg += ` Dilewati ${skp} baris.`;

                // Rinci error jika ada
                if (Array.isArray(res?.data?.errors) && res.data.errors.length) {
                    msg += '\n\nDetail skip:\n' + res.data.errors.slice(0, 10).map(e => `Row ${e.row}: ${e.reason}`).join('\n');
                    if (res.data.errors.length > 10) msg += `\n(+${res.data.errors.length - 10} lainnya)`;
                }

                Swal.fire({ icon: ins ? 'success' : 'info', title: 'Import Selesai', text: msg });
                $modal.modal('hide');

                // TODO: reload table kandidat/peserta jika Anda menampilkannya di halaman ini
                // contoh: $('#kandidatTable').DataTable().ajax.reload(null, false);

            } else if (res?.errors) {
                // mapping error form
                Object.entries(res.errors).forEach(([field, msg]) => {
                    const $group = $formImportKandidat.find(`.${field}`).first();
                    const $input = $formImportKandidat.find(`[name="${field}"]`);
                    if ($input.length) $input.addClass('is-invalid');
                    if ($group.length) $group.find('.help-block').text(msg);
                });
                Swal.fire({ icon: 'warning', title: 'Validasi', text: res?.message || 'Periksa isian.' });
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: res?.message || 'Terjadi kesalahan.' });
            }
        })
        .fail((xhr) => {
            if (xhr.status === 422 && xhr.responseJSON?.errors) {
                const errs = xhr.responseJSON.errors;
                Object.entries(errs).forEach(([field, msg]) => {
                    const $group = $formImportKandidat.find(`.${field}`).first();
                    const $input = $formImportKandidat.find(`[name="${field}"]`);
                    if ($input.length) $input.addClass('is-invalid');
                    if ($group.length) $group.find('.help-block').text(msg);
                });
                Swal.fire({ icon: 'warning', title: 'Validasi', text: xhr.responseJSON?.message || 'Periksa isian.' });
            } else {
                Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: xhr.statusText || 'Request gagal.' });
            }
        })
        .always(() => {
            const old = $btn.data('old');
            $btn.prop('disabled', false).html(old || 'Import');
        });
});


const tableKandidat = tblKandidat.DataTable({
    processing: true,
    serverSide: true,
    searching: true,
    //ordering: true,
    lengthChange: true,
    responsive: true,

    ajax: {
        url: R.kdList,
        type: 'POST',
        dataSrc: (json) => {

            return json.data;
        }
    },
    "order": [],
    "columnDefs": [{
        "targets": [0, 1, 5], // Target kolom Checkbox, No, dan Aksi
        "orderable": false,   // Membuatnya tidak bisa diurutkan
    }],
});