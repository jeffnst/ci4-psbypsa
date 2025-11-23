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

window.$ = window.jQuery = $;

// konstanta

const SITE_URL = window.App?.SITE_URL || (window.SITE_URL ?? '/');
const tblDaftarEmail = $('#daftarEmailTable');
const daftarEmailModal = $('#daftarEmailModal');
const tblTemplateEmail = $('#templateEmailTable');
const templateEmailModal = $('#templateEmailModal');
const templateEmailForm = $('#templateEmailForm');
const daftarEmailForm = $('#daftarEmailForm');

const R = {
    pesanEmailList: `${SITE_URL}pesan/email/list`,
    pesanEmailDetail: `${SITE_URL}pesan/email/detail`,
    pesanEmailQue: `${SITE_URL}pesan/email/queue`,
    pesanEmailDelete: `${SITE_URL}pesan/email/delete`,

    kdEventOption: `${SITE_URL}events/data-peserta/kandidat/event-option`,
    kdGroupEventOption: `${SITE_URL}events/data-peserta/kandidat/group-event-options/`,

    templateEmailSave: `${SITE_URL}pesan/template-email/save`,
    templateEmailList: `${SITE_URL}pesan/template-email/list`,
    templateEmailDetail: `${SITE_URL}pesan/template-email/detail`,
    templateEmailDelete: `${SITE_URL}pesan/template-email/delete`,
    templateEmailSelect: `${SITE_URL}pesan/template-email/select-template`,
};


