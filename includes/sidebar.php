<div class="sidebar">
  <div class="brand text-white">
    <div class="d-flex align-items-center">
      <span style="font-size:1.8rem">⚙️</span>
      <div class="ms-2">
        <div class="fw-bold">SIMPROYEK</div>
        <small style="font-size:0.7rem;opacity:0.7">PT. Ken Mandiri Teknik</small>
      </div>
    </div>
  </div>
  <nav class="nav flex-column mt-3">
    <a href="dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>">
      <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
    <?php if ($_SESSION['role'] == 'admin'): ?>
    <a href="klien.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='klien.php'?'active':'' ?>">
      <i class="fas fa-building"></i> Data Klien
    </a>
    <a href="users.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='users.php'?'active':'' ?>">
      <i class="fas fa-users-cog"></i> Manajemen User
    </a>
    <?php endif; ?>
    <a href="proyek.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='proyek.php'?'active':'' ?>">
      <i class="fas fa-project-diagram"></i> Data Proyek
    </a>
    <a href="progres.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='progres.php'?'active':'' ?>">
      <i class="fas fa-tasks"></i> Monitoring Progres
    </a>
    <a href="laporan.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='laporan.php'?'active':'' ?>">
      <i class="fas fa-file-alt"></i> Laporan
    </a>
    <hr style="border-color:rgba(255,255,255,0.2);margin:10px 15px">
    <a href="logout.php" class="nav-link text-danger">
      <i class="fas fa-sign-out-alt"></i> Logout
    </a>
  </nav>
</div>