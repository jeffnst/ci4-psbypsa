// frontend/js/login.js
import './../../public/assets/js/owl.carousel/assets/owl.carousel.min.css';
import './../../public/assets/js/owl.carousel/assets/owl.theme.default.min.css';
import $ from 'jquery';
import Swal from 'sweetalert2';
import './common/jquery-bs5-bridge.js';
import 'datatables.net-bs5';
import './../../public/assets/js/owl.carousel/owl.carousel.min.js';

window.$ = window.jQuery = $;
const SITE_URL = window.App?.SITE_URL || (window.SITE_URL ?? '/');
const R = {
    pendaftaranHariIniList: `${SITE_URL}dashboard/admin/pendaftaran-hari-ini/list`,
    mainCard: `${SITE_URL}dashboard/admin/main-card`,
    jadwalEvent: `${SITE_URL}dashboard/admin/jadwal-event`,
    jadwalWawancaraList: `${SITE_URL}dashboard/admin/jadwal-wawancara-dashboard-psikolog/list`,
    pesertaWawancaraDetail: `${SITE_URL}dashboard/admin/data-peserta/detail`,
}
const tblPendaftaranHariIni = $('#tblPendaftaranHariIni');
const tbJadwalWawancara = $('#tblJadwalWawancara');

$('#timeline-carousel').owlCarousel({
    items: 1,
    loop: false,
    margin: 0,
    nav: true,
    navText: ["<i class='mdi mdi-chevron-left'></i>", "<i class='mdi mdi-chevron-right'></i>"],
    dots: false,
    responsive: {
        576: {
            items: 2
        },

        768: {
            items: 4
        },
    }
});
function topCardValue() {
    const totalEvent = $('#totalEvent');
    const totalMember = $('#totalMember');
    const totalClients = $('#totalClients');

    totalEvent.text(0);
    totalMember.text(0);
    totalClients.text(0);

    $.ajax({
        url: R.mainCard,
        type: 'GET',
        dataType: 'json',
        success: function (res) {
            totalEvent.text(res.data.total_event);
            totalMember.text(res.data.total_member);
            totalClients.text(res.data.total_client);
        }
    });
}

function jadwalEvent() {
    $.ajax({
        url: R.jadwalEvent, // Asumsi R.jadwalEvent sudah didefinisikan
        type: 'GET',
        dataType: 'json',
        success: function (res) {
            // 1. Target kontainer carousel
            const carouselContainer = $('#timeline-carousel');

            if (res.success) {
                // 2. Periksa apakah data ada
                if (res.data && res.data.length > 0 && res.data[0].length > 0) {

                    const events = res.data[0];

                    // 3. (PENTING) Hancurkan instance Owl Carousel sebelum menambah item baru
                    // Ini mencegah error "carousel is already initialized"
                    carouselContainer.trigger('destroy.owl.carousel');

                    // 4. Kosongkan kontainer dari item placeholder
                    carouselContainer.empty();

                    // 5. Dapatkan tanggal hari ini (untuk logika 'active' class)
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);

                    // 6. Loop setiap event dari data
                    $.each(events, function (index, event) {

                        // 7. Format tanggal (Contoh: "20 Oktober")
                        const startDate = new Date(event.start_event);
                        const day = startDate.getDate();
                        // 'id-ID' dan 'long' untuk format "Oktober", "November"
                        const month = startDate.toLocaleString('id-ID', { month: 'long' });
                        const formattedDate = `${day} ${month}`;

                        // 8. Cek apakah tanggal event sama dengan hari ini
                        const eventDateOnly = new Date(event.start_event);
                        eventDateOnly.setHours(0, 0, 0, 0);
                        const isToday = (eventDateOnly.getTime() === today.getTime());
                        let activeClass = isToday ? 'active' : '';

                        // 9. Buat elemen HTML baru untuk setiap event
                        const eventHtml = `
                            <div class="item event-list ${activeClass}">
                                <div>
                                    <div class="event-date">
                                        <div class="text-primary mb-1">${formattedDate}</div>
                                        <h6 class="mb-4">${event.nama_event}</h6>
                                    </div>
                                    <div class="event-down-icon">
                                        <i class="bx bx-down-arrow-circle h1 text-primary down-arrow-icon"></i>
                                    </div>
                                    <div class="mt-3 px-3">
                                        ${event.deskripsi_event} 
                                    </div>
                                </div>
                            </div>
                        `;

                        // 10. Tambahkan HTML event ke dalam container
                        carouselContainer.append(eventHtml);
                    });

                    // 11. (PENTING) Inisialisasi ulang Owl Carousel setelah semua item ditambahkan
                    carouselContainer.owlCarousel({
                        loop: false, // Atur true jika ingin loop
                        margin: 10,  // Jarak antar item
                        nav: true,   // Tampilkan navigasi (panah kiri/kanan)
                        responsive: {
                            0: {
                                items: 1 // 1 item di layar kecil
                            },
                            768: {
                                items: 3 // 3 item di tablet
                            },
                            1000: {
                                items: 5 // 5 item di desktop (sesuai kebutuhan)
                            }
                        }
                    });

                } else {
                    // Handle jika tidak ada data event
                    // carouselContainer.trigger('destroy.owl.carousel').empty();
                    carouselContainer.html('<div class="item event-list"><p class="text-muted text-center my-5">Tidak ada jadwal event saat ini.</p></div>');
                    console.log('Tidak ada jadwal event');
                }

            } else {
                // Handle jika res.success == false
                console.log(res.message);
                carouselContainer.trigger('destroy.owl.carousel').empty();
                carouselContainer.html(`<div class="item event-list"><p class="text-danger text-center my-5">Gagal memuat data: ${res.message}</p></div>`);
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            // Handle jika request AJAX gagal
            console.error("AJAX Error:", textStatus, errorThrown);
            const carouselContainer = $('#timeline-carousel');
            carouselContainer.trigger('destroy.owl.carousel').empty();
            carouselContainer.html('<div class="item event-list"><p class="text-danger text-center my-5">Terjadi kesalahan saat mengambil data.</p></div>');
        }
    });
}