function initDatePicker(startVal = null, endVal = null) {
    const $range = $('#scheduled_at');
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
        singleDatePicker: true,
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
    }, function (startSel) {

        $('#start_scheduled_at').val(startSel.format(fmt));
    });


    $('#start_scheduled_at').val(start.format(fmt));
}
function populateSelectEvent(selectedVal = null, form = null) {
    const $select = form.find('[name="event_id"]');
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
    const $select = form.find('[name="group_event_id"]');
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

function populateSelectTemplate($form, templateId = null) {
    $form = $form ? $form : $('#templateEmailForm');
    $.ajax({
        url: R.templateEmailSelect,
        type: 'GET',
        dataType: 'json',
    })
        .done((res) => {
            const $select = $form.find('select[name="template_id"]');
            $select.empty();
            $select.append('<option value="">Pilih Template</option>');
            $.each(res.data, function (i, v) {
                $select.append('<option value="' + v.id + '">' + v.name + '</option>');
            });
            if (templateId) {
                $select.val(templateId);
            }
        })
        .fail((xhr) => {
            const res = xhr.responseJSON;
            Swal.fire({ icon: 'warning', title: 'Gagal', text: res.message || 'Periksa koneksi.' });
        });
}

function initSummernote() {
    //const $el = $('#body_html');
    const $el = $('.summernote');
    // kalau sudah di-init, skip
    if ($el.next('.note-editor').length) return;

    $el.summernote({
        placeholder: 'Isi email (boleh pakai format, tautan, dsb.)',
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
    const $el = $('#body_html');
    if ($el.next('.note-editor').length) {
        $el.summernote('destroy');
    }
}

function resetForm(form) {
    form[0].reset();
    form.find('input[type="file"]').val('');
    form.find('input[type="hidden"]').val('');
    form.find('.summernote').summernote('reset');
    form.find('.summernote').summernote('code', '');
    form.find('.is-invalid').removeClass('is-invalid');
    form.find('.help-block').text('');
}

$(document).on('ui:add:DaftarEmail', (_e, ctx) => {
    console.log('ui:add:DaftarEmail', ctx);
    resetForm(daftarEmailForm);
    populateSelectTemplate();

    daftarEmailModal.bsModal('show');
});
$(document).on('ui:reload:DaftarEmail', (_e, ctx) => {
    console.log('ui:reload:DaftarEmail', ctx);
    tabelDaftarEmail.ajax.reload(null, false);
});

$(document).on('click', '#btnSaveEmail', () => {
    const $form = $('#daftarEmailForm');
    const $btn = $(this);

    const $modal = daftarEmailModal;

    // Sinkron isi summernote ke textarea sebelum FormData dibuat
    const $bodyHtml = $('#body_html');
    if ($bodyHtml.next('.note-editor').length) {
        $bodyHtml.val($bodyHtml.summernote('code'));
    }

    // bersihkan error sebelumnya
    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('.help-block').text('');

    const fd = new FormData($form[0]); // CSRF meta/hook global akan ikut saat POST

    $btn.prop('disabled', true).data('old', $btn.html()).html('Menyimpan...');

    $.ajax({
        url: R.pesanEmailQue,
        type: 'POST',
        data: fd,
        dataType: 'json',
        processData: false,
        contentType: false
    })
        .done((res) => {
            $btn.prop('disabled', false).html($btn.data('old'));
            if (res.success) {
                Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message || 'Data tersimpan.' });
                $modal.bsModal('hide');
                tabelDaftarEmail.ajax.reload(null, false);
            } else {
                Swal.fire({ icon: 'warning', title: 'Gagal', text: res.message || 'Periksa isian.' });
                $form.find('.is-invalid').removeClass('is-invalid');
                $form.find('.help-block').text('');
                $.each(res.errors, function (key, val) {
                    $form.find(`[name="${key}"]`).addClass('is-invalid');
                    $form.find(`[name="${key}"]`).siblings('.help-block').text(val);
                });
            }
        })
        .fail((xhr) => {

            $btn.prop('disabled', false).html($btn.data('old'));
            const res = xhr.responseJSON;
            Swal.fire({ icon: 'error', title: `Error: ${res.message}`, text: xhr.statusText || 'Request gagal.' });
            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('.help-block').text('');
            $.each(res.errors, function (key, val) {
                $form.find(`[name="${key}"]`).addClass('is-invalid');
                $form.find(`[name="${key}"]`).siblings('.help-block').text(val);
            });
        });

});

$(document).on('click', '#btnSaveTemplateEmail', () => {
    const $form = templateEmailForm;
    const $btn = $(this);

    const $modal = templateEmailModal;

    // Sinkron isi summernote ke textarea sebelum FormData dibuat
    const $bodyHtml = $('#body_template');
    if ($bodyHtml.next('.note-editor').length) {
        $bodyHtml.val($bodyHtml.summernote('code'));
    }

    // bersihkan error sebelumnya
    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('.help-block').text('');

    const fd = new FormData($form[0]); // CSRF meta/hook global akan ikut saat POST

    $btn.prop('disabled', true).data('old', $btn.html()).html('Menyimpan...');

    $.ajax({
        url: R.templateEmailSave,
        type: 'POST',
        data: fd,
        dataType: 'json',
        processData: false,
        contentType: false
    })
        .done((res) => {
            $btn.prop('disabled', false).html($btn.data('old'));
            if (res.success) {
                Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message || 'Data tersimpan.' });
                $modal.bsModal('hide');
                tabelTemplateEmail.ajax.reload(null, false);
            } else {
                Swal.fire({ icon: 'warning', title: 'Gagal', text: res.message || 'Periksa isian.' });
                $form.find('.is-invalid').removeClass('is-invalid');
                $form.find('.help-block').text('');
                $.each(res.errors, function (key, val) {
                    $form.find(`[name="${key}"]`).addClass('is-invalid');
                    $form.find(`[name="${key}"]`).siblings('.help-block').text(val);
                });
            }
        })
        .fail((xhr) => {

            $btn.prop('disabled', false).html($btn.data('old'));
            const res = xhr.responseJSON;
            Swal.fire({ icon: 'error', title: `Error: ${res.message}`, text: xhr.statusText || 'Request gagal.' });
            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('.help-block').text('');
            $.each(res.errors, function (key, val) {
                $form.find(`[name="${key}"]`).addClass('is-invalid');
                $form.find(`[name="${key}"]`).siblings('.help-block').text(val);
            });
        })
        .always(() => {
            $btn.prop('disabled', false).html($btn.data('old'));
            console.log('fd = ' + fd);
        });


});

// ============================================================
// LOGIKA EDIT & DELETE (DAFTAR EMAIL / QUEUE)
// ============================================================

