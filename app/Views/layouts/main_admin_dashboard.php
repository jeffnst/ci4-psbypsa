<!doctype html>
<html lang="en">

<head>
    <base href="<?= base_url(''); ?>">
    <meta charset="utf-8" />
    <title>Dashboard |Siskolog P3M</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Siskolog P3M USU" name="description" />
    <meta content="esolusi.net" name="author" />
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-key" content="<?= csrf_token() ?>">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?= base_url(''); ?>">

    <link rel="stylesheet" href="assets/css/fonts.css">
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <script>
    window.App = Object.assign(window.App || {}, {
        BASE_URL: <?= json_encode(rtrim(base_url(), '/').'/') ?>,
        SITE_URL: <?= json_encode(rtrim(site_url(), '/').'/') ?>,
        CSRF_KEY: <?= json_encode(csrf_token()) ?>,
        CSRF_TOKEN: <?= json_encode(csrf_hash()) ?>
    });
    </script>
    <!-- App Css-->
    <?= $this->renderSection('assets') ?>


</head>

<body data-sidebar="light">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">


        <header id="page-topbar">
            <div class="navbar-header">
                <div class="d-flex">
                    <!-- LOGO -->
                    <div class="navbar-brand-box">
                        <a href="javascript:void(0)" class="logo logo-dark">
                            <span class="logo-sm">
                                <img src="assets/images/p3m.png" alt="" height="45">
                            </span>
                            <span class="logo-lg">
                                <img src="assets/images/logop3m.png" alt="" height="50">
                            </span>
                        </a>

                        <a href="javascript:void(0)" class="logo logo-light">
                            <span class="logo-sm">
                                <img src="assets/images/p3m.png" alt="" height="45">
                            </span>
                            <span class="logo-lg">
                                <img src="assets/images/logop3m.png" alt="" height="50">
                            </span>
                        </a>
                    </div>

                    <button type="button" class="btn btn-sm px-3 font-size-16 header-item waves-effect"
                        id="vertical-menu-btn">
                        <i class="fa fa-fw fa-bars"></i>
                    </button>

                </div>
                <div class="d-flex">
                    <div class="dropdown d-inline-block d-lg-none ms-2">
                        <button type="button" class="btn header-item noti-icon waves-effect"
                            id="page-header-search-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                            aria-expanded="false">
                            <i class="mdi mdi-magnify"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                            aria-labelledby="page-header-search-dropdown">

                            <form class="p-3">
                                <div class="form-group m-0">
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Search ..."
                                            aria-label="Recipient's username">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="submit"><i
                                                    class="mdi mdi-magnify"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>






                    <div class="dropdown d-none d-lg-inline-block ms-1">
                        <button type="button" class="btn header-item noti-icon waves-effect"
                            data-bs-toggle="fullscreen">
                            <i class="bx bx-fullscreen"></i>
                        </button>
                    </div>

                    <div class="dropdown d-inline-block">
                        <button type="button" class="btn header-item noti-icon waves-effect"
                            id="page-header-notifications-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                            aria-expanded="false">
                            <i class="bx bx-bell bx-tada"></i>
                            <span class="badge bg-danger rounded-pill">3</span>
                        </button>

                    </div>

                    <div class="dropdown d-inline-block">
                        <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img class="rounded-circle header-profile-user" src="assets/images/user-admin.png"
                                alt="Header Avatar">
                            <span class="d-none d-xl-inline-block ms-1" key="t-henry">
                                <?php echo session()->get('auth.fullname') ?? 'FullName'; ?></span>
                            <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <!-- item-->
                            <a class="dropdown-item" href="javascript:void(0)"><i
                                    class="bx bx-user font-size-16 align-middle me-1"></i> <span
                                    key="t-profile">Profile</span></a>

                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="<?php echo site_url('logout-admin'); ?>"><i
                                    class="bx bx-power-off font-size-16 align-middle me-1 text-danger"></i> <span
                                    key="t-logout">Logout</span></a>
                        </div>
                    </div>



                </div>
            </div>
        </header>

        <!-- ========== Left Sidebar Start ========== -->
        <?php
        $role = session()->get('auth.level');

        if ($role === 'superadmin') {
        // Tampilkan sidebar admin
        echo $this->include('layouts/partials_admin/sidebar');

        } else if ($role === 'psikolog') {
        // Tampilkan sidebar psikolog
        echo $this->include('layouts/partials_admin/sidebar_psikolog');
        } else if($role === 'tester') {
        // Tampilkan sidebar tester
        echo $this->include('layouts/partials_admin/sidebar_tester');
        } else if($role === 'staffadmin') {
        // Tampilkan sidebar staffadmin
        echo $this->include('layouts/partials_admin/sidebar_staffadmin');
        } else{
            echo $this->include('layouts/partials_admin/sidebar_guest');
        }
        ?>


        <!-- Left Sidebar End -->



        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">


                    <?= $this->renderSection('content'); ?>
                </div>


            </div>
        </div>
        <!-- End Page-content -->

        <!-- Transaction Modal -->

        <!-- end modal -->

        <!-- subscribeModal -->

        <!-- end modal -->

        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <script>
                        document.write(new Date().getFullYear())
                        </script> © P3M USU.
                    </div>
                    <div class="col-sm-6">
                        <div class="text-sm-end d-none d-sm-block">
                            Design & Develop by <a href="https://esolusi.net" title=""> Esolusi.net </a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <!-- Right Sidebar -->

    <!-- /Right-bar -->

    <!-- Right bar overlay-->

    <!-- JAVASCRIPT -->


    <!-- App js -->


</body>

</html>