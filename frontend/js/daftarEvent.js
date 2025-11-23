import 'summernote/dist/summernote-bs5.css';
import 'daterangepicker/daterangepicker.css';
import '../css/summernote-font.css';
import $ from 'jquery';
import Swal from 'sweetalert2';

import './common/jquery-bs5-bridge.js';
import 'datatables.net-bs5';


// 3) Baru import plugin & CSS-nya
import 'daterangepicker';
import 'summernote/dist/summernote-bs5';

const dataEventForm = $('#dataEventForm');
const dataEventModal = $('#dataEventModal');
const dataEventTable = $('#daftarEventTable');

const grupEventForm = $('#grupEventForm');
const grupEventModal = $('#grupEventModal');
const grupEventTable = $('#grupEventTable');

function siteUrl() {
    return window.SITE_URL || '/';
}

// util: format "YYYY-MM-DD HH:mm:ss" → "DD/MM/YYYY HH:mm"
function fmtDate(s) {
    if (!s) return '';
    const m = moment(s, ['YYYY-MM-DD HH:mm', moment.ISO_8601], true);
    if (!m.isValid()) return s;
    return m.format('DD/MM/YYYY HH:mm');
}

// --- Helper isi select client ---
function populateClientSelect(selectedId = 0, keyword = '') {
    const $sel = $('#client_id');
    const url = `${siteUrl()}events/daftar-event/client-options`;

    return $.getJSON(url, { q: keyword, limit: 50 })
        .done((res) => {
            const items = res?.data || [];
            // reset option
            $sel.empty();
            $sel.append(`<option value="0">--Pilih--</option>`);
            items.forEach(it => {
                const opt = new Option(it.text, it.id, false, false);
                $sel.append(opt);
            });
            if (selectedId && selectedId !== 0) {
                $sel.val(String(selectedId));
            } else {
                $sel.val('0');
            }
        })
        .fail((xhr) => {
            console.error('client-options error', xhr);
            // fallback minimal
            $('#client_id').html(`<option value="0">--Pilih--</option>`);
        });
}

function populateFormPackageSelect(selectedId = 0, keyword = '') {
    const $sel = $('#form_package_id');
    const url = `${siteUrl()}events/daftar-event/form-packages-options`;

    return $.getJSON(url, { q: keyword, limit: 50 })
        .done((res) => {
            const items = res?.data || [];
            // reset option
            $sel.empty();
            $sel.append(`<option value="0">--Pilih--</option>`);
            items.forEach(it => {
                const opt = new Option(it.text, it.id, false, false);
                $sel.append(opt);
            });
            if (selectedId && selectedId !== 0) {
                $sel.val(String(selectedId));
            } else {
                $sel.val('0');
            }
        })
        .fail((xhr) => {
            console.error('form-package-options error', xhr);
            // fallback minimal
            $('#form_package_id').html(`<option value="0">--Pilih--</option>`);
        });
}
function populateEventSelect(selectedId = 0, keyword = '') {
    const $sel = $('#event_id');
    const url = `${siteUrl()}events/grup-event/event-options`;

    return $.getJSON(url, { q: keyword, limit: 50 })
        .done((res) => {
            const items = res?.data || [];
            // reset option
            $sel.empty();
            $sel.append(`<option value="0">--Pilih--</option>`);
            items.forEach(it => {
                const opt = new Option(it.text, it.id, false, false);
                $sel.append(opt);
            });
            if (selectedId && selectedId !== 0) {
                $sel.val(String(selectedId));
                console.log('set selected event')
            } else {
                $sel.val('0');
            }
        })
        .fail((xhr) => {
            console.error('event-options error', xhr);
            // fallback minimal
            $('#event_id').html(`<option value="0">--Pilih--</option>`);
        });
}

