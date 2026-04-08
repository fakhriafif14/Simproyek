<?php
// includes/layout.php
if (!isset($_SESSION['id_user'])) { header("Location: ../login.php"); exit; }
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title><?= $page_title ?? 'SIMPROYEK' ?> – PT. Ken Mandiri Teknik</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Inter', sans-serif; background: #f4f6f9; display: flex; min-height: 100vh; }

    /* SIDEBAR */
    .sidebar {
      width: 220px; min-height: 100vh;
      background: #212529;
      display: flex; flex-direction: column;
      position: fixed; top: 0; left: 0; z-index: 100;
      transition: transform .3s;
    }
    .sidebar-brand {
      padding: 16px 20px; background: #1a1d20;
      display: flex; align-items: center; gap: 10px;
      border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    .sidebar-brand .icon {
      width: 32px; height: 32px; background: #1A73E8;
      border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px;
    }
    .sidebar-brand span { color: #fff; font-weight: 700; font-size: 15px; }
    .sidebar-section {
      padding: 16px 20px 5px;
      font-size: 10px; font-weight: 700;
      color: rgba(255,255,255,0.3);
      letter-spacing: 1.2px; text-transform: uppercase;
    }
    .nav-item a {
      display: flex; align-items: center; gap: 10px;
      padding: 10px 20px; color: rgba(255,255,255,0.6);
      text-decoration: none; font-size: 13.5px;
      transition: all .2s; border-left: 3px solid transparent;
    }
    .nav-item a:hover, .nav-item a.active {
      color: #fff; background: rgba(255,255,255,0.07); border-left-color: #1A73E8;
    }
    .nav-item a .nav-icon { font-size: 15px; width: 20px; text-align: center; }
    .sidebar-footer {
      margin-top: auto; padding: 14px 20px;
      border-top: 1px solid rgba(255,255,255,0.07);
      font-size: 11px; color: rgba(255,255,255,0.35);
    }
    .sidebar-footer strong { display: block; color: rgba(255,255,255,0.6); margin-bottom: 6px; }
    .sidebar-footer a {
      color: #e74a3b; font-size: 11px; text-decoration: none;
      display: flex; align-items: center; gap: 6px;
    }
    .sidebar-footer a:hover { color: #ff6b5b; }

    /* TOPBAR */
    .topbar {
      position: fixed; top: 0; left: 220px; right: 0; height: 56px;
      background: #212529;
      display: flex; align-items: center; padding: 0 24px; gap: 12px;
      z-index: 99; border-bottom: 1px solid rgba(255,255,255,0.06);
      transition: left .3s;
    }
    .topbar .toggle-btn {
      background: none; border: none; color: rgba(255,255,255,0.6);
      font-size: 20px; cursor: pointer; padding: 4px 8px; border-radius: 6px;
    }
    .topbar .toggle-btn:hover { color: #fff; }
    .topbar .search-wrap {
      display: flex; align-items: center;
      background: rgba(255,255,255,0.08); border-radius: 8px;
      padding: 0 12px; gap: 8px; margin-left: auto;
    }
    .topbar .search-wrap input {
      background: none; border: none; outline: none;
      color: #fff; font-size: 13px; width: 180px;
      font-family: 'Inter', sans-serif; padding: 9px 0;
    }
    .topbar .search-wrap input::placeholder { color: rgba(255,255,255,0.3); }
    .topbar .search-wrap button {
      background: #1A73E8; border: none; border-radius: 6px;
      color: #fff; width: 28px; height: 28px; cursor: pointer; font-size: 13px;
    }
    .topbar .user-badge {
      display: flex; align-items: center; gap: 8px;
      color: rgba(255,255,255,0.75); font-size: 13px; cursor: pointer;
      padding: 6px 12px; border-radius: 8px;
      border: 1px solid rgba(255,255,255,0.1);
      white-space: nowrap;
    }
    .topbar .user-badge:hover { background: rgba(255,255,255,0.07); }

    /* MAIN */
    .main { margin-left: 220px; padding: 72px 28px 40px; flex: 1; min-width: 0; transition: margin-left .3s; }
    .page-header { margin-bottom: 20px; }
    .page-title { font-size: 26px; font-weight: 700; color: #212529; margin-bottom: 4px; }
    .breadcrumb-bar {
      background: #fff; border: 1px solid #e9ecef;
      border-radius: 6px; padding: 10px 18px;
      font-size: 13px; color: #6c757d; margin-bottom: 22px;
    }
    .breadcrumb-bar a { color: #1A73E8; text-decoration: none; }

    /* CARDS */
    .card {
      background: #fff; border: 1px solid #e9ecef;
      border-radius: 8px; overflow: hidden;
    }
    .card-header {
      padding: 14px 20px; border-bottom: 1px solid #e9ecef;
      display: flex; align-items: center; justify-content: space-between;
      font-size: 14px; font-weight: 600; color: #444;
    }
    .card-header .title { display: flex; align-items: center; gap: 8px; }
    .card-body { padding: 20px; }
    .card-body-flush { padding: 0; }

    /* BUTTONS */
    .btn {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 8px 16px; border-radius: 6px; font-size: 13px;
      font-weight: 500; font-family: 'Inter', sans-serif;
      border: none; cursor: pointer; text-decoration: none;
      transition: all .2s; white-space: nowrap;
    }
    .btn-primary   { background: #1A73E8; color: #fff; }
    .btn-primary:hover { background: #1558c0; box-shadow: 0 4px 12px rgba(26,115,232,0.3); }
    .btn-warning   { background: #f4a100; color: #fff; }
    .btn-warning:hover { background: #d48900; }
    .btn-danger    { background: #e74a3b; color: #fff; }
    .btn-danger:hover { background: #c0392b; }
    .btn-success   { background: #1cc88a; color: #fff; }
    .btn-success:hover { background: #17a673; }
    .btn-secondary { background: #6c757d; color: #fff; }
    .btn-secondary:hover { background: #5a6268; }
    .btn-sm { padding: 5px 10px; font-size: 12px; }
    .btn-outline-primary { background: transparent; color: #1A73E8; border: 1px solid #1A73E8; }
    .btn-outline-primary:hover { background: #1A73E8; color: #fff; }

    /* TABLE */
    .table-controls {
      display: flex; align-items: center; justify-content: space-between;
      padding: 12px 20px; border-bottom: 1px solid #f0f0f0;
      font-size: 13px; color: #6c757d; flex-wrap: wrap; gap: 10px;
    }
    .table-controls select, .table-controls input {
      border: 1px solid #dee2e6; border-radius: 5px;
      padding: 6px 10px; font-size: 13px; font-family: 'Inter', sans-serif; outline: none;
    }
    .table-controls input:focus, .table-controls select:focus { border-color: #1A73E8; }
    table { width: 100%; border-collapse: collapse; }
    thead th {
      padding: 11px 16px; font-size: 12.5px; font-weight: 600;
      color: #495057; background: #f8f9fa;
      border-bottom: 2px solid #e9ecef; white-space: nowrap;
      cursor: pointer; user-select: none;
    }
    thead th:hover { background: #eff2f5; }
    thead th .sort-icon { color: #bbb; margin-left: 4px; font-size: 11px; }
    tbody td {
      padding: 12px 16px; font-size: 13px; color: #495057;
      border-bottom: 1px solid #f4f4f4; vertical-align: middle;
    }
    tbody tr:hover { background: #f8f9fb; }
    tbody tr:last-child td { border-bottom: none; }
    .table-footer {
      padding: 12px 20px; border-top: 1px solid #f0f0f0;
      font-size: 12px; color: #6c757d; display: flex;
      align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;
    }
    .pagination { display: flex; gap: 4px; }
    .page-btn {
      padding: 5px 10px; border: 1px solid #dee2e6;
      border-radius: 4px; font-size: 12px; background: #fff;
      cursor: pointer; color: #495057; font-family: 'Inter', sans-serif;
    }
    .page-btn:hover { background: #e9ecef; }
    .page-btn.active { background: #1A73E8; color: #fff; border-color: #1A73E8; }

    /* BADGES */
    .badge {
      display: inline-block; padding: 3px 10px;
      border-radius: 20px; font-size: 11px; font-weight: 600;
    }
    .badge-primary { background: #e3f0fd; color: #1A73E8; }
    .badge-warning { background: #fff3cd; color: #856404; }
    .badge-success { background: #d1f2e4; color: #0a6640; }
    .badge-danger  { background: #fde8e8; color: #c0392b; }
    .badge-secondary { background: #e9ecef; color: #495057; }
    .badge-info    { background: #d0f0fd; color: #0c6080; }

    /* PROGRESS */
    .progress-wrap { display: flex; align-items: center; gap: 8px; min-width: 120px; }
    .progress-bar-bg { flex: 1; height: 7px; background: #e9ecef; border-radius: 4px; overflow: hidden; }
    .progress-bar-fill { height: 100%; border-radius: 4px; transition: width .3s; }
    .progress-label { font-size: 12px; color: #888; min-width: 30px; text-align: right; }

    /* MODAL */
    .modal-overlay {
      display: none; position: fixed; inset: 0;
      background: rgba(0,0,0,0.5); z-index: 1000;
      align-items: center; justify-content: center; padding: 20px;
    }
    .modal-overlay.show { display: flex; }
    .modal-box {
      background: #fff; border-radius: 10px;
      width: 100%; max-width: 560px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.2);
      max-height: 90vh; overflow-y: auto;
      animation: modalIn .25s ease;
    }
    .modal-box.modal-lg { max-width: 720px; }
    @keyframes modalIn { from { opacity:0; transform: scale(.95) translateY(-10px); } to { opacity:1; transform: scale(1) translateY(0); } }
    .modal-header {
      padding: 18px 22px; border-bottom: 1px solid #e9ecef;
      display: flex; align-items: center; justify-content: space-between;
    }
    .modal-header h5 { font-size: 16px; font-weight: 700; color: #212529; display: flex; align-items: center; gap: 8px; }
    .modal-close {
      background: none; border: none; font-size: 20px; cursor: pointer;
      color: #aaa; line-height: 1; padding: 2px 6px; border-radius: 4px;
    }
    .modal-close:hover { background: #f0f0f0; color: #333; }
    .modal-body { padding: 22px; }
    .modal-footer {
      padding: 14px 22px; border-top: 1px solid #e9ecef;
      display: flex; justify-content: flex-end; gap: 10px;
    }

    /* FORM */
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-grid.col1 { grid-template-columns: 1fr; }
    .form-group { display: flex; flex-direction: column; gap: 5px; }
    .form-group.col-span-2 { grid-column: span 2; }
    .form-label { font-size: 12.5px; font-weight: 600; color: #495057; }
    .form-control {
      padding: 9px 12px; border: 1px solid #dee2e6; border-radius: 6px;
      font-size: 13px; font-family: 'Inter', sans-serif; color: #212529;
      outline: none; transition: border-color .2s, box-shadow .2s;
      background: #fafafa;
    }
    .form-control:focus { border-color: #1A73E8; background: #fff; box-shadow: 0 0 0 3px rgba(26,115,232,0.1); }
    textarea.form-control { resize: vertical; }
    select.form-control { cursor: pointer; }

    /* ALERTS */
    .alert {
      padding: 12px 16px; border-radius: 6px;
      font-size: 13px; margin-bottom: 16px;
      display: flex; align-items: center; gap: 8px;
    }
    .alert-success { background: #d1f2e4; color: #0a5c2f; border: 1px solid #a3e4c1; }
    .alert-danger  { background: #fde8e8; color: #7b1a1a; border: 1px solid #f5c2c2; }
    .alert-warning { background: #fff3cd; color: #664d03; border: 1px solid #ffd97a; }
    .alert-info    { background: #d0f0fd; color: #0c4a6e; border: 1px solid #7dd3fc; }

    /* STAT CARDS */
    .stat-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 18px; margin-bottom: 24px; }
    .stat-card { border-radius: 6px; padding: 20px 22px 0; color: #fff; overflow: hidden; }
    .stat-card.blue   { background: #1A73E8; }
    .stat-card.yellow { background: #f4a100; }
    .stat-card.green  { background: #1cc88a; }
    .stat-card.red    { background: #e74a3b; }
    .stat-card .s-label { font-size: 12px; font-weight: 500; opacity: .9; margin-bottom: 5px; }
    .stat-card .s-value { font-size: 26px; font-weight: 700; margin-bottom: 12px; }
    .stat-card .s-footer {
      display: flex; align-items: center; justify-content: space-between;
      padding: 8px 0; border-top: 1px solid rgba(255,255,255,0.2);
      font-size: 12px; opacity: .85; text-decoration: none; color: #fff; cursor: pointer;
    }
    .stat-card .s-footer:hover { opacity: 1; }

    /* CONFIRM DIALOG */
    .confirm-overlay {
      display: none; position: fixed; inset: 0;
      background: rgba(0,0,0,0.5); z-index: 2000;
      align-items: center; justify-content: center;
    }
    .confirm-overlay.show { display: flex; }
    .confirm-box {
      background: #fff; border-radius: 10px; padding: 28px 28px 20px;
      width: 360px; text-align: center;
      box-shadow: 0 20px 60px rgba(0,0,0,0.2);
    }
    .confirm-box .confirm-icon { font-size: 42px; margin-bottom: 12px; }
    .confirm-box h5 { font-size: 16px; font-weight: 700; margin-bottom: 8px; }
    .confirm-box p { font-size: 13px; color: #666; margin-bottom: 20px; }
    .confirm-btns { display: flex; gap: 10px; justify-content: center; }

    @media (max-width: 1024px) {
      .stat-grid { grid-template-columns: repeat(2,1fr); }
      .form-grid { grid-template-columns: 1fr; }
      .form-group.col-span-2 { grid-column: span 1; }
    }
    @media (max-width: 768px) {
      .sidebar { transform: translateX(-100%); }
      .main { margin-left: 0; }
      .topbar { left: 0; }
    }
  </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="icon">⚙️</div>
    <span>SIMPROYEK</span>
  </div>

  <div class="sidebar-section">Core</div>
  <div class="nav-item">
    <a href="dashboard.php" class="<?= $current_page=='dashboard.php'?'active':'' ?>">
      <span class="nav-icon">🏠</span> Dashboard
    </a>
  </div>

  <div class="sidebar-section">Interface</div>
  <div class="nav-item">
    <a href="proyek.php" class="<?= $current_page=='proyek.php'?'active':'' ?>">
      <span class="nav-icon">📁</span> Data Proyek
    </a>
  </div>
  <div class="nav-item">
    <a href="klien.php" class="<?= $current_page=='klien.php'?'active':'' ?>">
      <span class="nav-icon">🏢</span> Data Klien
    </a>
  </div>

  <div class="sidebar-section">Monitoring</div>
  <div class="nav-item">
    <a href="progres.php" class="<?= $current_page=='progres.php'?'active':'' ?>">
      <span class="nav-icon">📊</span> Progres Proyek
    </a>
  </div>
  <div class="nav-item">
    <a href="laporan.php" class="<?= $current_page=='laporan.php'?'active':'' ?>">
      <span class="nav-icon">📄</span> Laporan
    </a>
  </div>

  <?php if ($_SESSION['role'] == 'admin'): ?>
  <div class="sidebar-section">Admin</div>
  <div class="nav-item">
    <a href="users.php" class="<?= $current_page=='users.php'?'active':'' ?>">
      <span class="nav-icon">👥</span> Manajemen User
    </a>
  </div>
  <?php endif; ?>

  <div class="sidebar-footer">
    Logged in as:<br>
    <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>
    <a href="logout.php">⏏ Logout</a>
  </div>
</div>

<!-- TOPBAR -->
<div class="topbar" id="topbar">
  <button class="toggle-btn" onclick="toggleSidebar()">☰</button>
  <div class="search-wrap">
    <span style="color:rgba(255,255,255,0.4)">🔍</span>
    <input type="text" placeholder="Search for..." id="globalSearch"/>
    <button>›</button>
  </div>
  <div class="user-badge">👤 <?= htmlspecialchars($_SESSION['nama']) ?> ▾</div>
</div>

<!-- CONFIRM DIALOG -->
<div class="confirm-overlay" id="confirmOverlay">
  <div class="confirm-box">
    <div class="confirm-icon">⚠️</div>
    <h5 id="confirmTitle">Konfirmasi Hapus</h5>
    <p id="confirmMsg">Apakah Anda yakin ingin menghapus data ini?</p>
    <div class="confirm-btns">
      <button class="btn btn-secondary" onclick="closeConfirm()">Batal</button>
      <button class="btn btn-danger" id="confirmOkBtn">Ya, Hapus</button>
    </div>
  </div>
</div>

<script>
function toggleSidebar() {
  const s = document.getElementById('sidebar');
  const m = document.querySelector('.main');
  const t = document.getElementById('topbar');
  const hidden = s.style.transform === 'translateX(-100%)' || (window.innerWidth<=768 && !s._open);
  if (hidden) {
    s.style.transform = 'translateX(0)'; s._open = true;
    if (window.innerWidth > 768) { m.style.marginLeft = '220px'; t.style.left = '220px'; }
  } else {
    s.style.transform = 'translateX(-100%)'; s._open = false;
    m.style.marginLeft = '0'; t.style.left = '0';
  }
}

let confirmCallback = null;
function showConfirm(title, msg, cb) {
  document.getElementById('confirmTitle').textContent = title;
  document.getElementById('confirmMsg').textContent = msg;
  confirmCallback = cb;
  document.getElementById('confirmOverlay').classList.add('show');
}
function closeConfirm() {
  document.getElementById('confirmOverlay').classList.remove('show');
  confirmCallback = null;
}
document.getElementById('confirmOkBtn').onclick = function() {
  if (confirmCallback) confirmCallback();
  closeConfirm();
};

function openModal(id) { document.getElementById(id).classList.add('show'); }
function closeModal(id) { document.getElementById(id).classList.remove('show'); }
document.querySelectorAll('.modal-overlay').forEach(m => {
  m.addEventListener('click', e => { if (e.target === m) m.classList.remove('show'); });
});

function sortTable(tableId, col) {
  const tb = document.getElementById(tableId).tBodies[0];
  const rows = Array.from(tb.rows);
  const asc = tb.dataset.sortCol == col && tb.dataset.sortDir == 'asc';
  rows.sort((a,b) => {
    const x = a.cells[col]?.textContent.trim() ?? '';
    const y = b.cells[col]?.textContent.trim() ?? '';
    return asc ? y.localeCompare(x,undefined,{numeric:true}) : x.localeCompare(y,undefined,{numeric:true});
  });
  rows.forEach(r => tb.appendChild(r));
  tb.dataset.sortCol = col; tb.dataset.sortDir = asc ? 'desc' : 'asc';
}

function filterTable(tableId, inputId) {
  const q = document.getElementById(inputId).value.toLowerCase();
  document.querySelectorAll('#'+tableId+' tbody tr').forEach(tr => {
    tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
}
</script>