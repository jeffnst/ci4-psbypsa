<?= $this->extend('layouts/main_member_dashboard') ?>

<?= $this->section('assets') ?>
<!-- Assets Loaded -->
<?= vite_asset(['js/appDashboard.js', 'js/dashboardMember.js']) ?>
<?= $this->endSection() ?>


<?= $this->section('content') ?>
<style>
    .table-separated-rows table {
        border-collapse: separate;
        /* Allows for border-spacing */
        border-spacing: 15px;
        /* Adjust vertical spacing as needed */
    }

    .table-separated-rows tr {
        box-shadow: 0px 1px 2px 3px rgba(70, 69, 69, 0.14);
        /* Optional: Adds a subtle shadow to each row */
    }
</style>
<!-- start page title -->
<h3 class="page-title">Beranda</h3>
<!-- end page title -->

<div class="row">
    <div class="col-lg-12 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="d-flex">
                            <div class="me-3">
                                <img src="<?= isset($profilePic) ? $profilePic : base_url('assets/images/no_foto.png'); ?>" alt=""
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

                    <div class="col-lg-4 align-self-center">
                        <div class="text-lg-center mt-4 mt-lg-0">
                            <div class="row">
                                <div class="col-4">
                                    <div>
                                        <h5 class="text-muted text-truncate mb-1">Email</h5>
                                        <p class="mb-0">
                                            <?php if (session()->get('auth.email_verified')): ?>
                                                <span class="badge bg-success">
                                                    verified
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">
                                                    not verified
                                                </span>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div>
                                        <h5 class="text-muted text-truncate mb-1">Whatsapp</h5>
                                        <p class="mb-0">
                                            <?php if (session()->get('auth.whatsapp_verified')): ?>
                                                <span class="badge bg-success">
                                                    verified
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">
                                                    not verified
                                                </span>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div>
            <!-- end card body-->
        </div>
        <!-- end card -->
    </div>
    <!-- end col -->
</div>
<!-- end row -->
<?php if (!session()->get('auth.email_verified')): ?>
    <div class="alert alert-danger " role="alert">
        <p class=" fs-5 text-truncate mb-1"> Email belum terverifikasi </p>
        Silakan lakukan verifikasi email, untuk melanjutkan proses
        <span><a href="<?= site_url('member/profile') ?>" class="alert-link">klik disini</a></span>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error_message')) : ?>
    <div class="alert alert-danger" role="alert">
        <?= session()->getFlashdata('error_message'); ?>
    </div>
<?php endif; ?>

<div class="row mt-2">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-body">
                <p>Cari kode event untuk mengikuti event.</p>
                <form class="row g-3">
                    <div class="col-auto">
                        <input type="text" class="form-control" id="eventCode" name="eventCode" placeholder="Kode Event">
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary" id="searchEvent"><i class="fas fa-search me-1"></i> Cari</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class=" col-lg-12 ">
        <div class="card">
            <div class="card-body">

                <div class="alert alert-secondary" role="alert">
                    <p class=" fs-5 text-truncate mb-1">Anda terdaftar pada event berikut</p>
                </div>

                <div class="p-3">
                    <table class="table  table-responsive table-nowrap align-middle table-borderless table-striped " id="memberEventTable">
                        <thead style="">
                            <tr>
                                <th style="width: 5%">#</th>
                                <th style="width: 25%">Event</th>
                                <th style="width: 25%">Waktu Event</th>
                                <th style="width: 10%">Status</th>
                                <th style="width: 10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end row -->

<?= $this->endSection() ?>