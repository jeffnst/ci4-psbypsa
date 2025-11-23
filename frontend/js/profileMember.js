
import $ from 'jquery';
import Swal from 'sweetalert2';
import './common/jquery-bs5-bridge.js';
import 'datatables.net-bs5';

window.$ = window.jQuery = $;

// konstanta

const SITE_URL = window.App?.SITE_URL || (window.SITE_URL ?? '/');
const BASE_URL = window.App?.BASE_URL || (window.BASE_URL ?? '/');

const profilForm = $('#form_profile');
const PROFILE_PHOTO_URL = `${BASE_URL}uploads/profile_photos/`;
const DEFAULT_PHOTO_URL = `${BASE_URL}assets/images/no_foto.png`;

const R = {
    sendEmailOtp: `${SITE_URL}member/profile/send-email-otp`,
    verifyEmailOtp: `${SITE_URL}member/profile/verify-email-otp`,
    sendWAotp: `${SITE_URL}member/profile/send-wa-otp`,
    verifyWAotp: `${SITE_URL}member/profile/verify-wa-otp`,
    updateProfile: `${SITE_URL}member/profile/update-profile`,
    getProfile: `${SITE_URL}member/profile/get-profile`,

}

let otpCooldown = 0;        // detik tersisa
let otpInterval = null;
let otpIntervalEmail = null;
let otpIntervalWA = null;

function startOtpCooldown(type = 'email', seconds = 120) {
    let otpCooldown = seconds;
    let interval;
    let btnSelector;
    let timerSelector;

    if (type === 'email') {
        interval = otpIntervalEmail;
        btnSelector = '#btn_send_otp_email';
        timerSelector = '#otp_timer_email';
    } else {
        interval = otpIntervalWA;
        btnSelector = '#btn_send_otp_whatsapp';
        timerSelector = '#otp_timer_whatsapp';
    }

    // Clear interval jika sebelumnya ada yang belum selesai
    if (interval) clearInterval(interval);

    interval = setInterval(() => {
        if (otpCooldown <= 0) {
            clearInterval(interval);
            $(btnSelector)
                .prop('disabled', false)
                .html('Kirim Kode OTP');
            $(timerSelector).text('');
        } else {
            $(btnSelector)
                .prop('disabled', true)
                .html(`Menunggu... (${otpCooldown}s)`);
            $(timerSelector).text(`Kirim ulang dalam ${otpCooldown}s`);
            otpCooldown--;
        }
    }, 1000);

    if (type === 'email') {
        otpIntervalEmail = interval;
    } else {
        otpIntervalWA = interval;
    }
}

$('#btn_send_otp_email').on('click', function () {
    const email = $('#email').val();
    const btn = $(this);

    $.ajax({
        url: R.sendEmailOtp,
        method: 'POST',
        data: { email },

        beforeSend() {
            btn.prop('disabled', true).html(`
                <span class="spinner-border spinner-border-sm me-1"></span>
                Mengirim...
            `);
        },

        success(response) {
            if (response.success == true) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: response.message,
                });
                // ✅ Mulai timer cooldown 2 menit
                startOtpCooldown('email', 120);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: response.message || 'Gagal mengirim OTP.',
                });
                // ✅ Kembalikan tombol agar bisa coba lagi
                btn.prop('disabled', false).html('Kirim OTP');
            }
        },

        error() {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Terjadi kesalahan jaringan.',
            });
            btn.prop('disabled', false).html('Kirim OTP');
        },
    });
});

// PERBAIKAN: Selector ID 'btn_send_otp_whatsapp'
$('#btn_send_otp_whatsapp').on('click', function () {
    const phone = $('#no_whatsapp').val(); // Ambil dari input whatsapp
    const btn = $(this);

    $.ajax({
        url: R.sendWAotp,
        method: 'POST',
        data: { phone }, // Kirim sebagai 'phone' atau 'whatsapp' (sesuai controller)
        beforeSend() {
            btn.prop('disabled', true).html(`
                <span class="spinner-border spinner-border-sm me-1"></span>
                Mengirim...
            `);
        },
        success(response) {
            if (response.success == true) {
                Swal.fire({ icon: 'success', title: 'Berhasil', text: response.message, });
                startOtpCooldown('whatsapp', 120); // Panggil cooldown WA
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: response.message || 'Gagal mengirim OTP.', });
                btn.prop('disabled', false).html('Kirim OTP');
            }
        },
        error() {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan jaringan.', });
            btn.prop('disabled', false).html('Kirim OTP');
        },
    });
});

$('#btn_verify_otp_email').on('click', function () {
    const email = $('#email').val();
    const otp = $('#otp_email').val();
    const btn = $(this);

    $.ajax({
        url: R.verifyEmailOtp,
        method: 'POST',
        data: { email, otp },

        beforeSend() {
            btn.prop('disabled', true).html(`
                <span class="spinner-border spinner-border-sm me-1"></span>
                Memverifikasi...
            `);
        },

        success(response) {
            if (response.success == true) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: response.message,
                });
                getUserProfile();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: response.message || 'Gagal memverifikasi OTP.',
                });
                // ✅ Kembalikan tombol agar bisa coba lagi
                btn.prop('disabled', false).html('Verifikasi OTP');
            }
        },

        error() {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Terjadi kesalahan jaringan.',
            });
            btn.prop('disabled', false).html('Verifikasi OTP');
        },
    });
});

