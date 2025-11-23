
// Import CSS global
const { BASE_URL, SITE_URL, CSRF_KEY, CSRF_TOKEN } = window.App || {};

import '../css/loginMember.css'; // Contoh file CSS custom Anda
// Import JS global
import $ from 'jquery';
import 'bootstrap'; // Ini akan mengimpor bootstrap.bundle.min.js


import Swal from 'sweetalert2';

$(function () {


  function switchTab(tab) {
    $('.tab-button').removeClass('active');
    $('.tab-button[data-tab="' + tab + '"]').addClass('active');
    $('.form-container').removeClass('active');
    $('#' + tab + '-form').addClass('active');
  }
  $(document).on('click', '.tab-button', function () { switchTab($(this).data('tab')); });
  $(document).on('click', '.password-toggle', function (e) {


    const targetId = $(this).data('target'); // "registerPassword"
    if (!targetId) return;

    const $input = $('#' + targetId);        // jQuery object
    console.log($input)
    if (!$input.length) return;

    const $icon = $(this).find('i');

    $input.attr('type') == 'password' ? $input.attr('type', 'text') : $input.attr('type', 'password');

    // toggle icon
    if ($icon.length) {
      $icon.toggleClass('fa-eye fa-eye-slash');
    }
  });


  function withCSRF(data) { data[typeof CSRF_KEY !== 'undefined' ? CSRF_KEY : 'csrf_test_name'] = typeof CSRF_TOKEN !== 'undefined' ? CSRF_TOKEN : ''; return data; }





  function clearErrors($form) {

    const $loginError = $("#loginError");
    if ($loginError.length) $loginError.addClass("d-none").text("");
    //if ($alert.length) $alert.addClass("d-none").text("");
  }

  function showFieldError($form, field, message) {
    const $input = $form.find(`[name="${field}"]`);
    const $loginError = $("#loginError");
    if ($loginError.length) {
      $loginError.removeClass("d-none").text(message);
    }


  }

  function showTopError(message) {
    const $alert = $("#alertAdmin");
    if ($alert.length) {
      $alert.removeClass("d-none").text(message || "Terjadi kesalahan.");
    }
  }

  function sweetError(title, text) {
    Swal.fire({
      icon: "error",
      title: title || "Gagal",
      text: text || "Terjadi kesalahan saat masuk.",
      confirmButtonText: "OK",
    });
  }

  function sweetSuccess(title, text, timer = 1400) {
    Swal.fire({
      icon: "success",
      title: title || "Berhasil",
      text: text || "Anda berhasil masuk.",
      timer: timer,
      showConfirmButton: false,
    });
  }

  function sweetWarning(title, text) {
    Swal.fire({
      icon: "warning",
      title: title || "Peringatan",
      text: text || "Anda belum login.",
      confirmButtonText: "OK",
    });
  }

  function setLoading($btn, loading) {
    if (!$btn || !$btn.length) return;
    if (loading) {
      $btn.data("orig-text", $btn.html());
      $btn.prop("disabled", true).html(
        '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...'
      );
    } else {
      $btn.prop("disabled", false).html($btn.data("orig-text") || "Masuk");
    }
  }

  const $form = $("#loginForm");
  if ($form.length === 0) return; // tidak ditemukan form, abaikan

  const actionUrl = $form.attr("action");
  const $submitBtn = $form.find('[id="loginBtn"]');

  // Bersihkan error saat user mengetik
  $form.on("input change", 'input[name], select[name], textarea[name]', function () {
    // $(this).removeClass("is-invalid");
    // $(this).siblings(".invalid-feedback.__auto").remove();
    const $loginError = $("#loginError");
    if ($loginError.length) $loginError.addClass("d-none").text("");
  });

  // Submit via AJAX
  $submitBtn.on("click", function (e) {
    e.preventDefault();
    clearErrors($form);

    /* const payload = $form.serializeArray().reduce((acc, cur) => {
      acc[cur.name] = cur.value;
      return acc;
    }, {}); */

    let formdata = new FormData($('#loginForm')[0]);


    console.log("Payload:", formdata); // Debug: lihat payload

    setLoading($submitBtn, true);

    $.ajax({
      url: actionUrl,
      type: "POST",
      data: formdata,
      dataType: "json",
      cache: false,
      contentType: false,
      processData: false,

      success: function (res) {
        // Ekspektasi respon: { code:200, redirect:"/admin/dashboard", message:"Login OK" }
        if (res && +res.code === 200) {
          sweetSuccess("Login Berhasil", res.message || "Mengalihkan...");
          const to = res.redirect || "/member/dashboard";
          // sedikit delay agar user melihat sukses
          setTimeout(() => (window.location.href = to), 600);
        } else {
          sweetError("Gagal Masuk", (res && res.message) || "Periksa kembali kredensial Anda.");
          showTopError((res && res.message) || "Gagal masuk.");
          // Jika ada detail errors (validasi), tampilkan per field
          if (res && res.errors) {
            Object.entries(res.errors).forEach(([field, msg]) => showFieldError($form, field, msg));
          }
        }
      },
      error: function (xhr) {
        let msg = "Terjadi kesalahan pada server.";
        let errors = null;

        try {
          const r = JSON.parse(xhr.responseText);
          if (r.message) msg = r.message;
          if (r.errors) errors = r.errors;
        } catch (e) {
          // abaikan parse error
        }

        sweetError("Gagal Masuk", msg);
        showTopError(msg);

        if (errors) {
          Object.entries(errors).forEach(([field, message]) => showFieldError($form, field, message));
        } else {
          // map umum 401/422
          if (xhr.status === 401) {
            showFieldError($form, "email", "Email atau password salah.");
            showFieldError($form, "password", "Email atau password salah.");
          } else if (xhr.status === 422) {
            showFieldError($form, "email", "Email tidak valid atau kosong.");
            showFieldError($form, "password", "Password minimal beberapa karakter.");
          }
        }
      },
      complete: function () {
        setLoading($submitBtn, false);
        // Refresh CSRF dari header jika disediakan oleh backend (opsional)

      },
    });
  });

  // Submit dengan Enter di mana pun dalam form
  $form.on("keypress", function (e) {
    if (e.key === "Enter") {
      e.preventDefault();
      $submitBtn.trigger("click");
    }
  });



  $('#registerBtn').on('click', function (e) {
    e.preventDefault();
    const $formRegister = $("#registerForm");
    if ($formRegister.length === 0) return;
    const actionUrl = $formRegister.attr("action");
    const $submitBtn = $formRegister.find('[id="registerBtn"]');
    // Reset error state
    $formRegister.find('.is-error').removeClass('is-error');
    $formRegister.find('.error-feedback').remove();

    let formdata = new FormData($('#registerForm')[0]);

    //setLoading($submitBtn, true);

    $.ajax({
      url: actionUrl,
      type: "POST",
      data: formdata,
      dataType: "json",
      cache: false,
      contentType: false,
      processData: false
    }).done((res, textStatus, jqXHR) => {
      if (res && jqXHR.status === 201) {
        sweetSuccess("Registrasi Berhasil", res.message || "Silahkan Login.", 0);
      }

    }).fail((jqXHR, textStatus, errorThrown) => {
      console.log("Error: " + errorThrown);
      let res = {};
      try { res = jqXHR.responseJSON || JSON.parse(jqXHR.responseText || '{}'); } catch (_) { }

      // Contoh branch umum:
      if (textStatus === 'timeout') {
        // server lambat / jaringan
        sweetError("Gagal Registrasi", "Koneksi timeout, silakan coba lagi.");
        return;
      }
      if (textStatus === 'abort') {
        // request dibatalkan; bisa diabaikan
        return;
      }

      // HTTP errors (4xx/5xx) akan masuk sini juga
      const status = jqXHR.status;

      if (status == 422) {
        if (res.errors) {

          $('.error-feedback').remove();
          $('.form-control').removeClass('is-error');

          Object.entries(res.errors).forEach(([field, msg]) => {
            const $input = $formRegister.find(`[name="${field}"]`);
            const $inputWrapper = $input.closest('.input-wrapper');

            $input.addClass('is-error');
            // Tempatkan pesan error setelah div .input-wrapper
            if ($inputWrapper.length) {
              $inputWrapper.after(`<span class="error-feedback">${msg}</span>`);
            } else {
              // Fallback jika tidak ada .input-wrapper (misalnya checkbox)
              $input.after(`<span class="error-feedback">${msg}</span>`);
            }
          });
          Swal.fire({ icon: 'warning', title: res.title || 'Validasi gagal', text: res.message || 'Periksa input Anda.' });
        }

      } else if (status == 500) {
        // internal server error

      } else if (status == 0) {
        // kemungkinan CORS/network/SSL
        sweetError("Gagal Registrasi", "Koneksi bermasalah, silakan coba lagi.");
      } else {
        // fallback
        //alert(res.message || errorThrown || 'Terjadi kesalahan.');
        sweetError("Gagal Registrasi", res.message || errorThrown || 'Terjadi kesalahan.');
      }
    }).always((jqXHR, textStatus) => {
      //setLoading($submitBtn, false);
    });









  });



  $('#forgotPasswordLink').on('click', function (e) { e.preventDefault(); alert('Fitur reset password akan ditambahkan.'); });
  $('#googleLoginBtn,#googleRegisterBtn').on('click', function () { alert('Integrasi Google OAuth akan ditambahkan.'); });

});