// frontend/js/login.js
import $ from 'jquery';
import Swal from 'sweetalert2';

console.log('Page-specific login.js loaded!');

// Pindahkan semua kode AJAX login Anda ke sini
$(document).ready(function () {

    // Validasi email
    function validateEmail(email) {
        var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        return emailPattern.test(email);
    }

    // Validasi password
    function validatePassword(password) {
        return password.length >= 6; // Password harus memiliki minimal 6 karakter
    }

    // Ketika form login disubmit
    $('#login-form').submit(function (e) {
        e.preventDefault(); // Mencegah form submit default

        var email = $('#email').val();
        var password = $('#password').val();

        // Validasi email
        if (!validateEmail(email)) {
            $('#error-message').text('Format email tidak valid.');
            return;
        }

        // Validasi password
        if (!validatePassword(password)) {
            $('#error-message').text('Password minimal 6 karakter.');
            return;
        }

        // Menyembunyikan pesan error jika validasi sukses
        $('#error-message').text('');

        // Proses login melalui Ajax
        $.ajax({
            url: BASE_URL + 'api/login',
            type: 'POST',
            dataType: 'json',
            data: {
                email: email,
                password: password
            },
            success: function (response) {
                if (response.status == 'success') {
                    window.location.href = '<?= base_url(' / ') ?>'; // Redirect setelah login berhasil
                } else {
                    $('#error-message').text(response.message);
                }
            },
            error: function () {
                $('#error-message').text('Terjadi kesalahan, coba lagi.');
            }
        });
    });
});
