<?php 
    if(session()->get('auth.guard') == 'admin'){
        // Admin specific content   
       echo $this->extend('layouts/main_admin_dashboard');
    } else if(session()->get('auth.guard') == 'member'){
                // Member specific content
        echo $this->extend('layouts/main_member_dashboard');
    } else if(session()->get('auth.guard') == 'client'){
        echo $this->extend('layouts/main_client_dashboard');
    }else{
        // Guest specific content
    }
?>


<?= $this->section('assets') ?>
<!-- Assets Loaded -->
<?= vite_asset(['js/appDashboard.js']) ?>
<?= $this->endSection() ?>


<?= $this->section('content') ?>
<div class="my-5 pt-sm-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center">
                        
                        <div class="row justify-content-center mt-5">
                            <div class="col-sm-4">
                                <div class="maintenance-img">
                                    <img src="assets/images/coming-soon.svg" alt="" class="img-fluid mx-auto d-block">
                                </div>
                            </div>
                        </div>
                        <h4 class="mt-5">Fitur sedang dalam pengembangan</h4>
                        <p class="text-muted">Nantikan fitur ini segera.</p>

                       
                    </div>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>