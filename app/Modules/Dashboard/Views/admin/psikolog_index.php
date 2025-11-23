<?= $this->extend('layouts/main_admin_dashboard') ?>

<?= $this->section('assets') ?>
<!-- Assets Loaded -->
<?= vite_asset(['js/appDashboard.js', 'js/dashboardAdmin.js']) ?>
<?= $this->endSection() ?>


<?= $this->section('content') ?>
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18"></h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?= site_url('dashboard/admin');?>">Dashboards</a></li>
                    <li class="breadcrumb-item active">Beranda</li>
                </ol>
            </div>

        </div>
    </div>
</div>

<div class="row mb-3 topCard">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="d-flex">
                            <div class="me-3">
                                <img src="assets/images/no_foto.png" alt=""
                                    class="avatar-md rounded-circle img-thumbnail">
                            </div>
                            <div class="flex-grow-1 align-self-center">
                                <div class="text-muted">
                                    <p class="mb-2">Selamat Datang</p>
                                    <h5 class="mb-1"> <?php echo session()->get('auth.fullname'); ?></h5>
                                    <p class="mb-0"><?php echo session()->get('auth.email'); ?></p>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 align-self-center">
                        <div class="text-lg-center mt-4 mt-lg-0">
                            <div class="row">
                                <div class="col-4">
                                    <div>
                                        <p class="text-muted text-truncate mb-2">Total Event</p>
                                        <h5 id="totalEvent" class="mb-0">1</h5>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div>
                                        <p class="text-muted text-truncate mb-2">Total Member</p>
                                        <h5 id="totalMember" class="mb-0">1</h5>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div>
                                        <p class="text-muted text-truncate mb-2">Total Clients</p>
                                        <h5 id="totalClients" class="mb-0">1</h5>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
                <!-- end row -->
            </div>
        </div>
    </div>
</div>

<div class="row mt-5">

    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Peserta Wawancara</h4>
                <div class="table-responsive">
                    <table class="table align-middle table-nowrap mb-0" id="tblJadwalWawancara">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 20px;">
                                    <div class="form-check font-size-16 align-middle">
                                        <input class="form-check-input" type="checkbox" id="transactionCheck01">
                                        <label class="form-check-label" for="transactionCheck01"></label>
                                    </div>
                                </th>
                                <th class="align-middle">Nomor Registrasi</th>
                                <th class="align-middle">Nama</th>
                                <th class="align-middle">Email</th>
                                <th class="align-middle">Kode event</th>
                                <th class="align-middle">Jadwal</th>

                                <th class="align-middle">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
                <!-- end table-responsive -->
            </div>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-lg-12">
        <div class="card" id="cardJadwalEvent">

            <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center">

                <h4 class="card-title mb-0">Jadwal Event</h4>

                <a href="#collapseJadwalEvent" id="cardJadwalEvent" data-bs-toggle="collapse" aria-expanded="true"
                    class="btn btn-sm btn-light" title="Minimize/Maximize">
                    <i class="bx bx-chevron-up"></i>
                </a>
            </div>

            <div class="card-body" id="collapseJadwalEvent">
                <div class="hori-timeline mt-3">
                    <div class="owl-carousel owl-theme  navs-carousel events" id="timeline-carousel">

                    </div>
                </div>
            </div>


        </div>
    </div>
    <!-- end card -->
</div>


<?= $this->endSection() ?>