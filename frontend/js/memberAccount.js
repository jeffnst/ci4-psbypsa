
import $ from 'jquery';
import Swal from 'sweetalert2';
import './common/jquery-bs5-bridge.js';
import 'datatables.net-bs5';
const memberAccountForm = $('#memberAccountForm');
const memberAccountModal = $('#memberAccountModal');
const memberAccountTable = $('#memberAccountTable');
function siteUrl() {
    return window.SITE_URL || '/';
}
$(function () {
    console.log('account.js loaded!');

    $(document).on('ui:add:memberAccount', (_e, ctx) => {
        console.log(ctx) /* buka modal tambah event */
        resetForm(memberAccountForm)
        memberAccountModal.bsModal('show');


    });
    $(document).on('ui:bulkDelete:memberAccount', (_e, ctx) => {
        console.log(ctx) /* buka modal edit event */
    })
    $(document).on('ui:reload:memberAccount', (_e, ctx) => {
        console.log(ctx) /* custom reload kalau perlu */


    });
    $(document).on('ui:exportExcel', (_e, ctx) => {
        console.log(ctx) /* filter tambahan */


    });

    memberAccountForm.on("input change", 'input[name], select[name], textarea[name]', function () {
        $(this).removeClass("is-invalid");
        $(this).siblings(".help-block").empty();


    });

    $('.SaveBtn').on('click', function (e) {
        console.log('save');
        const $btn = $(this);
        const $form = memberAccountForm;
        const $modal = $form.closest('.modal');
        // clear error
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.help-block').text('');

        const pass = $form.find('[name="password"]').val() || '';
        const rep = $form.find('[name="repassword"]').val() || '';
        if (pass !== '' && pass !== rep) {
            // simple client check
            $form.find('[name="repassword"]').addClass('is-invalid');
            $form.find('.password').find('.help-block').text('Ulangi password tidak sama.');
            return;
        }

        const fd = new FormData($form[0]); // CSRF otomatis disisipkan global hook saat POST

        $btn.prop('disabled', true).data('old', $btn.html()).html('Menyimpan...');

        $.ajax({
            url: `${siteUrl()}account/member/save`,
            type: 'POST',
            data: fd,
            dataType: 'json',
            processData: false,
            contentType: false
        })
            .done((res, textStatus, jqXHR) => {
                if (res?.success) {
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message || 'Data tersimpan.' });
                    $modal.bsModal('hide');
                    $form[0].reset();
                    table.ajax.reload(null, false);
                } else {
                    if (res?.errors) {
                        // mapping error ke field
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
                }
            })
            .fail((xhr) => {
                // 422 -> validasi server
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



    // Klik Edit
    memberAccountTable.on('click', '.act-edit', function () {
        const id = $(this).data('id');
        const $form = memberAccountForm;
        $.ajax({
            url: `${siteUrl()}account/member/detail`,
            type: 'POST',
            dataType: 'json',
            data: { id }
        }).done((res) => {
            if (res?.success && res?.data?.row) {
                fillForm(memberAccountForm, res.data.row);
                console.log(res.data.row)
                memberAccountModal.bsModal('show');
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: res?.message || 'Gagal mengambil data.' });
            }
        }).fail((xhr) => {
            Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: xhr.statusText });
        });
    });

    const table = memberAccountTable.DataTable({
        processing: true,
        serverSide: true,
        searching: true,
        ordering: true,
        lengthChange: true,
        responsive: true,

        ajax: {
            url: `${siteUrl()}account/member/datatable`,
            type: 'GET',
            dataSrc: (json) => json.data || []
            // CSRF meta disisipkan otomatis untuk POST saja; datatable GET tidak perlu CSRF
        },
        columns: [
            { title: '<input type="checkbox" id="checkAll"></input>', orderable: false, searchable: false },
            { title: 'No.', orderable: false, searchable: false },
            { title: 'Nama Lengkap' },
            { title: 'Email' },

            { title: 'Status', orderable: false, searchable: false },
            { title: 'Dibuat' },
            { title: 'Aksi', orderable: false, searchable: false }
        ],
        order: [[0, 'desc']]
    });

    // Master checkbox
    memberAccountTable.on('change', '#checkAll', function () {
        const checked = $(this).is(':checked');
        $('#memberAccountTable .row-check').prop('checked', checked);
    });


    function resetForm($form) {
        $form[0].reset();
        $form.find('#id').val('');
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.help-block').text('');
    }

    function fillForm($form, row) {
        $form.find('#uuid').val(row.uuid);
        $form.find('#id').val(row.id);
        $form.find('#fullname').val(row.fullname);
        $form.find('#email').val(row.email);
        $form.find('#no_whatsapp').val(row.no_whatsapp);
        $form.find('#status_member').val(row.status_member);
        $form.find('#password').val('');
        $form.find('#repassword').val('');
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.help-block').text('');
    }


});