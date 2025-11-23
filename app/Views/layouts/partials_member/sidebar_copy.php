<nav class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <a href="<?= site_url('/') ?>" class="logo">
      <i class="fa-solid fa-square-plus"></i> Siskolog
    </a>
  </div>

  <ul class="nav-menu">
    <li><a href="<?= site_url('member/dashboard') ?>" class="nav-link active"><i class="fa-solid fa-grip"></i><span>Dashboard</span></a></li>
    <li><a href="<?= site_url('member/event') ?>" class="nav-link"><i class="fa-regular fa-calendar-check"></i><span>Event</span></a></li>
    <li><a href="<?= site_url('member/appointment') ?>" class="nav-link"><i class="fa-regular fa-calendar-check"></i><span>Appointment</span></a></li>
    <li><a href="<?= site_url('member/service') ?>" class="nav-link"><i class="fa-solid fa-user-doctor"></i><span>Layanan</span></a></li>
    <li><a href="<?= site_url('member/message') ?>" class="nav-link"><i class="fa-regular fa-message"></i><span>Pesan</span></a></li>
    <li><a href="<?= site_url('member/payment') ?>" class="nav-link"><i class="fa-regular fa-credit-card"></i><span>Pembayaran</span></a></li>
    
  </ul>

  <ul class="nav-menu account-menu">
    <li><a href="<?= site_url('member/profile') ?>" class="nav-link"><i class="fa-regular fa-user"></i><span>Akun</span></a></li>
    <li><a href="<?= site_url('logout') ?>" class="nav-link"><i class="fa-solid fa-arrow-right-from-bracket"></i><span>Keluar</span></a></li>
    <li><a href="<?= site_url('member/faq') ?>" class="nav-link"><i class="fa-regular fa-circle-question"></i><span>FAQ</span></a></li>
  </ul>
</nav>
<!-- End Sidebar -->