// 1. Handle Tombol Edit di Tabel Daftar Email
tblDaftarEmail.on('click', '.act-edit', function () {
    const id = $(this).data('id');
    const $form = $('#daftarEmailForm');

    // Bersihkan form dulu
    $form[0].reset();
    $form.find('.is-invalid').removeClass('is-invalid');

    // Set state default ke Manual agar input field muncul
    $('#sumber_data').val('manual').trigger('change');

    $.ajax({
        url: R.pesanEmailDetail + '/' + id,
        type: 'GET',
        dataType: 'json'
    })
        .done((res) => {
            if (res.success && res.data) {
                const data = res.data;

                // Isi Hidden ID (Penting untuk update)
                $('#id').val(data.id);

                // Isi Field Utama
                $('#recipient_email').val(data.recipient_email);
                $('#subject').val(data.subject);
                $('#tags_json').val(data.tags_json);

                // Isi Summernote
                if ($('#body_html').next('.note-editor').length) {
                    $('#body_html').summernote('code', data.body_html);
                } else {
                    $('#body_html').val(data.body_html);
                }

                // Isi Tanggal (Scheduled At)
                if (data.scheduled_at) {
                    // Format tanggal agar sesuai dengan daterangepicker
                    const dateVal = moment(data.scheduled_at).format('YYYY-MM-DD HH:mm');
                    $('#scheduled_at').val(dateVal);
                    // Update internal daterangepicker jika perlu
                    $('#scheduled_at').data('daterangepicker').setStartDate(dateVal);
                    $('#scheduled_at').data('daterangepicker').setEndDate(moment(dateVal).add(1, 'hour'));
                } else {
                    $('#scheduled_at').val('');
                }

                // Tampilkan Modal
                daftarEmailModal.bsModal('show');
            } else {
                Swal.fire('Gagal', 'Data tidak ditemukan.', 'error');
            }
        })
        .fail((xhr) => {
            Swal.fire('Error', 'Gagal mengambil data server.', 'error');
        });
});

// 2. Handle Tombol Delete di Tabel Daftar Email
tblDaftarEmail.on('click', '.act-del', function () {
    const id = $(this).data('id');

    Swal.fire({
        title: 'Hapus Email Antrian?',
        text: "Email ini akan dihapus permanen dari antrian kirim.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: R.pesanEmailDelete, // Pastikan route ini ada di R
                type: 'POST',
                dataType: 'json',
                data: { id: id }
            })
                .done((res) => {
                    if (res.success) {
                        Swal.fire('Terhapus!', res.message, 'success');
                        tabelDaftarEmail.ajax.reload(null, false);
                    } else {
                        Swal.fire('Gagal', res.message || 'Gagal menghapus data.', 'error');
                    }
                })
                .fail((xhr) => {
                    Swal.fire('Error', 'Terjadi kesalahan server.', 'error');
                });
        }
    });
});



