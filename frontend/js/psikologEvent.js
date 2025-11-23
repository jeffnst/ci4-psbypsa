// frontend/js/pesertaEvent.js

import 'daterangepicker/daterangepicker.css';

import $ from 'jquery';
import Swal from 'sweetalert2';
import './common/jquery-bs5-bridge.js';
import 'datatables.net-bs5';
import 'daterangepicker';

window.$ = window.jQuery = $;

// konstanta

const SITE_URL = window.App?.SITE_URL || (window.SITE_URL ?? '/');

const $psikologModal = $('#psikologEventModal');
const $psikologEventForm = $('#psikologEventForm');
const tblPsikologEvent = $('#psikologEventTable');
const btnSavePsikologEvent = $('#btnSavePsikologEvent');

const $psikologEventAssignModal = $('#psikologEventAssignmentModal');
const $psikologEventAssignForm = $('#psikologEventAssignmentForm');
const tblPsikologEventAssignment = $('#psikologEventAssignmentTable');
const btnSavePsikologEventAssignment = $('#btnSavePsikologEventAssignment');

const $interviewAtInput = $psikologEventAssignForm.find('[name="interview_at"]');


const R = {
    psList: `${SITE_URL}events/data-psikolog/list`,
    psDetail: `${SITE_URL}events/data-psikolog/detail`,

    psImport: `${SITE_URL}events/data-psikolog/import`,
    psExportExcel: `${SITE_URL}events/data-psikolog/export-excel`,
    psStore: `${SITE_URL}events/data-psikolog/store`,

    psEventOption: `${SITE_URL}events/daftar-event/event-options`,
    psGroupEventOption: `${SITE_URL}events/grup-event/group-event-options/`,
    psUsersOption: `${SITE_URL}account/user/psikolog-options`,

    psAssignList: `${SITE_URL}events/data-psikolog/assignment/list`,
    psAssignStore: `${SITE_URL}events/data-psikolog/assignment/store`,
    psAssignDelete: `${SITE_URL}events/data-psikolog/assignment/delete`,
    psAssignDetail: `${SITE_URL}events/data-psikolog/assignment/detail/`,

    psAssignImport: `${SITE_URL}events/data-psikolog/assignment/import`,
    psAssignExportExcel: `${SITE_URL}events/data-psikolog/assignment/export-excel`,
    psAssignPsikologOptions: `${SITE_URL}events/data-psikolog/assignment/psikolog-options/`, // (akan ditambahkan /event_id)

};

