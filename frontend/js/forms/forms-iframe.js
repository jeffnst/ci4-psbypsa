// ENTRY dokumen iframe
import $ from 'jquery';
import 'bootstrap/dist/js/bootstrap.bundle';
import 'bootstrap/dist/css/bootstrap.min.css';
import '../../css/forms/base.css';

import FormsRuntime from './runtime';

// expose agar plugin mudah akses
window.$ = window.jQuery = $;
window.FormsRuntime = FormsRuntime;

// Baca template key dari <body data-form-template="formBiodata1">
const tpl = document.body?.dataset?.formTemplate;

// Peta dynamic import per template
const modules = {
  formBiodata1: () => import('./templates/formBiodata1.js'),
  formBiodata3: () => import('./templates/formBiodata3.js'),
};

// Muat plugin jika ada
(async () => {
  if (tpl && modules[tpl]) {
    await modules[tpl]();
  }
  // Boot runtime (init umum + jalankan plugin aktif bila ter-register)
  FormsRuntime.boot(tpl, { preview: document.body?.dataset?.preview === '1' });
})();