function populateGroupEventSelect(selectedId = 0, eventID = 0, keyword = '') {
    const $sel = $('#data_event_groups_id');
    const url = `${siteUrl()}events/grup-event/grup-event-options/${eventID}`;

    return $.getJSON(url, { q: keyword, limit: 50 })
        .done((res) => {
            const items = res?.data || [];
            // reset option
            $sel.empty();
            $sel.append(`<option value="0">--Pilih--</option>`);
            items.forEach(it => {
                const opt = new Option(it.text, it.id, false, false);
                $sel.append(opt);
            });
            if (selectedId && selectedId !== 0) {
                $sel.val(String(selectedId));
                console.log('set selected event')
            } else {
                $sel.val('0');
            }
        })
        .fail((xhr) => {
            console.error('event-options error', xhr);
            // fallback minimal
            $('#event_id').html(`<option value="0">--Pilih--</option>`);
        });
}

// NEW: set range picker (default now–now+2h, bisa kamu ubah)
function initDateRange(startVal = null, endVal = null) {
    const $range = $('#date_range');
    const fmt = 'YYYY-MM-DD HH:mm';

    const start = startVal ? moment(startVal, fmt) : moment();
    const end = endVal ? moment(endVal, fmt) : moment().add(1, 'days');

    $range.daterangepicker({
        startDate: start,
        endDate: end,
        timePicker: true,
        timePicker24Hour: true,
        timePickerSeconds: false,
        autoUpdateInput: true,
        locale: {
            format: fmt,
            applyLabel: 'Pilih',
            cancelLabel: 'Batal',
            fromLabel: 'Mulai',
            toLabel: 'Selesai',
            customRangeLabel: 'Custom',
            weekLabel: 'W',
            daysOfWeek: moment.weekdaysMin(),
            monthNames: moment.monthsShort(),
            firstDay: 1
        }
    }, function (startSel, endSel) {
        // sinkronkan ke hidden
        $('#start_event').val(startSel.format(fmt));
        $('#stop_event').val(endSel.format(fmt));
    });

    // set awal ke hidden
    $('#start_event').val(start.format(fmt));
    $('#stop_event').val(end.format(fmt));
}

function initFormRange(startVal = null, endVal = null) {
    const $formRange = $('#form_range');
    const fmt = 'YYYY-MM-DD HH:mm';

    const start = startVal ? moment(startVal, fmt) : moment();
    const end = endVal ? moment(endVal, fmt) : moment().add(1, 'days');

    $formRange.daterangepicker({
        startDate: start,
        endDate: end,
        timePicker: true,
        timePicker24Hour: true,
        timePickerSeconds: false,
        autoUpdateInput: true,
        locale: {
            format: fmt,
            applyLabel: 'Pilih',
            cancelLabel: 'Batal',
            fromLabel: 'Mulai',
            toLabel: 'Selesai',
            customRangeLabel: 'Custom',
            weekLabel: 'W',
            daysOfWeek: moment.weekdaysMin(),
            monthNames: moment.monthsShort(),
            firstDay: 1
        }
    }, function (startSel, endSel) {
        // sinkronkan ke hidden
        $('#start_form').val(startSel.format(fmt));
        $('#stop_form').val(endSel.format(fmt));
    });

    // set awal ke hidden
    $('#start_form').val(start.format(fmt));
    $('#stop_form').val(end.format(fmt));
}

function initSummernote() {
    const $el = $('#deskripsi_event');

    // kalau sudah di-init, skip
    if ($el.next('.note-editor').length) return;

    $el.summernote({
        placeholder: 'Tulis deskripsi event (boleh pakai format, tautan, dsb.)',
        //tooltip: false,
        height: 220,
        minHeight: 160,
        maxHeight: 480,
        dialogsInBody: true,          // biar dialog di body (stabil di modal)
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link']],
            ['view', ['undo', 'redo', 'fullscreen', 'codeview']]
        ],
        callbacks: {
            // opsional: strip script tag untuk amankan di sisi klien (server tetap wajib sanitize)
            onBlur: function () {
                // contoh simple clean (opsional)
                const html = $el.summernote('code')
                    .replace(/<script[\s\S]*?>[\s\S]*?<\/script>/gi, '');
                $el.summernote('code', html);
            }
        }
    });
}
function destroySummernote() {
    const $el = $('#deskripsi_event');
    if ($el.next('.note-editor').length) {
        $el.summernote('destroy');
    }
}

