<?php // app/Modules/Login/Views/index.php ?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('assets') ?>
    <?= vite_asset(['js/app.js', 'js/login.js']) ?>
<?= $this->endSection() ?>


<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body p-5">
                <h3 class="card-title text-center mb-4">Login Petugas</h3>
                
                <form id="loginForm">
                    <div class="mb-3">
                        <label for="username" class="form-label">Alamat Email</label>
                        <input type="email" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary" id="loginButton">Login</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>