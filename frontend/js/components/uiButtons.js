// frontend/js/components/uiButtons.js
// Versi: 1.1 (CI4 Siskolog)
// Fitur: Reload, Tambah, Hapus Masal, Import/Export Excel, Export PDF, Action View/Edit/Delete

import $ from 'jquery';
import Swal from 'sweetalert2';
const { BASE_URL, SITE_URL, CSRF_KEY, CSRF_TOKEN } = window.App || {};
const UI_NS = 'ui';

let _bound = false;
const join = (base, path) =>
  `${String(base).replace(/\/+$/, '')}/${String(path || '').replace(/^\/+/, '')}`;

/** Ambil CSRF dari variabel global atau <meta> */
function getCSRF() {
  // Mendukung dua pola: variabel global & meta tag
  const key =
    (typeof window !== 'undefined' && window.CSRF_KEY) ||
    $('meta[name="csrf-key"]').attr('content') ||
    'csrf_token';

  const token =
    (typeof window !== 'undefined' && window.CSRF_TOKEN) ||
    $('meta[name="csrf-token"]').attr('content') ||
    '';

  return { key, token };
}

/** Cari konteks tombol: label, scope, selector table, jQuery table */
/* function getContext($btn) {
  const $toolbar = $btn.closest('.ui-toolbar');
  const label = $btn.data('label') ?? $toolbar.data('label') ?? '';
  const scope = $btn.data('scope') ?? $toolbar.data('scope') ?? '';
  const tableSel = $btn.data('table') ?? $toolbar.data('table') ?? '';
  const $table = tableSel ? $(String(tableSel)) : $btn.closest('section, .card, .table-wrap').find('table').first();
  return { label, scope, tableSel, $table };
} */

/** Trigger event generic dan namespaced */
function emit(eventName, payload) {
  $(document).trigger(`${UI_NS}:${eventName}`, payload);
  if (payload?.scope) $(document).trigger(`${UI_NS}:${eventName}:${payload.scope}`, payload);
}

/** Reload DataTables jika ada; fallback: emit event */
function reloadTable(ctx) {
  const { $table } = ctx;
  if ($table && $table.length && $.fn.DataTable) {
    try {
      const api = $table.DataTable();
      api.ajax ? api.ajax.reload(null, false) : api.draw(false);
      return true;
    } catch (e) {
      // bukan instance DataTable
    }
  }
  emit('reloadRequested', ctx);
  return false;
}

/** Ambil daftar ID terpilih dari checkbox dalam table */
/* function getSelectedIds(ctx) {
  const { $table } = ctx;
  const ids = [];
  if ($table && $table.length) {
    // Ambil dari checkbox standar
    $table.find('tbody input.row-check[type="checkbox"]:checked').each(function () {
      const $cb = $(this);
      // Urutan prioritas: data-id, value, data-uuid
      const id = $cb.data('id') ?? $cb.val() ?? $cb.data('uuid');
      if (id !== undefined && id !== null && id !== '') ids.push(String(id));
    });

    // Jika tak ada checkbox, coba cek atribut pada TR aktif (opsional)
    if (ids.length === 0) {
      $table.find('tbody tr.selected, tbody tr.table-active').each(function () {
        const $tr = $(this);
        const id = $tr.data('id') ?? $tr.attr('data-id') ?? null;
        if (id) ids.push(String(id));
      });
    }
  }
  return ids;
} */

/** Cari nilai data-id di tombol Action (bisa data-id / data-uuid / custom) */
function getRowIdFromBtn($btn) {
  const dataset = $btn.data();
  // Cari kunci paling umum lebih dulu
  if (dataset.id !== undefined) return dataset.id;
  if (dataset.uuid !== undefined) return dataset.uuid;

  // Kalau helper mengirim idField custom (mis. data-user_id), ambil kunci pertama
  const keys = Object.keys(dataset);
  if (keys.length) return dataset[keys[0]];

  // Fallback cari ke TR
  const $tr = $btn.closest('tr');
  const trId = $tr.data('id') ?? $tr.attr('data-id');
  return trId ?? null;
}

// Cari <table> terdekat dari tombol/elemen mana pun
function findNearestTableId($from) {
  const $table = $from.closest('table');
  return $table.length ? $table.attr('id') : null;
}

// Cari toolbar pasangan berdasarkan id tabel
function findToolbarForTableId(tableId) {
  if (!tableId) return $();
  // 1) Langsung match by data-table
  let $tb = $(`.ui-toolbar[data-table="${tableId}"]`).first();
  if ($tb.length) return $tb;
  // 2) Cek di area yang sama (mis. container/card yang sama)
  const $table = $(`#${tableId}`);
  $tb = $table.closest('.card, .container, .row, body').find(`.ui-toolbar[data-table="${tableId}"]`).first();
  if ($tb.length) return $tb;
  // 3) Fallback: toolbar pertama di halaman (kurang ideal, tapi aman)
  return $('.ui-toolbar').first();
}



