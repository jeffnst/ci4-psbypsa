// frontend/js/dashboardMember.js
import $ from 'jquery';
import Swal from 'sweetalert2';
import './common/jquery-bs5-bridge.js';
import 'datatables.net-bs5';

window.$ = window.jQuery = $;

// konstanta

const SITE_URL = window.App?.SITE_URL || (window.SITE_URL ?? '/');
const tblMemberEvent = $('#memberEventTable');
const R = {
    memberEventList: `${SITE_URL}member/event/list`,
    memberEventJoin: `${SITE_URL}member/event/join`,
};

// cari kode event untuk ikutin event
$('#searchEvent').on('click', function () {
    const eventCode = $('#eventCode').val();
    tblMemberEvent.DataTable().ajax.url(R.memberEventList + '/' + eventCode).load();
});

// Helper badge status (simple)
function statusBadge(status) {
    const s = String(status || '').toLowerCase();
    const map = {
        completed: { cls: 'success', label: 'Completed' },
        active: { cls: 'primary', label: 'Active' },
        pending: { cls: 'warning', label: 'Pending' },
        failed: { cls: 'danger', label: 'Failed' },
        cancelled: { cls: 'secondary', label: 'Cancelled' }
    };
    const picked = map[s] || { cls: 'secondary', label: status || '-' };
    return `<span class="badge bg-${picked.cls}">${picked.label}</span>`;
}
// Helper: format simpel kolom Event
function renderEventSimple(rawHtml) {
    const str = String(rawHtml || '');
    const [titlePart, ...rest] = str.split('<br>');
    const strip = (h) => h.replace(/<\/?[^>]+>/g, '').trim();

    const title = strip(titlePart);
    const desc = strip(rest.join(' '));

    return `
    <div class="fw-bold text-truncate">${title}</div>
    ${desc ? `<div class="small text-muted text-truncate">${desc}</div>` : ''}
  `;
}


const tableEvent = tblMemberEvent.DataTable({
    processing: true,
    serverSide: true,
    searching: true,

    lengthChange: true,
    responsive: true,

    ajax: {
        url: R.memberEventList,
        type: 'POST',
        dataSrc: (json) => {

            return (json.data || []).map((row) => {
                const clone = [...row];
                // index kolom: [0]=#, [1]=Event, [2]=Waktu, [3]=Status, [4]=Aksi
                clone[1] = renderEventSimple(clone[1]);   // format kolom Event
                clone[3] = statusBadge(clone[3]);         // format kolom Status -> badge
                return clone;
            });
        }
    },
    "order": [],
    "columnDefs": [{
        "targets": [0, 1, 4], // Target kolom Checkbox, No, dan Aksi
        "orderable": false,   // Membuatnya tidak bisa diurutkan
    }],
});

tblMemberEvent.on('click', '.act-daftar , .act-edit', function () {
    const id = $(this).data('id');

    // cek event availability
    $.ajax({
        url: R.memberEventJoin + `/${id}`,
        type: 'GET',
        dataType: 'json',
        processData: false,
    }).done((res) => {

        if (res?.success) {
            // jika event ada dan bisa join redirect ke formulir
            console.log(res);
            window.location.href = res.data.redirect_url;
        } else {

            Swal.fire({ icon: 'error', title: 'Error', text: res?.message || 'Gagal mengambil data.' });
        }
    }).fail((xhr, res, err) => {

        Swal.fire({ icon: 'error', title: `Error ${xhr.status}`, text: xhr.responseJSON?.message || xhr.statusText });
    });



});

