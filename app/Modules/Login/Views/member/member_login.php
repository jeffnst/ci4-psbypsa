<?= $this->extend('layouts/main_member_login') ?>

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
            <li><i class="fas fa-check-circle"></i>Psikotes Minat & Bakat</li>
            <li><i class="fas fa-check-circle"></i> Konseling dan Therapy</li>
            <li><i class="fas fa-check-circle"></i>Psikoedukasi/ Ceramah</li>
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
        <div class="auth-header">
          <div class="auth-tabs">
            <button class="tab-button active" data-tab="login">
              <i class="fas fa-sign-in-alt me-2"></i>Masuk
            </button>
            <button class="tab-button" data-tab="register">
              <i class="fas fa-user-plus me-2"></i>Daftar
            </button>
          </div>
        </div>

        <div class="form-container active" id="login-form">
          <div class="text-center mb-4">
            <h3 class="fw-bold" style="color: var(--dark-blue);">Selamat Datang!</h3>
            <p class="text-muted">Masuk ke akun Anda</p>
          </div>

          <form id="loginForm" name="loginForm" action="<?= base_url('auth/member/attempt') ?>" method="post" enctype="multipart/form-data">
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
          <a class="btn btn-google" href="<?= site_url('auth/google/member') ?>">
            <i class="fab fa-google me-2"></i>Login dengan Google
          </a>
        </div>

        <div class="form-container" id="register-form">
          <div class="text-center mb-4">
            <h3 class="fw-bold" style="color: var(--dark-blue);">Daftar Akun Baru</h3>
            <p class="text-muted">Buat akun untuk mengakses portal member</p>
          </div>

          <form id="registerForm" name="registerForm" action="<?= base_url('register-member') ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                  <label for="fullname" class="form-label">Nama Lengkap</label>
                  <div class="input-wrapper">
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Nama lengkap" required>
                   
                  </div>
                  
                </div>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">No. Whatsapp</label>
              <div class="input-wrapper">
                <i class="fab fa-whatsapp input-icon"></i>
                
                <input type="text" class="form-control" id="no_whatsapp" name="no_whatsapp" placeholder="62812345678910" required>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Email</label>
              <div class="input-wrapper">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" class="form-control" id="registerEmail" name="email" placeholder="nama@email.com" required>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Password</label>
              <div class="input-wrapper">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" class="form-control" id="registerPassword" name="password" placeholder="Buat password" required>
                <button type="button" class="password-toggle" data-target="registerPassword">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>
            <div class="form-check">
              <input type="checkbox" class="form-check-input" id="agreeTerms" required>
              <label class="form-check-label" for="agreeTerms">Saya setuju dengan <a href="#">S&K</a> dan <a href="#">Kebijakan Privasi</a></label>
            </div>
            <button id="registerBtn" class="btn-primary">
              <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
            </button>
          </form>
          <div class="divider"><span>atau</span></div>
          <button class="btn-google" id="googleRegisterBtn">
            <i class="fab fa-google me-2"></i>Sign up dengan Google
          </button>
        </div>
      </div>
    </div>
  </div>

  
<?= $this->endSection() ?>