// PERBAIKAN: Selector ID 'btn_verify_otp_whatsapp'
$('#btn_verify_otp_whatsapp').on('click', function () {
    const phone = $('#no_whatsapp').val(); // Ambil dari input whatsapp
    const otp = $('#otp_whatsapp').val();
    const btn = $(this);

    $.ajax({
        url: R.verifyWAotp,
        method: 'POST',
        data: { phone, otp },
        beforeSend() {
            btn.prop('disabled', true).html(`
                <span class="spinner-border spinner-border-sm me-1"></span>
                Memverifikasi...
            `);
        },
        success(response) {
            btn.prop('disabled', false).html('Verifikasi OTP'); // Kembalikan tombol
            if (response.success == true) {
                Swal.fire({ icon: 'success', title: 'Berhasil', text: response.message, });
                getUserProfile(); // PERBAIKAN: Panggil getUserProfile
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: response.message || 'Gagal memverifikasi OTP.', });
            }
        },
        error() {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan jaringan.', });
            btn.prop('disabled', false).html('Verifikasi OTP');
        },
    });
});

$('#btn_simpan').on('click', function () {
    const $btn = $(this);
    const $form = profilForm;

    // bersihkan error sebelumnya
    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('.help-block').text('');

    const fd = new FormData($form[0]); // CSRF meta/hook global akan ikut saat POST

    $btn.prop('disabled', true).data('old', $btn.html()).html('Menyimpan...');

    $.ajax({
        url: R.updateProfile,
        type: 'POST',
        data: fd,
        dataType: 'json',
        processData: false,
        contentType: false,
        success: function (response) {
            if (response.success) {
                getUserProfile();
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: response.message,
                })
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: response.message,
                });
                // Tampilkan error validasi jika ada
                if (response.errors) {
                    Object.keys(response.errors).forEach(key => {
                        const $input = $(`#${key}`);
                        $input.addClass('is-invalid');
                        $input.closest('.form-group').find('.help-block').text(response.errors[key]);
                    });
                }
            }
        },
        error: function (xhr) {
            const res = xhr.responseJSON;
            Swal.fire({
                icon: 'error',
                title: res.message ? `Error: ${res.message}`: `Error: ${xhr.status}`,
                text: xhr.statusText,
            });
            // Tampilkan error validasi jika ada
            if (res.errors) {
                Object.keys(res.errors).forEach(key => {
                    const $input = $(`#${key}`);
                    $input.addClass('is-invalid');
                    $input.closest('.form-group').find('.help-block').text(res.errors[key]);
                });
            }
        },
        complete: function () {
            $btn.prop('disabled', false).html($btn.data('old'));
        }
    })
});

/**
 * PERBAIKAN: Fungsi untuk mengisi form (Aturan No. 3)
 */
function fillForm(data) {
    if (!data) return;
    const imgFoto = $('#imgFoto');
    // Loop semua data dan isi form input by ID
    Object.keys(data).forEach(key => {
        const $el = $(`#${key}`);
        if ($el.length) {
            if ($el.attr('type') === 'file') {
                return; // Langsung skip/abaikan elemen ini
            }
            // Handle select, input, textarea
            if ($el.is('select') || $el.is('input') || $el.is('textarea')) {
                $el.val(data[key]);
            }
        }
    });

    // --- Handle Kasus Khusus ---

    // 1. Foto (Aturan No. 3)
    if (data.photo) {
        $('#imgFoto').attr('src', `${PROFILE_PHOTO_URL}${data.photo}`);
        $('#photo_path').val(data.photo); // Simpan nama file
    } else {
        $('#imgFoto').attr('src', DEFAULT_PHOTO_URL);
        $('#photo_path').val('');
    }

    // 2. Status Verifikasi (Aturan No. 8)
    const isEmailVerified = !!data.email_verified_at;
    const isWaVerified = !!data.whatsapp_verified_at;

    // Simpan data original untuk pengecekan "on input"
    $('#no_whatsapp').data('original-value', data.no_whatsapp).data('verified', isWaVerified);
    $('#email').data('verified', isEmailVerified);

    // Tampilkan/Sembunyikan tombol & input OTP
    if (isEmailVerified) {
        $('#email_otp_container, #otp_email_div').hide();
        $('#email').removeClass('is-invalid').addClass('is-valid');
    } else {
        $('#email_otp_container, #otp_email_div').show();
        $('#email').removeClass('is-valid').addClass('is-invalid');
    }

    if (isWaVerified) {
        $('#whatsapp_otp_container, #otp_whatsapp_div').hide();
        $('#no_whatsapp').removeClass('is-invalid').addClass('is-valid');
    } else {
        $('#whatsapp_otp_container, #otp_whatsapp_div').show();
        $('#no_whatsapp').removeClass('is-valid').addClass('is-invalid');
    }
}

function getUserProfile() {
    $.ajax({
        url: R.getProfile,
        method: 'GET',
        success: function (response) {
            if (response.success) {
                if (response.data) {
                    fillForm(response.data); // Panggil fungsi pengisi form

                }

            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: response.message,
                });
            }
        },
    });
}
/**
 * PERBAIKAN: Listener untuk input WhatsApp (Aturan No. 8)
 */
$('#no_whatsapp').on('input', function () {
    const $el = $(this);
    const originalValue = $el.data('original-value');
    const currentValue = $el.val();
    const isVerified = $el.data('verified');

    if (currentValue !== originalValue) {
        // Jika nomor berubah, tampilkan tombol OTP
        $('#whatsapp_otp_container, #otp_whatsapp_div').show();
        $el.removeClass('is-valid').addClass('is-invalid');
    } else {
        // Jika kembali ke nomor asli, kembalikan status
        if (isVerified) {
            $('#whatsapp_otp_container, #otp_whatsapp_div').hide();
            $el.removeClass('is-invalid').addClass('is-valid');
        } else {
            $('#whatsapp_otp_container, #otp_whatsapp_div').show();
            $el.removeClass('is-valid').addClass('is-invalid');
        }
    }
});

$(function () {
    getUserProfile();
});