function resetForm($form) {
    $form[0].reset();
    $form.find('#id').val('');
    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('.help-block').text('');

    // kosongkan summernote kalau sudah ter-init
    const $desc = $('#deskripsi_event');
    if ($desc.next('.note-editor').length) {
        $desc.summernote('code', '');
    }
    // reset daterange ke default
    initDateRange(null, null);
    initFormRange(null, null);
}


async function fillForm($form, row) {
    $form.find('#id').val(row.id || '');
    $form.find('#kode_event').val(row.kode_event || '');
    $form.find('#nama_event').val(row.nama_event || '');
    $form.find('#jenis_event').val(row.jenis_event || '');
    $form.find('#jenis_pendaftaran_event').val(row.jenis_pendaftaran_event || '');
    $form.find('#status_event').val(row.status_event || '');
    $form.find('#maksimal_member').val(row.maksimal_member || '');
    // set summernote (jika sudah init)—kalau modal belum dibuka, init terjadi saat shown.bs.modal
    const $desc = $('#deskripsi_event');
    const html = row.deskripsi_event || '';
    if ($desc.next('.note-editor').length) {
        $desc.summernote('code', html);
    } else {
        // fallback, isi textarea dulu; nanti saat init summernote (shown) kontennya ikut
        $desc.val(html);
    }


    // sinkronkan date range
    const fmt = 'YYYY-MM-DD HH:mm';
    const s = row.start_event || moment().format(fmt);
    const e = row.stop_event || moment().add(6, 'months').format(fmt);
    initDateRange(s, e);

    const fs = row.start_form || moment().format(fmt);
    const fe = row.stop_form || moment().add(6, 'months').format(fmt);
    initFormRange(fs, fe);

    const selectedClientId = row.client_id ? Number(row.client_id) : 0;
    const selectedFormPackageId = row.form_packages_id ? Number(row.form_packages_id) : 0;
    $('#client_id').data('selected', selectedClientId);
    await populateClientSelect(selectedClientId);
    await populateFormPackageSelect(selectedFormPackageId);

    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('.help-block').text('');
}

// Saat modal dibuka → init editor
dataEventModal.on('shown.bs.modal', () => {
    initSummernote();
    const cid = $('#id').val() ? Number($('#client_id').data('selected') || 0) : 0;
    const fid = $('#id').val() ? Number($('#form_packages_id').data('selected') || 0) : 0;
    //populateClientSelect(cid);

    //populateFormPackageSelect(fid);
});

// Opsional: saat modal ditutup → destroy (biar ringan)
dataEventModal.on('hidden.bs.modal', () => {
    destroySummernote();
});

