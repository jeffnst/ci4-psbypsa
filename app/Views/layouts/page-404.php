<?php 
    if(session()->get('auth.guard') == 'admin'){
        // Admin specific content   
       echo $this->extend('layouts/main_admin_dashboard');
       $dashboard = 'admin/dashboard';
    } else if(session()->get('auth.guard') == 'member'){
                // Member specific content
        echo $this->extend('layouts/main_member_dashboard');
        $dashboard = 'member/dashboard';
    } else if(session()->get('auth.guard') == 'client'){
        echo $this->extend('layouts/main_client_dashboard');
        $dashboard = 'client/dashboard';
    }else{
        // Guest specific content
    }
?>


<?= $this->section('assets') ?>
<!-- Assets Loaded -->
<?= vite_asset(['js/appDashboard.js']) ?>
<?= $this->endSection() ?>


<?= $this->section('content') ?>
<div class="account-pages my-5 pt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center mb-5">
                        <h1 class="display-2 fw-medium">4<i class="bx bx-buoy bx-spin text-primary display-3"></i>4</h1>
                        <h4 class="text-uppercase">Sorry, page not found</h4>
                        <div class="mt-5 text-center">
                            <a class="btn btn-primary waves-effect waves-light" href="<?= base_url($dashboard) ?>">Back to Dashboard</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-8 col-xl-6">
                    <div>
                        <img src="assets/images/error-img.png" alt="" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>