import 'summernote/dist/summernote-bs5.css';
import '../css/summernote-font.css';
import $ from 'jquery';
import Swal from 'sweetalert2';
import './common/jquery-bs5-bridge.js';
import 'datatables.net-bs5';
import 'summernote/dist/summernote-bs5';
import { init } from 'node-waves/dist/waves.min';

window.$ = window.jQuery = $;

const SITE_URL = window.App.SITE_URL;
const templatesModal = $('#templatesModal');
const packagesModal = $('#packagesModal');
const previewModal = $('#previewModal');
const demoModal = $('#demoModal');

const templatesTable = $('#templatesTable');
const packagesTable = $('#packagesTable');
const demoTable = $('#demoTable');

const templatesForm = $('#templatesForm');
const packagesForm = $('#packagesForm');
const demoForm = $('#demoForm');
const btnSaveTemplates = $('#btnSaveTemplates');
const btnSavePackages = $('#btnSavePackages');


const R = {
    tmplList: `${SITE_URL}konfigurasi/jenisform/template/list`,
    tmplStore: `${SITE_URL}konfigurasi/jenisform/template/store`,
    tmplDetail: `${SITE_URL}konfigurasi/jenisform/template/detail`,
    tmplUpdate: `${SITE_URL}konfigurasi/jenisform/template/update`,
    tmplDelete: `${SITE_URL}konfigurasi/jenisform/template/delete`,
    tmplOptions: `${SITE_URL}konfigurasi/jenisform/template/options`,

    pkgList: `${SITE_URL}konfigurasi/jenisform/package/list`,
    pkgStore: `${SITE_URL}konfigurasi/jenisform/package/store`,
    pkgDetail: `${SITE_URL}konfigurasi/jenisform/package/detail`,
    pkgUpdate: `${SITE_URL}konfigurasi/jenisform/package/update`,
    pkgDelete: `${SITE_URL}konfigurasi/jenisform/package/delete`,
    pvTmpl: `${SITE_URL}konfigurasi/jenisform/preview/template`,
    pvPkg: `${SITE_URL}konfigurasi/jenisform/preview/package`,
    demoSubmit: `${SITE_URL}konfigurasi/jenisform/demo/submit`
};

/*
 ==============================================================================
 | bagian Templates
 ==============================================================================
*/
function initTemplatesSummernote() {
    const $el = $('#description_templates');
    // kalau sudah di-init, skip
    if ($el.next('.note-editor').length) return;
    $el.summernote({
        placeholder: 'deskripsi Template',
        height: 300,
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['fullscreen', 'codeview', 'help']],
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

function destroyTemplateSummernote() {
    const $el = $('#description_templates');
    if ($el.next('.note-editor').length) {
        $el.summernote('destroy');
    }
}

function resetForm($form) {
    $form[0].reset();
    $form.find('#id').val('');
    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('.help-block').text('');
    $form.find('input[type="text"]').val('');
    $form.find('input[type="checkbox"]').prop('checked', false);
    $form.find('select').val('');
    $form.find('textarea').val('');

    // kosongkan summernote kalau sudah ter-init
    const $templatesDesc = $('#description_templates');
    if ($templatesDesc.next('.note-editor').length) {
        $templatesDesc.summernote('code', '');
    }

}

function templatesFillForm($row) {
    const $form = $('#templatesForm');
    console.log($row);
    $form.find('#id').val($row.id);
    $form.find('#code').val($row.code);
    $form.find('#name').val($row.name);
    $form.find('#view_path').val($row.view_path);
    $form.find('#is_active').val($row.is_active);

    const $desc = $('#description_templates');
    const html = $row.description_templates || '';
    if ($desc.next('.note-editor').length) {
        $desc.summernote('code', html);
    } else {
        // fallback, isi textarea dulu; nanti saat init summernote (shown) kontennya ikut
        $desc.val(html);
    }
}

$(function () {
    $(document).on('ui:add:templates', (_e, ctx) => {
        console.log('ui:add:templates', ctx);
        resetForm(templatesForm);
        templatesModal.bsModal('show');
    });

    templatesModal.on('show.bs.modal', function (e) {
        initTemplatesSummernote();
    });
    templatesModal.on('hide.bs.modal', function (e) {
        destroyTemplateSummernote();
    });

    $(document).on('ui:delete:templates', (_e, ctx) => {
        console.log('ui:delete:templates', ctx);
        tableTemplates.ajax.reload(null, false);

    });

    $(document).on('ui:reload:templates', (_e, ctx) => {
        console.log('ui:reload:templates', ctx);
        tableTemplates.ajax.reload(null, false);
    });


});

templatesForm.on('input change', 'input[name], select[name], textarea[name]', function () {
    $(this).removeClass('is-invalid');
    $(this).siblings('.help-block').empty();
});

btnSaveTemplates.on('click', function () {
    const $btn = $(this);
    const $form = templatesForm;
    const $modal = templatesModal;

    // Sinkron isi summernote ke textarea sebelum FormData dibuat
    const $desc = $('#description_templates');
    if ($desc.next('.note-editor').length) {
        $desc.val($desc.summernote('code'));
    }

    // bersihkan error sebelumnya
    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('.help-block').text('');

    const fd = new FormData($form[0]); // CSRF meta/hook global akan ikut saat POST

    $btn.prop('disabled', true).data('old', $btn.html()).html('Menyimpan...');

    $.ajax({
        url: R.tmplStore,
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
                tableTemplates.ajax.reload(null, false);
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
            $btn.prop('disabled', false).html('Simpan');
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
            $btn.prop('disabled', false).html('Simpan');
        })
        .always(() => {
            const old = $btn.data('old');
            $btn.prop('disabled', false).html(old || 'Simpan');
        });


});

// Edit
templatesTable.on('click', '.act-edit', function () {
    const id = $(this).data('id');
    $.ajax({
        url: R.tmplDetail + `/${id}`,
        type: 'GET',
        dataType: 'json'
    }).done((res) => {
        if (res?.success && res?.data) {
            templatesFillForm(res.data.row);
            templatesModal.bsModal('show');
        } else {
            Swal.fire({ icon: 'error', title: 'Error', text: res?.message || 'Gagal mengambil data.' });
        }
    }).fail((xhr) => {
        Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: xhr.statusText });
    });
});
const tableTemplates = templatesTable.DataTable({
    processing: true,
    serverSide: true,
    searching: true,
    ordering: true,
    lengthChange: true,
    responsive: true,
    ajax: {
        url: R.tmplList,
        type: 'POST',
        dataSrc: (json) => {

            return json.data;
        }
    },
    columns: [
        { title: 'No' },
        { title: 'Kode Template' },
        { title: 'Nama Template' },
        { title: 'Path' },
        { title: 'deskripsi' },
        { title: 'Status' },
        { title: 'Aksi', orderable: false, searchable: false }
    ],
    order: [[1, 'asc']]
});