$(function () {
    console.log('dataEvent.js loaded!');
    // ===== Inisialisasi awal date range pada saat halaman siap =====
    initDateRange();
    initFormRange();
    populateClientSelect();
    populateFormPackageSelect();
    populateEventSelect();



    // ========== UI toolbar events dari ui_table_head_btns ==========
    $(document).on('ui:add:DataEvent', (_e, ctx) => {
        console.log('ui:add:DataEvent', ctx);
        resetForm(dataEventForm);
        dataEventModal.bsModal('show');
    });

    $(document).on('ui:bulkDelete:DataEvent', (_e, ctx) => {
        console.log('ui:bulkDelete:DataEvent', ctx);
        const ids = [];
        /*  $('#daftarEventTable tbody .row-check:checked').each(function () {
             ids.push($(this).data('id'));
         });
         if (!ids.length) {
             return Swal.fire({ icon: 'info', title: 'Info', text: 'Tidak ada baris yang dipilih.' });
         }
         Swal.fire({
             title: `Hapus ${ids.length} item?`,
             text: 'Data akan dihapus (soft delete).',
             icon: 'warning',
             showCancelButton: true,
             confirmButtonText: 'Ya, hapus'
         }).then((r) => {
             if (!r.isConfirmed) return;
             $.ajax({
                 url: `${siteUrl()}events/daftar-event/bulk-delete`,
                 type: 'POST',
                 dataType: 'json',
                 data: { id: ids }
             })
                 .done((res) => {
                     if (res?.status === 'ok' || res?.success) {
                         Swal.fire({ icon: 'success', title: 'Sukses', text: res.message || 'Bulk delete berhasil.' });
                         table.ajax.reload(null, false);
                     } else {
                         Swal.fire({ icon: 'error', title: 'Gagal', text: res?.message || 'Bulk delete gagal.' });
                     }
                 })
                 .fail((xhr) => {
                     Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: xhr.statusText || 'Request gagal.' });
                 });
         }); */
    });

    $(document).on('ui:delete:DataEvent', (_e, ctx) => {
        console.log('ui:delete:DataEvent', ctx);
        table.ajax.reload(null, false);
        // window.location.href = `${siteUrl()}events/daftar-event/delete/${ctx.id}`;
    });
    $(document).on('ui:bulkdelete:DataEvent', (_e, ctx) => {
        console.log('ui:bulkdelete:DataEvent', ctx);
        table.ajax.reload(null, false);
        // window.location.href = `${siteUrl()}events/daftar-event/delete/${ctx.id}`;
    });

    $(document).on('ui:reload:DataEvent', (_e, ctx) => {
        console.log('ui:reload:DataEvent', ctx);
        table.ajax.reload(null, false);
    });

    $(document).on('ui:exportExcel', (_e, ctx) => {
        console.log('ui:exportExcel', ctx);
        window.location.href = `${siteUrl()}events/daftar-event/export-excel`;
    });

    // ========== Clear error form saat input berubah ==========
    dataEventForm.on('input change', 'input[name], select[name], textarea[name]', function () {
        $(this).removeClass('is-invalid');
        $(this).siblings('.help-block').empty();
    });

    // ========== Save (Create/Update) ==========
    $('.SaveBtn').on('click', function () {
        const $btn = $(this);
        const $form = dataEventForm;
        const $modal = dataEventModal;

        // Sinkron isi summernote ke textarea sebelum FormData dibuat
        const $desc = $('#deskripsi_event');
        if ($desc.next('.note-editor').length) {
            $desc.val($desc.summernote('code'));
        }

        // bersihkan error sebelumnya
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.help-block').text('');

        const fd = new FormData($form[0]); // CSRF meta/hook global akan ikut saat POST

        $btn.prop('disabled', true).data('old', $btn.html()).html('Menyimpan...');

        $.ajax({
            url: `${siteUrl()}events/daftar-event/store`,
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
                    table.ajax.reload(null, false);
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

    // ========== Klik Aksi Row (View / Edit / Delete) ==========
    // View
    dataEventTable.on('click', '.act-view', function () {
        const id = $(this).data('id');
        $.ajax({
            url: `${siteUrl()}events/daftar-event/detail/${id}`,
            type: 'GET',
            dataType: 'json'
        }).done((res) => {
            if (res?.status === 'ok' && res?.data) {
                const d = res.data;
                Swal.fire({
                    title: `${d.kode_event} — ${d.nama_event || ''}`,
                    html: `
                    <div class="text-start">
                    <div><b>Waktu:</b> ${fmtDate(d.start_event)} - ${fmtDate(d.stop_event)}</div>
                    <div><b>Jenis:</b> ${d.jenis_event}</div>
                    <div><b>Pendaftaran:</b> ${d.jenis_pendaftaran_event}</div>
                    <div><b>Status:</b> ${d.status_event}</div>
                    <hr/>
                    <div>${(d.deskripsi_event || '').replace(/\n/g, '<br>')}</div>
                    </div>
                `,
                    icon: 'info'
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: res?.message || 'Gagal mengambil detail.' });
            }
        }).fail((xhr) => {
            Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: xhr.statusText });
        });
    });

    // Edit
    dataEventTable.on('click', '.act-edit', function () {
        const id = $(this).data('id');
        $.ajax({
            url: `${siteUrl()}events/daftar-event/detail/${id}`,
            type: 'GET',
            dataType: 'json'
        }).done((res) => {
            if (res?.status === 'ok' && res?.data) {
                fillForm(dataEventForm, res.data);
                dataEventModal.bsModal('show');
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: res?.message || 'Gagal mengambil data.' });
            }
        }).fail((xhr) => {
            Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: xhr.statusText });
        });
    });

    // Delete
    /* dataEventTable.on('click', '.act-delete', function () {
        console.log('click delete');
        const id = $(this).data('id');
        Swal.fire({
            title: 'Hapus data?',
            text: 'Data akan dihapus (soft delete).',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus'
        }).then((r) => {
            if (!r.isConfirmed) return;
            $.ajax({
                url: `${siteUrl()}events/daftar-event/delete`,
                type: 'POST',
                dataType: 'json',
                data: { id } // sesuai view: delete-one-url => POST
            })
                .done((res) => {
                    if (res?.status === 'ok' || res?.success) {
                        Swal.fire({ icon: 'success', title: 'OK', text: res.message || 'Terhapus.' });
                        table.ajax.reload(null, false);
                    } else {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: res?.message || 'Gagal menghapus.' });
                    }
                })
                .fail((xhr) => {
                    Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: xhr.statusText || 'Request gagal.' });
                });
        });
    }); */

    // ========== DataTable ==========
    const table = dataEventTable.DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        ordering: true,
        lengthChange: true,
        responsive: true,
        ajax: {
            url: `${siteUrl()}events/daftar-event/list`,
            type: 'GET',
            dataSrc: (json) => {
                // server sudah kirim array-of-arrays: [checkbox, #, waktu, kode, jenis, jenis_daftar, status, aksi]
                // rapikan format waktu di index 2:
                /* const rows = (json?.data || []).map((row) => {
                    try {
                        const [startRaw, stopRaw] = String(row[2]).split(' - ');
                        row[2] = `${fmtDate(startRaw)} - ${fmtDate(stopRaw)}`;
                    } catch (_e) { }
                    return row;
                }); */
                return json.data;
            }
        },
        columns: [
            { title: '<input type="checkbox" id="check-all">', orderable: false, searchable: false },
            { title: '#', orderable: false, searchable: false },
            { title: 'Waktu' },
            { title: 'Kode Event' },
            { title: 'Jenis Event' },
            { title: 'Jenis Pendaftaran' },
            { title: 'Status' },
            { title: 'Aksi', orderable: false, searchable: false }
        ],
        order: [[1, 'asc']]
    });

    // Master checkbox
    dataEventTable.on('change', '#check-all', function () {
        const checked = $(this).is(':checked');
        $('#daftarEventTable .row-check').prop('checked', checked);
    });


    // ----------- Grup Event -------------------


    async function fillGrupEventForm($form, row) {
        $form.find('#id').val(row.id || '');
        $form.find('#kode_group').val(row.kode_group || '');
        $form.find('#nama_group').val(row.nama_group || '');
        $form.find('#deskripsi_group').val(row.deskripsi_group || '');



        const selectedEventId = row.event_id ? Number(row.event_id) : 0;
        const selectedFormPackageId = row.form_package_id ? Number(row.form_package_id) : 0;
        $('#event_id').data('selected', selectedEventId);
        await populateEventSelect(selectedEventId);
        await populateFormPackageSelect(selectedFormPackageId);

        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.help-block').text('');
    }

    // ========== UI toolbar events dari ui_table_head_btns ==========
    $(document).on('ui:add:GrupEvent', (_e, ctx) => {
        console.log('ui:add:GrupEvent', ctx);
        resetForm(grupEventForm);
        populateEventSelect();
        grupEventModal.bsModal('show');
    });

    $(document).on('ui:bulkDelete:GrupEvent', (_e, ctx) => {
        console.log('ui:bulkDelete:GrupEvent', ctx);
        const ids = [];
        /*  $('#daftarEventTable tbody .row-check:checked').each(function () {
             ids.push($(this).data('id'));
         });
         if (!ids.length) {
             return Swal.fire({ icon: 'info', title: 'Info', text: 'Tidak ada baris yang dipilih.' });
         }
         Swal.fire({
             title: `Hapus ${ids.length} item?`,
             text: 'Data akan dihapus (soft delete).',
             icon: 'warning',
             showCancelButton: true,
             confirmButtonText: 'Ya, hapus'
         }).then((r) => {
             if (!r.isConfirmed) return;
             $.ajax({
                 url: `${siteUrl()}events/daftar-event/bulk-delete`,
                 type: 'POST',
                 dataType: 'json',
                 data: { id: ids }
             })
                 .done((res) => {
                     if (res?.status === 'ok' || res?.success) {
                         Swal.fire({ icon: 'success', title: 'Sukses', text: res.message || 'Bulk delete berhasil.' });
                         table.ajax.reload(null, false);
                     } else {
                         Swal.fire({ icon: 'error', title: 'Gagal', text: res?.message || 'Bulk delete gagal.' });
                     }
                 })
                 .fail((xhr) => {
                     Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: xhr.statusText || 'Request gagal.' });
                 });
         }); */
    });

    $(document).on('ui:delete:GrupEvent', (_e, ctx) => {
        console.log('ui:delete:GrupEvent', ctx);
        tableGrupEvent.ajax.reload(null, false);
        // window.location.href = `${siteUrl()}events/daftar-event/delete/${ctx.id}`;
    });
    $(document).on('ui:bulkdelete:GrupEvent', (_e, ctx) => {
        console.log('ui:bulkdelete:GrupEvent', ctx);
        tableGrupEvent.ajax.reload(null, false);
        // window.location.href = `${siteUrl()}events/daftar-event/delete/${ctx.id}`;
    });

    $(document).on('ui:reload:GrupEvent', (_e, ctx) => {
        console.log('ui:reload:GrupEvent', ctx);
        tableGrupEvent.ajax.reload(null, false);
    });

    $(document).on('ui:exportExcel', (_e, ctx) => {
        console.log('ui:exportExcel', ctx);
        window.location.href = `${siteUrl()}events/grup-event/export-excel`;
    });

    // ========== Clear error form saat input berubah ==========
    grupEventForm.on('input change', 'input[name], select[name], textarea[name]', function () {
        $(this).removeClass('is-invalid');
        $(this).siblings('.help-block').empty();
    });

    const tableGrupEvent = grupEventTable.DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        ordering: true,
        lengthChange: true,
        responsive: true,
        ajax: {
            url: `${siteUrl()}events/grup-event/list`,
            type: 'GET',
            dataSrc: (json) => {
                // server sudah kirim array-of-arrays: [checkbox, #, waktu, kode, jenis, jenis_daftar, status, aksi]
                // rapikan format waktu di index 2:
                /* const rows = (json?.data || []).map((row) => {
                    try {
                        const [startRaw, stopRaw] = String(row[2]).split(' - ');
                        row[2] = `${fmtDate(startRaw)} - ${fmtDate(stopRaw)}`;
                    } catch (_e) { }
                    return row;
                }); */
                return json.data;
            }
        },
        columns: [
            { title: '<input type="checkbox" id="check-all">', orderable: false, searchable: false },
            { title: '#', orderable: false, searchable: false },
            { title: 'Kode Event' },
            { title: 'Kode Group' },
            { title: 'Nama Group' },
            { title: 'Kode Form Packages' },
            { title: 'Aksi', orderable: false, searchable: false }
        ],
        order: [[1, 'asc']]
    });

    // Edit
    grupEventTable.on('click', '.act-edit', function () {
        const id = $(this).data('id');
        $.ajax({
            url: `${siteUrl()}events/grup-event/detail/${id}`,
            type: 'GET',
            dataType: 'json'
        }).done((res) => {
            if (res?.status === 'ok' && res?.data) {
                fillGrupEventForm(grupEventForm, res.data);
                grupEventModal.bsModal('show');
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: res?.message || 'Gagal mengambil data.' });
            }
        }).fail((xhr) => {
            Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: xhr.statusText });
        });
    });

    // ========== Save grup Event (Create/Update) ==========
    $('#btnSaveGrupEvent').on('click', function () {
        const $btn = $(this);
        const $form = grupEventForm;
        const $modal = grupEventModal;

        // Sinkron isi summernote ke textarea sebelum FormData dibuat


        // bersihkan error sebelumnya
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.help-block').text('');

        const fd = new FormData($form[0]); // CSRF meta/hook global akan ikut saat POST

        $btn.prop('disabled', true).data('old', $btn.html()).html('Menyimpan...');

        $.ajax({
            url: `${siteUrl()}events/grup-event/store`,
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
                    table.ajax.reload(null, false);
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


});