// fungsi
function populateSelectEvent(selectedVal = null) {
    const $select = $psikologEventForm.find('[name="data_events_id"]');
    $select.html('<option value="">Pilih...</option>');
    $.ajax({
        url: R.psEventOption,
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

function populateSelectPsikolog(selectedVal = null) {
    const $select = $psikologEventForm.find('[name="users_id"]');
    $select.html('<option value="">Pilih...</option>');
    $.ajax({
        url: R.psUsersOption,
        type: 'GET',
        dataType: 'json'
    }).done((res) => {
        if (res?.success && Array.isArray(res.data)) {
            res.data.forEach(item => {
                const option = new Option(item.fullname, item.id); // Format: (teks, nilai)
                $select.append(option);
            });
            if (selectedVal) {
                $select.val(selectedVal);
            }
        } else {
            $select.html('<option value="">Pilih...</option>');
        }
    }).fail((xhr) => {
        console.error('psikolog-option error', xhr);
        // fallback minimal
        $select.html('<option value="">Pilih...</option>');
    }).always(() => {
        $select.prop('disabled', false);
    });

}

function populateSelectPsikologEventAssign(eventID, selectedVal = null) {
    // select psikolog yang sudah di tugaskan untuk event yang sesuai dengan eventID
    const $select = $psikologEventAssignForm.find('[name="data_events_id"]');
    $select.html('<option value="">Pilih...</option>');
    $.ajax({
        url: `${R.psEventOption}/${eventID}`,
        type: 'GET',
        dataType: 'json'
    }).done((res) => {
        if (res?.success && Array.isArray(res.data)) {
            res.data.forEach(item => {
                const option = new Option(item.fullname, item.id); // Format: (teks, nilai)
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

function populateSelectPsikologForEvent(eventID, selectedVal = null) {
    const $select = $psikologEventAssignForm.find('[name="users_id"]'); // Target form assignment
    $select.html('<option value="">Pilih Psikolog...</option>').prop('disabled', true);
    $.ajax({
        url: R.psAssignPsikologOptions + eventID, // URL baru
        type: 'GET',
        dataType: 'json'
    }).done((res) => {
        if (res?.success && Array.isArray(res.data)) {
            res.data.forEach(item => {
                const option = new Option(item.fullname, item.users_id); // Format: (teks, nilai)
                $select.append(option);
            });
            if (selectedVal) {
                $select.val(selectedVal);
            }
        } else {
            $select.html('<option value="">Data Psikolog tidak ditemukan...</option>');
        }
    }).fail((xhr) => {
        console.error('psikolog-event-option error', xhr);
        $select.html('<option value="">Gagal memuat...</option>');
    }).always(() => {
        $select.prop('disabled', false);
    });
}

function populateSelectGroupEvent(selectedVal = null, eventID = 0) {
    const $select = $psikologEventForm.find('[name="data_event_groups_id"]');
    $select.html('<option value="">Pilih...</option>');
    $.ajax({
        url: `${R.psGroupEventOption}/${eventID}`,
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
    $form.find('#uuid').val('');
    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('.help-block').text('');

    $form.find('.participant-list-container').remove();
    $form.find('input[name="event_id"]').remove();
    $form.find('input[name="registration_ids"]').remove();



}

async function fillFormPsikologEvent($form, row) {
    $form.find('#id').val(row.id || '');
    $form.find('#uuid').val(row.uuid || '');
    $form.find('#data_events_id').val(row.data_events_id || '');
    $form.find('#users_id').val(row.users_id || '');
    populateSelectEvent(row.data_events_id || '');
    populateSelectPsikolog(row.users_id || '');


    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('.help-block').text('');
}

const tablePsikologEvent = tblPsikologEvent.DataTable({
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
        "targets": [0, 1, 5], // Target kolom Checkbox, No, dan Aksi
        "orderable": false,   // Membuatnya tidak bisa diurutkan
    }],
});

$('#psikologEventAssignmentTable').on('change', '#check-all', function () {
    const checked = $(this).is(':checked');
    console.log(checked);
    $('#psikologEventAssignmentTable .row-check').prop('checked', checked);
});
const tablePsikologEventAssignment = tblPsikologEventAssignment.DataTable({
    processing: true,
    serverSide: true,
    searching: true,
    //ordering: true,
    lengthChange: true,
    responsive: true,

    ajax: {
        url: R.psAssignList,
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


$(function () {

    // --- TAMBAHKAN INISIALISASI DATERANGEPICKER DI SINI ---
    $interviewAtInput.daterangepicker({
        singleDatePicker: true,     // Hanya pilih satu tanggal
        timePicker: true,           // Tampilkan pilihan jam
        timePicker24Hour: true,     // Gunakan format 24 jam
        timePickerSeconds: true,    // Kirim detik (untuk format: YYYY-MM-DD HH:mm:ss)
        autoApply: true,            // Otomatis terapkan setelah memilih
        locale: {
            format: 'YYYY-MM-DD HH:mm:ss', // Format yang akan masuk ke input
            cancelLabel: 'Batal',
            applyLabel: 'Pilih'
        }
    });

    // Kosongkan nilainya saat pertama kali dimuat (agar placeholder terlihat)
    $interviewAtInput.val('');

    // === bagian data psikolog ================
    $psikologEventForm.on('change', '#event_id', function () {
        let eventID = $(this).val();
        console.log('eventID:' + eventID);
        populateSelectGroupEvent(null, eventID);
    })

    // button import excel psikolog
    $(document).on('ui:importExcel:PsikologEvent', (_e, ctx) => {
        //console.log('importExcel', ctx);

        populateSelectEvent();
        $psikologModal.bsModal('show');

    });

    $(document).on('ui:add:PsikologEvent', (_e, ctx) => {
        console.log('ui:add:PsikologEvent', ctx);
        btnSavePsikologEvent.prop('disabled', false);
        resetForm($psikologEventForm);
        populateSelectEvent();
        populateSelectPsikolog();
        $psikologModal.bsModal('show');
    });

    $(document).on('ui:delete:PsikologEvent', (_e, ctx) => {
        console.log('ui:delete:PsikologEvent', ctx);
        tablePsikologEvent.ajax.reload(null, false);
        // window.location.href = `${siteUrl()}events/daftar-event/delete/${ctx.id}`;
    });
    $(document).on('ui:bulkdelete:PsikologEvent', (_e, ctx) => {
        console.log('ui:bulkdelete:PsikologEvent', ctx);
        tablePsikologEvent.ajax.reload(null, false);
        // window.location.href = `${siteUrl()}events/daftar-event/delete/${ctx.id}`;
    });

    $(document).on('ui:reload:PsikologEvent', (_e, ctx) => {
        console.log('ui:reload:PsikologEvent', ctx);
        tablePsikologEvent.ajax.reload(null, false);
    });

    $(document).on('ui:exportExcel', (_e, ctx) => {
        console.log('ui:exportExcel', ctx);
        window.location.href = psExportExcel;
    });

    // ========== Save (Create/Update) ==========
    $('#btnSavePsikologEvent').on('click', function () {
        const $btn = $(this);
        const $form = $psikologEventForm;
        const $modal = $psikologModal;



        // bersihkan error sebelumnya
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.help-block').text('');

        const fd = new FormData($form[0]); // CSRF meta/hook global akan ikut saat POST

        $btn.prop('disabled', true).data('old', $btn.html()).html('Menyimpan...');

        $.ajax({
            url: R.psStore,
            type: 'POST',
            data: fd,
            dataType: 'json',
            processData: false,
            contentType: false
        })
            .done((res, _text, xhr) => {
                // sukses standar (201 create / 200 update)
                if (res?.status === 'ok' || res?.success) {
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message || 'Data tersimpan.' });
                    $modal.bsModal('hide');
                    $form[0].reset();
                    tablePsikologEvent.ajax.reload(null, false);
                } else if (res?.errors) {
                    // mapping error
                    Object.entries(res.errors).forEach(([field, msg]) => {
                        const $group = $form.find(`.${field}`).first();
                        const $input = $form.find(`[name="${field}"]`);
                        if ($input.length) $input.addClass('is-invalid');
                        if ($group.length) $group.find('.help-block').text(msg);
                    });
                    Swal.fire({ icon: 'warning', title: 'Validasi gagal', text: res.message || 'Periksa isian.' });
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: res?.message || 'Terjadi kesalahan.' });
                }
            })
            .fail((xhr) => {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    const errs = xhr.responseJSON.errors;
                    Object.entries(errs).forEach(([field, msg]) => {
                        const $group = $form.find(`.${field}`).first();
                        const $input = $form.find(`[name="${field}"]`);
                        if ($input.length) $input.addClass('is-invalid');
                        if ($group.length) $group.find('.help-block').text(msg);
                    });
                    Swal.fire({ icon: 'warning', title: 'Validasi gagal', text: xhr.responseJSON?.message || 'Periksa isian.' });
                } else {
                    Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: xhr.statusText || 'Request gagal.' });
                }
            })
            .always(() => {
                const old = $btn.data('old');
                $btn.prop('disabled', false).html(old || 'Simpan');
            });
    });

    // Edit
    tblPsikologEvent.on('click', '.act-edit', function () {
        btnSavePsikologEvent.prop('disabled', false);
        const id = $(this).data('id');
        $.ajax({
            url: R.psDetail + '/' + id,
            type: 'GET',
            dataType: 'json'
        }).done((res) => {
            if (res?.success && res?.data) {
                fillFormPsikologEvent($psikologEventForm, res.data);
                $psikologModal.bsModal('show');
                //reload table
                tablePsikologEvent.ajax.reload(null, false);
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: res?.message || 'Gagal mengambil data.' });
            }
        }).fail((xhr) => {
            Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: xhr.statusText });
        });
    });


    // ===== bagian penugasan psikolog =========

    // button import excel psikolog
    $(document).on('ui:importExcel:psikologEventAssignment', (_e, ctx) => {
        //console.log('importExcel', ctx);

        populateSelectEvent();
        $psikologEventAssignModal.bsModal('show');

    });

    $(document).on('ui:add:psikologEventAssignment', (_e, ctx) => {
        console.log('ui:add:psikologEventAssignment', ctx);

        // 1. Dapatkan semua baris yang diceklis
        const $checkedRows = tblPsikologEventAssignment.find('.row-check:checked');

        if ($checkedRows.length === 0) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih minimal satu peserta dari tabel.' });
            return;
        }

        // 2. Kumpulkan data dari atribut data-
        let registrationIds = [];
        let eventIds = new Set();
        let participantNames = [];

        $checkedRows.each(function () {
            const $row = $(this);
            registrationIds.push($row.data('event-registration-id'));
            eventIds.add($row.data('event-id'));
            participantNames.push($row.data('name'));
        });

        // 3. Validasi (Sesuai permintaan): Cek apakah semua dari event yang sama
        if (eventIds.size > 1) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Semua peserta yang dipilih harus berasal dari event yang sama.'
            });
            return;
        }

        // --- Jika Lolos Validasi ---

        // 4. Dapatkan event_id
        const eventID = eventIds.values().next().value;

        // 5. Reset form
        resetForm($psikologEventAssignForm);

        // 6. Buat daftar nama peserta dalam HTML
        let participantHtml = '<div class="participant-list-container mb-3">' +
            '<label class="form-label">Peserta interview terpilih:</label>' +
            '<ul class="list-group">';
        participantNames.forEach(name => {
            participantHtml += `<li class="list-group-item py-1">${name}</li>`;
        });
        participantHtml += '</ul></div>';

        // 7. Sisipkan daftar nama & input hidden ke dalam form
        $psikologEventAssignForm.append(participantHtml);
        $psikologEventAssignForm.find('input[name="uuid"]').after(`<input type="hidden" name="event_id" value="${eventID}">`);
        $psikologEventAssignForm.find('input[name="uuid"]').after(`<input type="hidden" name="registration_ids" value="${registrationIds.join(',')}">`);

        // 8. Panggil fungsi untuk mengisi dropdown psikolog berdasarkan eventID
        populateSelectPsikologForEvent(eventID);

        // 9. Tampilkan modal
        $psikologEventAssignModal.bsModal('show');
    });

    $(document).on('ui:delete:psikologEventAssignment', (_e, ctx) => {
        console.log('ui:delete:psikologEventAssignment', ctx);
        tablePsikologEvent.ajax.reload(null, false);
        // window.location.href = `${siteUrl()}events/daftar-event/delete/${ctx.id}`;
    });
    $(document).on('ui:bulkdelete:psikologEventAssignment', (_e, ctx) => {
        console.log('ui:bulkdelete:psikologEventAssignment', ctx);
        tablePsikologEvent.ajax.reload(null, false);
        // window.location.href = `${siteUrl()}events/daftar-event/delete/${ctx.id}`;
    });

    $(document).on('ui:reload:psikologEventAssignment', (_e, ctx) => {
        console.log('ui:reload:psikologEventAssignment', ctx);
        tablePsikologEvent.ajax.reload(null, false);
    });

    $(document).on('ui:exportExcel:psikologEventAssignment', (_e, ctx) => {
        console.log('ui:exportExcel', ctx);
        window.location.href = psExportExcel;
    });

    btnSavePsikologEventAssignment.on('click', function () {
        const $btn = $(this);
        const $form = $psikologEventAssignForm;
        const $modal = $psikologEventAssignModal;
        console.log('btnSavePsikologEventAssignment');
        // bersihkan error sebelumnya
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.help-block').text('');

        const fd = new FormData($form[0]);

        // ---- Konversi 'registration_ids' (string) ke array 'registration_ids[]' ----
        const regIds = $form.find('[name="registration_ids"]').val().split(',');
        fd.delete('registration_ids'); // hapus versi string
        regIds.forEach(id => {
            fd.append('registration_ids[]', id); // tambahkan sebagai array
        });
        // -------------------------------------------------------------------------

        $btn.prop('disabled', true).data('old', $btn.html()).html('Menyimpan...');

        $.ajax({
            url: R.psAssignStore, // Target ke 'assignmentStore'
            type: 'POST',
            data: fd,
            dataType: 'json',
            processData: false,
            contentType: false
        })
            .done((res, _text, xhr) => {
                if (res?.success) {
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message || 'Data tersimpan.' });
                    $modal.bsModal('hide');
                    resetForm($form); // resetForm yang sudah dimodifikasi
                    tablePsikologEventAssignment.ajax.reload(null, false); // Reload tabel assignment
                    tblPsikologEventAssignment.find('#check-all').prop('checked', false); // Uncheck 'check-all'
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: res?.message || 'Terjadi kesalahan.' });
                }
            })
            .fail((xhr) => {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    // ... (logic mapping error jika ada) ...
                    Swal.fire({ icon: 'warning', title: 'Validasi gagal', text: xhr.responseJSON?.message || 'Periksa isian.' });
                } else if (xhr.status === 422) {
                    Swal.fire({ icon: 'warning', title: 'Validasi Gagal', text: xhr.responseJSON?.message || 'Periksa isian.' });
                } else {
                    Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: xhr.statusText || 'Request gagal.' });
                }
            })
            .always(() => {
                const old = $btn.data('old');
                $btn.prop('disabled', false).html(old || 'Simpan');
            });
    });

    tablePsikologEventAssignment.on('click', '.act-edit', function () {

        console.log('act-edit clicked');
        const $btn = $(this);
        const id = $btn.data('id');

        // 1. Validasi
        if (!id) {
            Swal.fire({
                icon: 'warning',
                title: 'Tidak Bisa Edit',
                text: 'Data ini belum memiliki penugasan. Silakan pilih checkbox dan klik "Tambah Data" untuk menugaskan.'
            });
            return;
        }

        // 2. Reset form
        resetForm($psikologEventAssignForm);

        // 3. Ambil data via AJAX
        $.ajax({
            url: R.psAssignDetail + id,
            type: 'GET',
            dataType: 'json'
        }).done((res) => {
            if (res?.success && res?.data) {
                const data = res.data;

                // 4. Isi Form

                // Isi hidden fields
                $psikologEventAssignForm.find('[name="id"]').val(data.id);
                $psikologEventAssignForm.find('input[name="uuid"]').after(`<input type="hidden" name="event_id" value="${data.event_id}">`);
                $psikologEventAssignForm.find('input[name="uuid"]').after(`<input type="hidden" name="registration_ids" value="${data.event_registration_id}">`);

                // Tampilkan nama peserta (mode edit)
                let participantHtml = '<div class="participant-list-container mb-3">' +
                    '<label class="form-label">Edit Penugasan untuk:</label>' +
                    '<ul class="list-group">' +
                    `<li class="list-group-item py-1">${data.member_name}</li>` +
                    '</ul></div>';
                $psikologEventAssignForm.prepend(participantHtml);

                // Isi form yang terlihat
                $interviewAtInput.val(data.interview_at);

                // 5. Panggil populate select dengan pre-select value
                populateSelectPsikologForEvent(data.event_id, data.psikolog_user_id);

                // 6. Tampilkan modal
                $psikologEventAssignModal.bsModal('show');

            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: res?.message || 'Gagal mengambil data.' });
            }
        }).fail((xhr) => {
            Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: xhr.statusText });
        });
    })



});


