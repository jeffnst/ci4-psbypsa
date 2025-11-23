
// Import CSS global

import '../css/adminlogin.css';

import $ from 'jquery';

import 'bootstrap/dist/js/bootstrap.bundle.min.js';


import Swal from 'sweetalert2';




$.ajaxSetup({
  beforeSend: function (xhr, settings) {
    const m = (settings.type || "GET").toUpperCase();
    const needsBody = ["POST", "PUT", "PATCH", "DELETE"].includes(m);
    const { key, hash } = window.APP.csrf || {};
    if (!key || !hash) return;

    if (needsBody) {
      if (settings.data instanceof FormData) {
        settings.data.append(key, hash);
      } else if (typeof settings.data === "string") {
        settings.data += (settings.data ? "&" : "") + encodeURIComponent(key) + "=" + encodeURIComponent(hash);
      } else {
        settings.data = Object.assign({ [key]: hash }, settings.data || {});
      }
    } else {
      // opsional untuk GET
      xhr.setRequestHeader("X-CSRF-TOKEN", hash);
    }
  },
  complete: function (xhr) {
    // refresh token jika server mengembalikan yang baru
    try {
      const ct = xhr.getResponseHeader("Content-Type") || "";
      if (ct.includes("application/json")) {
        const body = JSON.parse(xhr.responseText || "{}");
        if (body && body.csrf && body.csrf.hash) {
          window.APP.csrf.key = body.csrf.token || window.APP.csrf.key;
          window.APP.csrf.hash = body.csrf.hash;
        }
      }
      const newHash = xhr.getResponseHeader("X-CSRF-TOKEN");
      if (newHash) window.APP.csrf.hash = newHash;
    } catch (_) { }
  },
});
// Pindahkan semua kode AJAX login Anda ke sini




(function () {
  "use strict";

  // Validasi email
  function validateEmail(email) {
    var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    return emailPattern.test(email);
  }

  // Validasi password
  function validatePassword(password) {
    return password.length >= 6; // Password harus memiliki minimal 6 karakter
  }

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


  function clearErrors($form) {
    /*  $form.find(".is-invalid").removeClass("is-invalid");
     $form.find(".invalid-feedback.__auto").remove(); // hanya yang dibuat otomatis
     const $alert = $("#alertAdmin"); */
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
    /* if ($input.length === 0) return;
    // $input.addClass("is-invalid");

    // Jika belum ada feedback di bawah input, buat otomatis
    let $fb = $input.siblings(".invalid-feedback");
    if ($fb.length === 0) {
      $fb = $('<div class="invalid-feedback __auto"></div>');
      // Letakkan tepat setelah input (Bootstrap 5 friendly)
      $input.after($fb);
    }
    $fb.text(message); */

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

  function sweetSuccess(title, text) {
    Swal.fire({
      icon: "success",
      title: title || "Berhasil",
      text: text || "Anda berhasil masuk.",
      timer: 1400,
      showConfirmButton: false,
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

  $(function () {
    const $form = $("#loginForm");
    if ($form.length === 0) return; // tidak ditemukan form, abaikan

    const actionUrl = $form.attr("action");
    const $submitBtn = $form.find('[id="btnLogin"]');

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

      var formdata = new FormData($('#loginForm')[0]);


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
            const to = res.redirect || "/admin/dashboard";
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
          const newToken = xhrGetHeader(this, "X-CSRF-TOKEN");
          if (newToken) {
            const $csrf = $form.find('input[type="hidden"][name*="csrf"]');
            if ($csrf.length) $csrf.val(newToken);
          }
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
  });

  // Helper ambil header dari jqXHR di complete()
  function xhrGetHeader(ajaxCtx, headerName) {
    try {
      // jQuery menaruh jqXHR di 'jqXHR' saat complete dipanggil dengan context 'this'
      const jqXHR = ajaxCtx && ajaxCtx.jqXHR ? ajaxCtx.jqXHR : null;
      return jqXHR ? jqXHR.getResponseHeader(headerName) : null;
    } catch (_) {
      return null;
    }
  }
})();
