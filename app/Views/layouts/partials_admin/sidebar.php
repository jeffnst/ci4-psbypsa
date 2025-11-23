<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title" key="t-menu">Menu</li>

                <li>
                    <a href="<?= site_url('dashboard/admin'); ?>" class="waves-effect">
                        <i class="bx bx-home-circle"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="menu-title">Master Data</li>


                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="bx bx-customize"></i>
                        <span>Konfigurasi</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="<?= site_url('konfigurasi/jenisform'); ?>">Jenis Form</a></li>
                        <li><a href="<?= site_url('konfigurasi/jenis-tes'); ?>">Jenis Test</a></li>
                        <li><a href="<?= site_url('konfigurasi/third-party'); ?>">Third Party</a></li>
                        <li><a href="<?= site_url('konfigurasi/pengaturan-situs'); ?>">Pengaturan Situs</a></li>

                    </ul>
                </li>
                <li>
                    <a href="<?= site_url('faq'); ?>" class="waves-effect">
                        <i class='bx bx-help-circle'></i>
                        <span>Faq</span>
                    </a>
                </li>

                <li class="menu-title">Operation</li>
                <li>
                    <a href="<?= site_url('appointment'); ?>" class="waves-effect">
                        <i class='bx bx-timer'></i>
                        <span>Appointment</span>
                    </a>
                </li>


                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="bx bx-hive"></i>
                        <span>Data Event</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="<?= site_url('events/daftar-event'); ?>">Daftar Event</a></li>
                        <li><a href="<?= site_url('events/data-peserta'); ?>">Data Peserta</a></li>
                        <li><a href="<?= site_url('events/data-psikolog'); ?>">Data Psikolog</a></li>
                        <li><a href="<?= site_url('events/laporan-hasil'); ?>">Laporan Hasil</a></li>

                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="bx bx-layer"></i>
                        <span>Data Tes CBT </span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="<?= site_url('datatest/daftar-test'); ?>">Daftar Tes</a></li>
                        <li><a href="<?= site_url('datatest/nilai-test'); ?>">Nilai Tes</a></li>

                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect"><i class="bx bx-conversation"></i> <span>Pesan</span></a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="<?= site_url('pesan/email'); ?>">Email</a></li>
                        <li><a href="<?= site_url('pesan/ticketing'); ?>">Ticketing</a></li>

                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="bx bx-task"></i>
                        <span>Laporan</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="<?= site_url('laporan/pendaftar'); ?>">Laporan Pendaftar</a></li>
                        <li><a href="<?= site_url('laporan/hasiltes'); ?>">Laporan Hasil Tes</a></li>
                        <li><a href="<?= site_url('laporan/pembayaran'); ?>">Laporan Pembayaran</a></li>

                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="bx bx-time"></i>
                        <span>Log Aplikasi</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="<?= site_url('log/user'); ?>">Log Aktifitas Petugas</a></li>
                        <li><a href="<?= site_url('log/wa'); ?>">Log Pesan Whatsapp</a></li>
                    </ul>
                </li>

                <li class="menu-title">Akun Pengguna</li>


                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="bx bx-user-check"></i>
                        <span>Akun </span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="<?= site_url('account/user'); ?>">Akun Pengguna</a></li>
                        <li><a href="<?= site_url('account/member'); ?>">Akun Member</a></li>
                        <li><a href="<?= site_url('account/client'); ?>">Akun Klien</a></li>


                    </ul>
                </li>

                <li>
                    <a href="<?= site_url('logout'); ?>" class="waves-effect">
                        <i class="bx bx-log-out"></i>
                        <span>keluar</span>
                    </a>
                </li>

            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>