/*
 ==============================================================================
 | bagian Packages
 ==============================================================================
*/

// fillform
function packagesFillForm(d) {
    const $form = packagesForm;
    console.log(d);
    console.log($form);
    $form.find('[name="id"]').val(d.id);
    $form.find('[name="code"]').val(d.code);
    $form.find('[name="name"]').val(d.name);
    $form.find('[name="template_id"]').val(d.template_id);
    $form.find('[name="is_locked"]').val(d.is_locked);
    $form.find('[name="version"]').val(d.version);
    $form.find('[name="ui_config_json"]').val(d.ui_config_json);
    $form.find('[name="schema_json"]').val(d.schema_json);
}

// resetform
function packagesResetForm($form) {
    $form[0].reset();
    $form.find('[name="id"]').val('');
    $form.find('select').val('');
    $form.find('textarea').val('');
    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('.help-block').text('');
}

$(function () {
    $(document).on('ui:add:packages', (_e, ctx) => {
        console.log('ui:add:packages', ctx);
        packagesResetForm(packagesForm);
        loadTemplateOptions();
        packagesModal.bsModal('show');
    });

    packagesModal.on('show.bs.modal', function (e) {

    });
    packagesModal.on('hide.bs.modal', function (e) {

    });

    $(document).on('ui:delete:packages', (_e, ctx) => {
        console.log('ui:delete:packages', ctx);
        tablePackages.ajax.reload(null, false);

    });

    $(document).on('ui:reload:packages', (_e, ctx) => {
        console.log('ui:reload:packages', ctx);
        tablePackages.ajax.reload(null, false);
    });




    // remove invalid
    packagesForm.on('input change', 'input[name], select[name], textarea[name]', function () {
        $(this).removeClass('is-invalid');
        $(this).siblings('.help-block').empty();
    });

    // btnsavePackages on click
    btnSavePackages.on('click', function () {
        const $btn = $(this);
        const $form = packagesForm;
        const $modal = packagesModal;

        // bersihkan error sebelum nya
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.help-block').text('');

        const fd = new FormData($form[0]); // CSRF meta/hook global akan ikut saat POST

        $btn.prop('disabled', true).data('old', $btn.html()).html('Menyimpan...');

        $.ajax({
            url: R.pkgStore,
            type: 'POST',
            data: fd,
            dataType: 'json',
            processData: false,
            contentType: false
        }).done((res, _text, xhr) => {
            if (res?.success) {
                Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message || 'Data tersimpan.' });
                tablePackages.ajax.reload(null, false);
                packagesModal.bsModal('hide');
            } else {
                // mapping error
                Object.entries(res.errors).forEach(([field, msg]) => {
                    const $group = $form.find(`.${field}`).first();
                    const $input = $form.find(`[name="${field}"]`);
                    if ($input.length) $input.addClass('is-invalid');
                    if ($group.length) $group.find('.help-block').text(msg);
                });
                Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: xhr.statusText || 'Request gagal.' });
            }
            $btn.prop('disabled', false).html($btn.data('old') || 'Simpan');
        }).fail((xhr) => {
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
            $btn.prop('disabled', false).html('Simpan');
        })
            .always(() => {
                const old = $btn.data('old');
                $btn.prop('disabled', false).html(old || 'Simpan');
            });


    });

    // act-edit
    packagesTable.on('click', '.act-edit', function () {
        const id = $(this).data('id');
        $.ajax({
            url: R.pkgDetail + `/${id}`,
            type: 'GET',
            dataType: 'json'
        }).done((res) => {
            if (res?.success && res?.data) {
                packagesFillForm(res.data.row);
                loadTemplateOptions(res.data.row.template_id);
                packagesModal.bsModal('show');
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: res?.message || 'Gagal mengambil data.' });
            }
        }).fail((xhr) => {
            Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: xhr.statusText });
        });
    });

    const tablePackages = packagesTable.DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        ordering: true,
        lengthChange: true,
        responsive: true,
        ajax: {
            url: R.pkgList,
            type: 'POST',
            dataSrc: (json) => {

                return json.data;
            }
        },
        columns: [
            { title: 'No' },
            { title: 'Kode Paket' },
            { title: 'Nama Paket' },
            { title: 'Nama Template' },
            { title: 'Status' },
            { title: 'Aksi', orderable: false, searchable: false }
        ],
        order: [[1, 'asc']]
    });



});