function getContext($el) {
  const $toolbar = $el.closest('.ui-toolbar').length ? $el.closest('.ui-toolbar')
    : findToolbarForTableId(findNearestTableId($el));
  const tableId = $toolbar.data('table'); // contoh: "daftarEventTable"
  const tableSel = tableId ? `#${tableId}` : undefined;
  const scope = $toolbar.data('scope');
  return { $toolbar, tableId, tableSel, scope };
}

function getSelectedIds(ctx) {
  const $table = $(ctx.tableSel || `#${ctx.tableId}`);
  const ids = [];
  $table.find('tbody input.row-check:checked').each(function () {
    const v = $(this).data('id') ?? $(this).val();
    if (v !== undefined && v !== null && String(v) !== '') ids.push(v);
  });
  return ids;
}

// Ambil URL delete-one dari toolbar pasangan
function getDeleteOneUrlFromBtn($btn) {
  const tableId = findNearestTableId($btn);
  const $toolbar = findToolbarForTableId(tableId);
  const raw = $toolbar.data('deleteOneUrl') ?? $toolbar.data('delete-one-url');
  if (!raw) return null;
  return join(window.SITE_URL || '/', raw);
}

/** (Opsional) Upload file import (jika toolbar siapkan data-import-url) */
async function handleImportViaAjax(ctx, file) {
  const url = ctx.importUrl;
  if (!url || !file) return emit('importExcel', ctx);

  const { key, token } = getCSRF();
  const fd = new FormData();
  fd.append('file', file);
  if (token) fd.append(key, token);

  const res = await fetch(url, {
    method: 'POST',
    body: fd,
    headers: {
      // Jangan set Content-Type agar browser mengatur boundary FormData
    }
  });

  if (!res.ok) {
    emit('importExcel:error', { ...ctx, status: res.status });
    throw new Error('Import failed');
  }
  const json = await res.json().catch(() => ({}));
  emit('importExcel:done', { ...ctx, response: json });
  return json;
}