function verticalJadwalEvent() {
    $.ajax({
        url: R.jadwalEvent, // Asumsi R.jadwalEvent sudah didefinisikan
        type: 'GET',
        dataType: 'json',
        success: function (res) {
            if (res.success) {
                // Target kontainer list event
                const timelineContainer = $('.cardJadwalEvent .verti-timeline');

                if (res.data && res.data.length > 0 && res.data[0].length > 0) {

                    const events = res.data[0];

                    // --- MODIFIKASI DIMULAI ---
                    // 1. Dapatkan tanggal hari ini dan set waktunya ke 00:00:00
                    //    agar bisa dibandingkan langsung dengan tanggal event.
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);
                    // --- MODIFIKASI SELESAI ---

                    // Kosongkan list placeholder
                    timelineContainer.empty();

                    // Loop setiap event dari data
                    $.each(events, function (index, event) {

                        // Format tanggal (Contoh: "20 Okt")
                        const startDate = new Date(event.start_event);
                        const day = startDate.getDate();
                        const month = startDate.toLocaleString('id-ID', { month: 'short' });
                        const formattedDate = `${day} ${month}`;

                        // --- MODIFIKASI DIMULAI ---
                        // 2. Dapatkan tanggal event dan set waktunya ke 00:00:00
                        const eventDateOnly = new Date(event.start_event);
                        eventDateOnly.setHours(0, 0, 0, 0);

                        // 3. Cek apakah tanggal event sama dengan hari ini
                        const isToday = (eventDateOnly.getTime() === today.getTime());

                        // 4. Tentukan kelas berdasarkan perbandingan tanggal
                        //    (Bukan lagi berdasarkan event.status_event)
                        let activeClass = isToday ? 'active' : '';
                        let iconClass = isToday
                            ? 'bx bxs-right-arrow-circle font-size-18 bx-fade-right'  // Kelas jika event hari ini
                            : 'bx bx-right-arrow-circle font-size-18';                 // Kelas standar
                        // --- MODIFIKASI SELESAI ---

                        // Buat elemen HTML baru untuk setiap event
                        const eventHtml = `
                            <li class="event-list ${activeClass}">
                                <div class="event-timeline-dot">
                                    <i class="${iconClass}"></i>
                                </div>
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <h5 class="font-size-14">${formattedDate} <i
                                                class="bx bx-right-arrow-alt font-size-16 text-primary align-middle ms-2"></i>
                                        </h5>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div>
                                            ${event.nama_event}
                                            ${event.deskripsi_event}
                                        </div>
                                    </div>
                                </div>
                            </li>
                        `;

                        // Tambahkan HTML event ke dalam container
                        timelineContainer.append(eventHtml);
                    });

                } else {
                    timelineContainer.html('<li class="event-list"><div class="d-flex"><div class="flex-grow-1">Tidak ada jadwal event saat ini.</div></div></li>');
                    console.log('Tidak ada jadwal event');
                }

            } else {
                console.log(res.message);
                $('.cardJadwalEvent .verti-timeline').html(`<li class="event-list"><div class="d-flex"><div class="flex-grow-1">Gagal memuat data: ${res.message}</div></div></li>`);
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            console.error("AJAX Error:", textStatus, errorThrown);
            $('.cardJadwalEvent .verti-timeline').html('<li class="event-list"><div class="d-flex"><div class="flex-grow-1">Terjadi kesalahan saat mengambil data.</div></div></li>');
        }
    });
}
// Jangan lupa panggil fungsinya saat dokumen siap (jika diperlukan)
// $(document).ready(function() {
//     jadwalEvent();
// });

$(function () {
    console.log('Page-specific dashboardAdmin.js loaded!');
    topCardValue();
    jadwalEvent();
    tableJadwalWawancara();
});

function tableJadwalWawancara() {
    if (tbJadwalWawancara.length) {
        tbJadwalWawancara.DataTable({
            processing: true,
            serverSide: true,
            searching: true,
            //ordering: true,
            lengthChange: true,
            responsive: true,

            ajax: {
                url: R.jadwalWawancaraList,
                type: 'POST',
                dataSrc: (json) => {

                    return json.data;
                }
            },
            "order": [],
            "columnDefs": [{
                "targets": [0, 1], // Target kolom Checkbox, No, dan Aksi
                "orderable": false,   // Membuatnya tidak bisa diurutkan
            }],
        });
    }
}

tbJadwalWawancara.on('click', '.act-view', function () {
    const id = $(this).data('id');
    window.location.href = R.pesertaWawancaraDetail + `/${id}`;
});

const tablePendaftaranHariIni = tblPendaftaranHariIni.DataTable({
    processing: true,
    serverSide: true,
    searching: true,
    //ordering: true,
    lengthChange: true,
    responsive: true,

    ajax: {
        url: R.pendaftaranHariIniList,
        type: 'POST',
        dataSrc: (json) => {

            return json.data;
        }
    },
    "order": [],
    "columnDefs": [{
        "targets": [0, 1], // Target kolom Checkbox, No, dan Aksi
        "orderable": false,   // Membuatnya tidak bisa diurutkan
    }],
});