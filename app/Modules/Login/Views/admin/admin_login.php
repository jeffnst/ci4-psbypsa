<?= $this->extend('layouts/main_admin_login') ?>

<?= $this->section('assets') ?>
     <?= vite_asset(['js/loginAdmin.js']) ?>
<?= $this->endSection() ?>


<?= $this->section('content') ?>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
<div class="login-container">
        <div class="login-wrapper">
            <!-- Left Side - Branding -->
            <div class="brand-section">
                <div class="logo-container">
                    <div class="logo-placeholder">
                        <img src="<?= base_url('assets/images/logop3m.png') ?>"  alt="Logo p3m USU">
                    </div>
                </div>
                
                <div class="brand-text">
                    <h1>P3M USU</h1>
                    <p>Selamat datang kembali! Masuk ke akun Anda untuk mengakses dashboard dan fitur-fitur canggih kami.</p>
                    
                    <ul class="features-list">
                        <li><i class="fas fa-shield-alt mx-1"> </i> Gunakan Email Sebagai Username</li>
                        <li><i class="fas fa-chart-line mx-1"> </i> Dashboard analytics real-time</li>
                        <li><i class="fas fa-headset mx-1"> </i> Support 24/7 dari tim ahli</li>
                        <li><i class="fas fa-plug mx-1"> </i> Integrasi dengan 100+ tools</li>
                        <li><i class="fas fa-mobile-alt mx-1"> </i> Akses dari semua perangkat</li>
                    </ul>
                </div>
            </div>

            <!-- Mobile Logo (only visible on mobile) -->
            <div class="mobile-logo">
                <div class="logo-container">
                    <div class="logo-placeholder">
                  <img src="<?= base_url('assets/images/logop3m.png') ?>" alt="Logo P3M USU">
                    </div>
                </div>
                <h1>P3M USU</h1>
            </div>

            <!-- Right Side - Login Form -->
            <div class="form-section">
                <div class="login-header">
                    <h2>Selamat Datang Kembali!</h2>
                    <p>Masuk ke akun Anda untuk melanjutkan</p>
                </div>

            <form name="loginForm" id="loginForm" action="<?= base_url('auth/admin/attempt') ?>" method="post" enctype="multipart/form-data">

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email Anda" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" class="form-control" id="loginPassword" name="password" placeholder="Masukkan password Anda" required>
                            <button type="button" class="password-toggle"  data-target="loginPassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    

                    <div class="form-options">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="rememberMe">
                            <label class="form-check-label" for="rememberMe">
                                Ingat saya
                            </label>
                        </div>
                        <a href="#" class="forgot-password" onclick="showForgotPassword()">Lupa password?</a>
                    </div>

                    <div class="alert alert-danger d-none" id="loginError"></div>
                    <?php if (!empty($errorMessage)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= esc($errorMessage) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php endif; ?>

                    <!-- Turnstile widget -->
                    <div class="mb-3 form-options">
                        <div class="cf-turnstile col-12" data-sitekey="<?= env('CF_TURNSTILE_SITE_KEY') ?>" data-size="flexible" data-theme="auto" data-appearance="interaction-only"></div>
                    </div>

                    <button type="button" id="btnLogin" class="btn-login">
                        <i class="fas fa-sign-in-alt me-2"></i>Masuk Sekarang
                    </button>
                </form>

                <div class="divider">
                    <span>atau</span>
                </div>

                <!-- Google Login -->
                <a class="btn btn-google" href="<?= site_url('auth/google/admin') ?>">
                    <i class="fab fa-google"></i>Login with Google
                </a>
                
            </div>
        </div>
</div>


<?= $this->endSection();?>