const tabelDaftarEmail = tblDaftarEmail.DataTable({
    processing: true,
    serverSide: true,
    searching: true,
    //ordering: true,
    lengthChange: true,
    responsive: true,

    ajax: {
        url: R.pesanEmailList,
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


// bagian template

$(document).on('ui:add:TemplateEmail', (_e, ctx) => {
    console.log('ui:add:TemplateEmail', ctx);
    templateEmailModal.bsModal('show');
});

function loadTemplates() {
    $.get(R.templateEmailSelect, function (res) {
        if (res.success) {
            const $select = $('#template_id');
            $select.empty();
            $select.append('<option value="">Pilih Template</option>');
            res.data.forEach(tpl => {
                $select.append(`<option value="${tpl.id}" data-subject="${tpl.nama_template}" data-body="${encodeURIComponent(tpl.body_template)}">${tpl.kode_template} - ${tpl.nama_template}</option>`);
            });
        }
    });
}

$('#template_id').on('change', function () {
    const $opt = $(this).find(':selected');
    const subject = $opt.data('subject');
    const body = decodeURIComponent($opt.data('body'));

    if (subject) $('#subject').val(subject);
    if (body) {
        $('#body_html').summernote('code', body);
    }
});
$('#event_id').on('change', function () {
    const eventID = $(this).val();
    populateSelectGroupEvent(null, eventID, daftarEmailForm);
});

daftarEmailModal.on('shown.bs.modal', function () {
    loadTemplates();
    populateSelectEvent(null, daftarEmailForm);
});



const tabelTemplateEmail = tblTemplateEmail.DataTable({
    processing: true,
    serverSide: true,
    searching: true,
    //ordering: true,
    lengthChange: true,
    responsive: true,

    ajax: {
        url: R.templateEmailList,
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

$(document).on('ui:reload:TemplateEmail', (_e, ctx) => {
    console.log('ui:reload:TemplateEmail', ctx);
    tabelTemplateEmail.ajax.reload(null, false);
});

// Edit Template Email
tblTemplateEmail.on('click', '.act-edit', function () {
    const id = $(this).data('id');
    const $form = templateEmailForm;

    $.ajax({
        url: R.templateEmailDetail + '/' + id,
        type: 'GET',
        dataType: 'json'
    })
        .done((res) => {
            if (res?.success && res?.data) {
                const data = res.data;

                // Populate form fields
                $form.find('input[name="id"]').val(data.id || '');
                $form.find('input[name="uuid"]').val(data.uuid || '');
                $form.find('input[name="kode_template"]').val(data.kode_template || '');
                $form.find('input[name="nama_template"]').val(data.nama_template || '');

                // Populate Summernote editor
                const $bodyTemplate = $('#body_template');
                if ($bodyTemplate.next('.note-editor').length) {
                    $bodyTemplate.summernote('code', data.body_template || '');
                } else {
                    $bodyTemplate.val(data.body_template || '');
                }

                templateEmailModal.bsModal('show');
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: res?.message || 'Gagal mengambil data.' });
            }
        })
        .fail((xhr) => {
            Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: xhr.statusText || 'Gagal mengambil data.' });
        });
});

// Delete Template Email
tblTemplateEmail.on('click', '.act-delete', function () {
    const id = $(this).data('id');

    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Template email ini akan dihapus. Tindakan ini tidak dapat dibatalkan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: R.templateEmailDelete,
                type: 'POST',
                dataType: 'json',
                data: { id: id }
            })
                .done((res) => {
                    if (res?.success) {
                        Swal.fire('Dihapus!', res.message || 'Template berhasil dihapus.', 'success');
                        tabelTemplateEmail.ajax.reload(null, false);
                    } else {
                        Swal.fire('Gagal', res.message || 'Gagal menghapus template.', 'error');
                    }
                })
                .fail((xhr) => {
                    const res = xhr.responseJSON;
                    Swal.fire('Error', res?.message || 'Terjadi kesalahan.', 'error');
                });
        }
    });
});


$(function () {
    initDatePicker();
    initSummernote();

    $('#sumber_data').on('change', function () {
        const val = $(this).val();
        $('#data_excel').hide();
        $('#data_database').hide();
        $('#data_variabel').hide();

        if (val === 'excel') {
            $('#data_excel').show();
            $('#data_variabel').show();
        } else if (val === 'database') {
            $('#data_database').show();
            $('#data_variabel').show();
        }
    }).trigger('change');

    $('#file_excel').on('change', function () {
        const file = this.files[0];
        if (!file) return;

        const fd = new FormData();
        fd.append('file_excel', file);

        // Show loading
        $('#variabel').val('Loading...');

        $.ajax({
            url: SITE_URL + 'pesan/email/preview-excel',
            type: 'POST',
            data: fd,
            dataType: 'json',
            processData: false,
            contentType: false
        })
            .done((res) => {
                if (res.success) {
                    $('#variabel').val(res.data.headers);
                } else {
                    Swal.fire('Error', res.message, 'error');
                    $('#variabel').val('');
                }
            })
            .fail((xhr) => {
                const res = xhr.responseJSON;
                Swal.fire('Error', res?.message || 'Gagal membaca file.', 'error');
                $('#variabel').val('');
            });
    });

})