// DEMO: Submit payload contoh (Anda bisa ganti serialisasi dari form nyata)
async function demoSubmitSample() {
    const sample = {
        event_id: 1,
        group_code: 'PPDS122025-GRP1',
        member_id: 1,
        package_id: 1,
        version: 1,
        data: {
            full_name: 'Contoh Demo',
            email: 'demo@example.com',
            phone: '628123456789',
            gender: 'L',
            birth_date: '1990-01-01',
            city: 'Medan',
            // daftar karya ilmiah, pendidikan, dsb bisa ikut
            educations: [{ year: 2010, institution: 'USU', degree: 'S1', city: 'Medan' }]
        }
    };
    const res = await $.ajax({
        url: R.demoSubmit, method: 'POST', dataType: 'json',
        contentType: 'application/json; charset=utf-8',
        data: JSON.stringify(sample),
    });
    if (res?.ok) {
        Swal.fire('Sukses', 'Data demo tersimpan', 'success');
    } else {
        Swal.fire('Gagal', res?.message || 'Error', 'error');
    }
}


/**
 * [BARU] Fungsi untuk memuat options template ke dalam dropdown via AJAX.
 * @param {string|number|null} selectedValue - ID dari template yang ingin di-select (untuk mode edit).
 */
function loadTemplateOptions(selectedValue = null) {
    const $select = packagesForm.find('[name="template_id"]');

    // Tampilkan pesan loading dan disable dropdown
    $select.html('<option value="">Memuat data...</option>').prop('disabled', true);

    $.ajax({
        url: R.tmplOptions,
        type: 'GET',
        dataType: 'json'
    }).done((res) => {
        if (res?.success && Array.isArray(res.data)) {
            // Kosongkan lagi dan siapkan untuk diisi
            $select.html('<option value="">Pilih...</option>');

            // Loop data dan buat elemen <option>
            res.data.forEach(item => {
                const option = new Option(item.name, item.id); // Format: (teks, nilai)
                $select.append(option);
            });

            // Jika ada selectedValue (mode edit), pilih option tersebut
            if (selectedValue) {
                $select.val(selectedValue);
            }
        } else {
            $select.html('<option value="">Gagal memuat data</option>');
        }
    }).fail(() => {
        $select.html('<option value="">Error!</option>');
        console.error("Gagal mengambil data options template.");
    }).always(() => {
        // Apapun hasilnya, enable kembali dropdown
        $select.prop('disabled', false);
    });
}
function openPreview(url) {
    const $body = $('#previewBody');
    $body.html(`<iframe src="${url}" style="width:100%;height:70vh;border:0;"></iframe>`);
    previewModal.bsModal('show');
}

// Templates table: klik icon mata
templatesTable.on('click', '.act-view', function () {
    const id = $(this).data('id');              // id template
    openPreview(`${R.pvTmpl}/${id}`);
});

// Packages table: klik icon mata
packagesTable.on('click', '.act-view', function () {
    const id = $(this).data('id');              // id package
    openPreview(`${R.pvPkg}/${id}`);
});
document.addEventListener('DOMContentLoaded', async () => {
    // await loadTemplates();
    //  await loadPackages();

    // tombol demo opsional:
    // $('<button class="btn btn-sm btn-success ms-2">Demo Submit</button>')
    //   .appendTo('.card-header:contains("Form Packages")')
    //   .on('click', demoSubmitSample);
});