/** Inisialisasi binding tombol UI */
export function initUiButtons(container = document) {
  if (_bound) return; // idempotent
  _bound = true;

  const $root = $(container);

  // ======= HEAD TOOLBAR BUTTONS =======

  /*   const delUrl      = join(SITE_URL, $toolbar.data('deleteUrl')      || $toolbar.data('delete-url'));
const delOneUrl   = join(SITE_URL, $toolbar.data('deleteOneUrl')   || $toolbar.data('delete-one-url'));
const importUrl   = join(SITE_URL, $toolbar.data('importUrl')      || $toolbar.data('import-url'));
const exportUrl   = join(SITE_URL, $toolbar.data('exportUrl')      || $toolbar.data('export-url'));
const exportPdfUrl= join(SITE_URL, $toolbar.data('pdfUrl')         || $toolbar.data('pdf-url')); */

  // Reload
  $root.on('click', '.ReloadBtn', function () {
    const ctx = getContext($(this));
    emit('reload', ctx);
    reloadTable(ctx);
  });

  // Add
  $root.on('click', '.AddBtn', function () {
    const ctx = getContext($(this));
    emit('add', ctx);
  });

  // Bulk Delete (konfirmasi + emit)
  $root.on('click', '.BulkDeleteBtn', async function () {
    const ctx = getContext($(this));
    const ids = getSelectedIds(ctx);

    if (!ids.length) {
      await Swal.fire({ icon: 'info', title: 'Tidak ada data terpilih', text: 'Silakan centang baris yang ingin dihapus.' });
      return;
    }

    const res = await Swal.fire({
      icon: 'warning',
      title: 'Hapus massal?',
      html: `Anda akan menghapus <b>${ids.length}</b> data. Tindakan ini tidak bisa dibatalkan.`,
      showCancelButton: true,
      confirmButtonText: 'Ya, hapus!',
      cancelButtonText: 'Batal',
    });
    if (!res.isConfirmed) return;

    emit('bulkdelete', { ...ctx, ids });

    // Jika ingin default AJAX hapus massal, sediakan data-delete-url di toolbar
    const $toolbar = $(this).closest('.ui-toolbar');
    const url = join(SITE_URL, $toolbar.data('deleteUrl') || $toolbar.data('delete-url'));
    if (url) {
      try {
        const { key, token } = getCSRF();
        const resp = await fetch(url, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ ids, ...(token ? { [key]: token } : {}) }),
        });
        if (!resp.ok) throw new Error(`HTTP ${resp.status}`);
        const json = await resp.json().catch(() => ({}));
        emit('bulkdelete:done', { ...ctx, ids, response: json });
        reloadTable(ctx);
        await Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Data terpilih telah dihapus.' });
      } catch (err) {
        emit('bulkdelete:error', { ...ctx, ids, error: String(err) });
        await Swal.fire({ icon: 'error', title: 'Gagal menghapus', text: 'Silakan coba lagi atau cek koneksi.' });
      }
    }
  });

  // Excel Import (via event atau auto upload jika ada data-import-url)
  $root.on('click', '.ImportexcelBtn', async function () {
    const $btn = $(this);
    const ctx = getContext($btn);
    const $toolbar = $btn.closest('.ui-toolbar');
    ctx.importUrl = join(SITE_URL, $toolbar.data('importUrl') || $toolbar.data('import-url'));
    //console.log(ctx.importUrl);
    //console.log($toolbar.data('importUrl'));
    //console.log($toolbar.data('import-url'));
    
    // Jika tidak ada URL, hanya emit event supaya ditangani di luar.
    if (!$toolbar.data('importUrl') || !$toolbar.data('import-url')) return emit('importExcel', ctx);

    // Auto prompt pilih file
    const $input = $('<input type="file" accept=".xls,.xlsx,.csv" style="display:none">');
    $('body').append($input);
    $input.on('change', async () => {
      const file = $input[0].files?.[0];
      $input.remove();
      if (!file) return;

      try {
        Swal.fire({ title: 'Mengunggah...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
        await handleImportViaAjax(ctx, file);
        Swal.close();
        await Swal.fire({ icon: 'success', title: 'Import selesai' });
        reloadTable(ctx);
      } catch (err) {
        Swal.close();
        await Swal.fire({ icon: 'error', title: 'Import gagal', text: String(err) });
      }
    });
    $input.trigger('click');
  });

  // Excel Export
  $root.on('click', '.ExportexcelBtn', function () {
    const $btn = $(this);
    const ctx = getContext($btn);
    const $toolbar = $btn.closest('.ui-toolbar');
    const url = join(SITE_URL, $toolbar.data('exportUrl') || $toolbar.data('export-url'));

    emit('exportExcel', ctx);

    if (url) {
      // Boleh kirimkan query dari filter aktif (opsional)
      const q = $toolbar.data('exportQuery') || $toolbar.data('export-query');
      const href = q ? `${url}?${String(q)}` : url;
      window.open(href, '_blank');
    }
  });

  // PDF Export
  $root.on('click', '.ExportpdfBtn', function () {
    const $btn = $(this);
    const ctx = getContext($btn);
    const $toolbar = $btn.closest('.ui-toolbar');
    const url = join(SITE_URL, $toolbar.data('pdfUrl') || $toolbar.data('pdf-url'));

    emit('exportPdf', ctx);

    if (url) {
      const q = $toolbar.data('pdfQuery') || $toolbar.data('pdf-query');
      const href = q ? `${url}?${String(q)}` : url;
      window.open(href, '_blank');
    }
  });

  // ======= ROW ACTION BUTTONS =======

  // View
  $root.on('click', '.ActViewBtn', function () {
    const $btn = $(this);
    const ctx = getContext($btn);
    const id = getRowIdFromBtn($btn);
    emit('view', { ...ctx, id });
  });

  // Edit
  $root.on('click', '.ActEditBtn', function () {
    const $btn = $(this);
    const ctx = getContext($btn);
    const id = getRowIdFromBtn($btn);
    emit('edit', { ...ctx, id });
  });

  // Delete (single)
  $root.on('click', '.ActDeleteBtn', async function () {
    const $btn = $(this);
    const id = $btn.data('id'); // atau data-uuid sesuai ui_action_btns
    if (id == null) return;

    const res = await Swal.fire({ icon: 'warning', title: 'Hapus data ini?', showCancelButton: true, confirmButtonText: 'Ya, hapus', cancelButtonText: 'Batal' });
    if (!res.isConfirmed) return;

    const url = getDeleteOneUrlFromBtn($btn);
    if (!url) {
      console.warn('delete-one-url tidak ditemukan untuk table', findNearestTableId($btn));
      return Swal.fire({ icon: 'error', title: 'URL hapus tidak ditemukan' });
    }

    try {
      // kirim POST (dev policy)
      const { key, token } = getCSRF?.() || {};
      const resp = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id, ...(token ? { [key]: token } : {}) }),
      });
      if (!resp.ok) throw new Error(`HTTP ${resp.status}`);
      const json = await resp.json().catch(() => ({}));
      // reload datatable yg sama
      const tableId = findNearestTableId($btn);
      $(`#${tableId}`).DataTable().ajax.reload(null, false);
      await Swal.fire({ icon: 'success', title: json?.message || 'Berhasil dihapus' });
    } catch (e) {
      await Swal.fire({ icon: 'error', title: 'Gagal menghapus', text: String(e) });
    }
  });

}

// ======= OPSIONAL: registrasi otomatis bila modul di-load sebagai <script> biasa =======
if (typeof window !== 'undefined') {
  window.UIButtons ??= { init: initUiButtons };
}
