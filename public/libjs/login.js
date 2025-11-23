$(document).ready(function () {
    $('#loginForm').on('submit', function (e) {
        e.preventDefault(); // Mencegah form dikirim secara default

        var username = $('#username').val();
        var password = $('#password').val();
        var button = $('#loginButton');
        var originalButtonText = button.html();

        $.ajax({
            url: '/api/login', // Endpoint API
            type: 'POST',
            dataType: 'json',
            data: {
                username: username,
                password: password
            },
            beforeSend: function () {
                button.html('Memproses...').prop('disabled', true);
            },
            success: function (response) {
                if (response.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = response.redirect;
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: response.message
                    });
                }
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Tidak dapat terhubung ke server.'
                });
            },
            complete: function () {
                button.html(originalButtonText).prop('disabled', false);
            }
        });
    });
});