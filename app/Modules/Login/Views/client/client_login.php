<?= $this->extend('layouts/main_client_login') ?>

<?= $this->section('assets') ?>
   
<?= $this->endSection() ?>


<?= $this->section('content') ?>
    <div class="auth-wrapper">
      <div class="brand-section">
        <div class="logo-container">
          <img src="<?= base_url('assets/images/logo_puspenkom_usu.png') ?>" alt="Puspenkom USU Logo">
        </div>
        <div class="brand-text">
          <h1>Siskolog</h1>
          <div class="subtitle">Sistem Informasi Psikologi P3M USU</div>
         
          <ul class="features-list">
            <li><i class="fas fa-check-circle"></i> Pemeriksaan Psikologi</li>
            <li><i class="fas fa-check-circle"></i> Pelatihan</li>
            <li><i class="fas fa-check-circle"></i> Psikotes Minat & Bakat</li>
            <li><i class="fas fa-check-circle"></i> Konseling dan Therapy</li>
            <li><i class="fas fa-check-circle"></i> Psikoedukasi/ Ceramah</li>
            <li><i class="fas fa-check-circle"></i>Analisa Organisasi & Penelitian/Survei </li>
          </ul>
        </div>
      </div>

      <div class="mobile-logo">
        <div class="logo-container">
          <img src="<?= base_url('assets/images/logo_puspenkom_usu.png') ?>" alt="Puspenkom USU Logo">
        </div>
        <h1>Siskolog</h1>
        <div class="subtitle">Portal Member</div>
      </div>

      <div class="form-section">
       

        <div class="form-container active" id="login-form">
          <div class="text-center mb-4">
            <h3 class="fw-bold" style="color: var(--dark-blue);">Selamat Datang!</h3>
            <p class="text-muted">Masuk ke akun Anda</p>
          </div>

          <form id="loginForm" name="loginForm" action="<?= base_url('auth/client/attempt') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-group">
              <label class="form-label">Email</label>
              <div class="input-wrapper">
                <i class="fas fa-user input-icon"></i>
                <input type="text" class="form-control" id="loginEmail" name="email" placeholder="jhondoe@mail.com" required>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Password</label>
              <div class="input-wrapper">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" class="form-control" id="loginPassword" name="password" placeholder="Masukkan password Anda" required>
                <button type="button" class="password-toggle" data-target="loginPassword">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>
            <div class="form-check">
              <input type="checkbox" class="form-check-input" id="rememberMe">
              <label class="form-check-label" for="rememberMe">Ingat saya</label>
            </div>

              <div class="alert alert-danger d-none" id="loginError"></div>
            <button id="loginBtn" class="btn-primary">
              <i class="fas fa-sign-in-alt me-2"></i>Masuk ke Sistem
            </button>
            <div class="forgot-password">
              <a href="#" id="forgotPasswordLink">Lupa password?</a>
            </div>
          </form>
          <div class="divider"><span>atau</span></div>
          <button class="btn-google" id="googleLoginBtn">
            <i class="fab fa-google me-2"></i>Login dengan Google
          </button>
        </div>

        <div class="form-container" id="register-form">
         

         
        </div>
      </div>
    </div>
  </div>

  
<?= $this->endSection() ?>