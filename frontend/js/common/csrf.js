// /frontend/js/common/csrf.js
import $ from 'jquery';

/** ====== BACA/TULIS DI <meta> ====== */
export function getCsrfFromMeta() {
    const key = $('meta[name="csrf-key"]').attr('content');
    const hash = $('meta[name="csrf-token"]').attr('content');
    return { key, hash };
}
export function setCsrfToMeta({ key, hash }) {
    if (key && hash) {
        $('meta[name="csrf-key"]').attr('content', key);
        $('meta[name="csrf-token"]').attr('content', hash);
        // sinkronkan global (opsional)
        window.CSRF_KEY = key;
        window.CSRF_TOKEN = hash;
    }
}

/** ====== AMBIL CSRF (meta → fallback global) ====== */
export function getCsrf() {
    const { key, hash } = getCsrfFromMeta();
    if (key && hash) return { key, hash };
    if (window.CSRF_KEY && window.CSRF_TOKEN) {
        return { key: window.CSRF_KEY, hash: window.CSRF_TOKEN };
    }
    return { key: null, hash: null };
}

/** ====== UPDATE DARI RESPONSE JSON {csrf:{key,hash}} ====== */
export function updateCsrfFromResponse(res) {
    const csrf = res?.csrf;
    if (csrf?.key && csrf?.hash) setCsrfToMeta(csrf);
}

/** ====== INJEK KE FormData / payload ====== */
export function injectCsrfToFormData(fd) {
    const { key, hash } = getCsrf();
    if (key && hash && fd instanceof FormData && !fd.has(key)) {
        fd.append(key, hash);
    }
}
export function injectCsrfToPlainData(dataObjOrString) {
    const { key, hash } = getCsrf();
    if (!key || !hash) return dataObjOrString;

    // String query (application/x-www-form-urlencoded)
    if (typeof dataObjOrString === 'string') {
        const tokenPair = encodeURIComponent(key) + '=' + encodeURIComponent(hash);
        if (dataObjOrString.includes(`${encodeURIComponent(key)}=`)) return dataObjOrString;
        return dataObjOrString ? `${dataObjOrString}&${tokenPair}` : tokenPair;
    }

    // Object (akan di-serialize oleh jQuery)
    if ($.isPlainObject(dataObjOrString)) {
        if (!(key in dataObjOrString)) dataObjOrString[key] = hash;
        return dataObjOrString;
    }

    return dataObjOrString;
}

/** ====== GLOBAL HOOK UNTUK jQuery AJAX ======
 *  - sisipkan token ke semua POST/PUT/PATCH/DELETE
 *  - auto-update token dari response JSON
 */
export function setupGlobalAjaxCsrf() {
    // Sisipkan token sebelum kirim
    $(document).ajaxSend((e, jqXHR, options) => {
        const method = (options.type || options.method || 'GET').toUpperCase();
        if (!['POST', 'PUT', 'PATCH', 'DELETE'].includes(method)) return;

        // FormData?
        if (options.data instanceof FormData) {
            injectCsrfToFormData(options.data);
            return;
        }

        // Plain object / string
        options.data = injectCsrfToPlainData(options.data);
    });

    // Ambil token baru dari setiap response JSON yang menyertakan {csrf}
    $(document).ajaxSuccess((e, xhr) => {
        try {
            const res = xhr.responseJSON || JSON.parse(xhr.responseText || '{}');
            updateCsrfFromResponse(res);
        } catch (_) { }
    });
}

/** ====== HANDLER ERROR KHUSUS CSRF ======
 *  - kalau 403 "The action you requested is not allowed." → refresh token dan retry sekali
 */
let _isRefreshing = false;
let _queued = [];

async function refreshCsrfToken() {
    const SITE_URL = window.SITE_URL || '/';
    if (_isRefreshing) {
        // tunggu antrian selesai
        await new Promise((resolve) => _queued.push(resolve));
        return;
    }
    _isRefreshing = true;
    try {
        const res = await fetch(`${SITE_URL}csrf/refresh`, { credentials: 'same-origin' });
        const json = await res.json();
        if (json?.csrf?.key && json?.csrf?.hash) setCsrfToMeta(json.csrf);
    } finally {
        _isRefreshing = false;
        _queued.forEach((fn) => fn());
        _queued = [];
    }
}

export function setupAjaxCsrfErrorRetryOnce() {
    $(document).ajaxError(async (e, xhr, options, err) => {
        const msg = xhr?.responseJSON?.message || xhr?.responseText || '';
        const isCsrfError = xhr?.status === 403 && /action you requested is not allowed/i.test(msg);

        // Sudah pernah dicoba retry?
        const alreadyRetried = options.__csrfRetried === true;

        if (isCsrfError && !alreadyRetried) {
            await refreshCsrfToken();

            // tandai agar tidak retry berulang
            options.__csrfRetried = true;

            // Sisipkan token baru & ulangi request
            const method = (options.type || options.method || 'GET').toUpperCase();

            if (options.data instanceof FormData) {
                injectCsrfToFormData(options.data);
            } else {
                options.data = injectCsrfToPlainData(options.data);
            }

            $.ajax(options); // retry sekali
        }
    });
}

/** ====== WRAPPER FETCH JSON (opsional) ====== */
export async function postJSON(url, payload = {}) {
    const { key, hash } = getCsrf();
    const body = { ...payload };
    if (key && hash && !(key in body)) body[key] = hash;

    const res = await fetch(url, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' },
        body: JSON.stringify(body),
        credentials: 'same-origin'
    });

    const json = await res.json().catch(() => ({}));
    updateCsrfFromResponse(json); // auto-update bila tersedia

    if (!res.ok) {
        // Kalau 403 CSRF → refresh & retry sekali
        const msg = json?.message || '';
        const isCsrfError = res.status === 403 && /action you requested is not allowed/i.test(msg);
        if (isCsrfError && !payload.__csrfRetried) {
            await refreshCsrfToken();
            return postJSON(url, { ...payload, __csrfRetried: true });
        }
        const error = new Error(msg || `HTTP ${res.status}`);
        error.response = res;
        error.data = json;
        throw error;
    }

    return json;
}
