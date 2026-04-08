<?php
// dashboard.php
require 'db.php';
// Cek session
if (!isset($_SESSION['id_user'])) { header("Location: login.php"); exit; }

// Stats
$total_proyek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM proyek"))['t'];
$planning     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM proyek WHERE status='Planning'"))['t'];
$ongoing      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM proyek WHERE status='On Going'"))['t'];
$selesai      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM proyek WHERE status='Selesai'"))['t'];

// Proyek terbaru untuk tabel
$tabel = mysqli_query($conn, "
  SELECT p.*, k.nama_klien,
    (SELECT persentase FROM progres WHERE id_proyek=p.id_proyek ORDER BY tanggal_update DESC LIMIT 1) as progres_terakhir
  FROM proyek p
  LEFT JOIN klien k ON p.id_klien=k.id_klien
  ORDER BY p.created_at DESC
  LIMIT 10
");

// Data chart bulanan (proyek per bulan)
$chart_data = [];
for ($m = 1; $m <= 6; $m++) {
    $res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM proyek WHERE MONTH(created_at)=$m AND YEAR(created_at)=YEAR(NOW())"));
    $chart_data[] = $res['t'];
}
$chart_json = json_encode($chart_data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Dashboard – SIMPROYEK</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Inter', sans-serif; background: #f4f6f9; display: flex; min-height: 100vh; }

    /* ── SIDEBAR ── */
    .sidebar {
      width: 220px; min-height: 100vh;
      background: #212529;
      display: flex; flex-direction: column;
      position: fixed; top: 0; left: 0; z-index: 100;
    }
    .sidebar-brand {
      padding: 18px 20px;
      background: #1a1d20;
      display: flex; align-items: center; gap: 10px;
      border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    .sidebar-brand .icon {
      width: 32px; height: 32px; background: #1A73E8;
      border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px;
    }
    .sidebar-brand span { color: #fff; font-weight: 700; font-size: 15px; }

    .sidebar-section {
      padding: 18px 20px 6px;
      font-size: 10px; font-weight: 700;
      color: rgba(255,255,255,0.3);
      letter-spacing: 1.2px; text-transform: uppercase;
    }
    .nav-item a {
      display: flex; align-items: center; gap: 10px;
      padding: 10px 20px;
      color: rgba(255,255,255,0.6);
      text-decoration: none; font-size: 13.5px;
      transition: all .2s; border-left: 3px solid transparent;
    }
    .nav-item a:hover, .nav-item a.active {
      color: #fff; background: rgba(255,255,255,0.07);
      border-left-color: #1A73E8;
    }
    .nav-item a .nav-icon { font-size: 15px; width: 20px; text-align: center; }
    .nav-item.has-sub > a::after { content: '›'; margin-left: auto; font-size: 16px; }

    .sidebar-footer {
      margin-top: auto; padding: 16px 20px;
      border-top: 1px solid rgba(255,255,255,0.07);
      font-size: 11px; color: rgba(255,255,255,0.35);
    }
    .sidebar-footer strong { display: block; color: rgba(255,255,255,0.6); }

    /* ── TOPBAR ── */
    .topbar {
      position: fixed; top: 0; left: 220px; right: 0; height: 58px;
      background: #212529;
      display: flex; align-items: center;
      padding: 0 24px; gap: 14px; z-index: 99;
      border-bottom: 1px solid rgba(255,255,255,0.06);
    }
    .topbar .toggle-btn {
      background: none; border: none; color: rgba(255,255,255,0.6);
      font-size: 20px; cursor: pointer; padding: 4px 8px; border-radius: 6px;
    }
    .topbar .toggle-btn:hover { color: #fff; }
    .topbar .search-wrap {
      display: flex; align-items: center;
      background: rgba(255,255,255,0.08); border-radius: 8px;
      padding: 0 14px; gap: 8px; margin-left: auto;
    }
    .topbar .search-wrap input {
      background: none; border: none; outline: none;
      color: #fff; font-size: 13px; width: 180px;
      font-family: 'Inter', sans-serif; padding: 9px 0;
    }
    .topbar .search-wrap input::placeholder { color: rgba(255,255,255,0.35); }
    .topbar .search-wrap button {
      background: #1A73E8; border: none; border-radius: 6px;
      color: #fff; width: 30px; height: 30px; cursor: pointer; font-size: 13px;
    }
    .topbar .user-badge {
      display: flex; align-items: center; gap: 8px;
      color: rgba(255,255,255,0.75); font-size: 13px; cursor: pointer;
      padding: 6px 12px; border-radius: 8px;
      border: 1px solid rgba(255,255,255,0.1);
    }
    .topbar .user-badge:hover { background: rgba(255,255,255,0.07); }

    /* ── MAIN ── */
    .main {
      margin-left: 220px;
      padding: 80px 28px 40px;
      flex: 1; min-width: 0;
    }
    .page-title { font-size: 28px; font-weight: 700; color: #212529; margin-bottom: 4px; }
    .breadcrumb-bar {
      background: #fff; border: 1px solid #e9ecef;
      border-radius: 6px; padding: 10px 18px;
      font-size: 13px; color: #6c757d; margin-bottom: 24px;
    }

    /* ── STAT CARDS ── */
    .stat-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 20px; margin-bottom: 28px; }
    .stat-card {
      border-radius: 6px; padding: 22px 24px 0;
      color: #fff; overflow: hidden; position: relative;
    }
    .stat-card.blue   { background: #1A73E8; }
    .stat-card.yellow { background: #f4a100; }
    .stat-card.green  { background: #1cc88a; }
    .stat-card.red    { background: #e74a3b; }
    .stat-card .label { font-size: 13px; font-weight: 500; opacity: 0.9; margin-bottom: 6px; }
    .stat-card .value { font-size: 26px; font-weight: 700; margin-bottom: 14px; }
    .stat-card .footer-link {
      display: flex; align-items: center; justify-content: space-between;
      padding: 8px 0;
      border-top: 1px solid rgba(255,255,255,0.2);
      font-size: 12px; opacity: 0.85; text-decoration: none; color: #fff;
    }
    .stat-card .footer-link:hover { opacity: 1; }

    /* ── CHARTS ROW ── */
    .charts-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 28px; }
    .chart-card {
      background: #fff; border: 1px solid #e9ecef;
      border-radius: 6px; padding: 20px;
    }
    .chart-card .chart-title {
      display: flex; align-items: center; gap: 8px;
      font-size: 14px; font-weight: 600; color: #444;
      margin-bottom: 16px; padding-bottom: 12px;
      border-bottom: 1px solid #f0f0f0;
    }

    /* ── TABLE CARD ── */
    .table-card {
      background: #fff; border: 1px solid #e9ecef;
      border-radius: 6px; overflow: hidden;
    }
    .table-card .table-header {
      padding: 16px 20px;
      border-bottom: 1px solid #e9ecef;
      display: flex; align-items: center; gap: 8px;
      font-size: 14px; font-weight: 600; color: #444;
    }
    .table-controls {
      display: flex; align-items: center; justify-content: space-between;
      padding: 12px 20px; border-bottom: 1px solid #f0f0f0;
      font-size: 13px; color: #6c757d;
    }
    .table-controls select, .table-controls input {
      border: 1px solid #dee2e6; border-radius: 4px;
      padding: 4px 8px; font-size: 13px; font-family: 'Inter', sans-serif;
      outline: none;
    }
    .table-controls input:focus { border-color: #1A73E8; }

    table { width: 100%; border-collapse: collapse; }
    thead th {
      padding: 12px 16px; font-size: 13px; font-weight: 600;
      color: #495057; background: #f8f9fa;
      border-bottom: 2px solid #e9ecef;
      white-space: nowrap; cursor: pointer;
      user-select: none;
    }
    thead th:hover { background: #eff2f5; }
    thead th .sort-icon { color: #aaa; margin-left: 4px; font-size: 11px; }
    tbody td {
      padding: 13px 16px; font-size: 13px; color: #495057;
      border-bottom: 1px solid #f0f0f0;
    }
    tbody tr:hover { background: #f8f9fb; }
    tbody tr:last-child td { border-bottom: none; }

    .badge {
      display: inline-block; padding: 3px 10px;
      border-radius: 20px; font-size: 11px; font-weight: 600;
    }
    .badge-blue   { background: #e3f0fd; color: #1A73E8; }
    .badge-yellow { background: #fff3cd; color: #856404; }
    .badge-green  { background: #d1f2e4; color: #0a6640; }
    .badge-gray   { background: #e9ecef; color: #495057; }

    .progress-wrap { display: flex; align-items: center; gap: 8px; }
    .progress-bar-bg {
      flex: 1; height: 7px; background: #e9ecef; border-radius: 4px; overflow: hidden;
    }
    .progress-bar-fill { height: 100%; border-radius: 4px; background: #1A73E8; transition: width .3s; }
    .progress-label { font-size: 12px; color: #888; min-width: 32px; text-align: right; }

    @media (max-width: 1024px) {
      .stat-grid { grid-template-columns: repeat(2,1fr); }
      .charts-row { grid-template-columns: 1fr; }
    }
    @media (max-width: 768px) {
      .sidebar { transform: translateX(-100%); }
      .main, .topbar { margin-left: 0; left: 0; }
      .stat-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<!-- ── SIDEBAR ── -->
<div class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="icon">⚙️</div>
    <span>SIMPROYEK</span>
  </div>

  <div class="sidebar-section">Core</div>
  <div class="nav-item">
    <a href="dashboard.php" class="active">
      <span class="nav-icon">🏠</span> Dashboard
    </a>
  </div>

  <div class="sidebar-section">Interface</div>
  <div class="nav-item has-sub">
    <a href="proyek.php">
      <span class="nav-icon">📁</span> Data Proyek
    </a>
  </div>
  <div class="nav-item has-sub">
    <a href="klien.php">
      <span class="nav-icon">🏢</span> Data Klien
    </a>
  </div>

  <div class="sidebar-section">Monitoring</div>
  <div class="nav-item">
    <a href="progres.php">
      <span class="nav-icon">📊</span> Progres Proyek
    </a>
  </div>
  <div class="nav-item">
    <a href="laporan.php">
      <span class="nav-icon">📄</span> Laporan
    </a>
  </div>

  <?php if ($_SESSION['role'] == 'admin'): ?>
  <div class="sidebar-section">Admin</div>
  <div class="nav-item">
    <a href="users.php">
      <span class="nav-icon">👥</span> Manajemen User
    </a>
  </div>
  <?php endif; ?>

  <div class="sidebar-footer">
    Logged in as:<br>
    <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>
    <a href="logout.php" style="display:block;margin-top:8px;color:#e74a3b;font-size:11px;text-decoration:none;">⏏ Logout</a>
  </div>
</div>

<!-- ── TOPBAR ── -->
<div class="topbar">
  <button class="toggle-btn" onclick="toggleSidebar()">☰</button>
  <div class="search-wrap">
    <span style="color:rgba(255,255,255,0.4);font-size:14px;">🔍</span>
    <input type="text" placeholder="Search for..."/>
    <button>›</button>
  </div>
  <div class="user-badge">
    👤 <?= htmlspecialchars($_SESSION['nama']) ?> ▾
  </div>
</div>

<!-- ── MAIN ── -->
<div class="main">
  <div class="page-title">Dashboard</div>
  <div class="breadcrumb-bar">Dashboard</div>

  <!-- STAT CARDS -->
  <div class="stat-grid">
    <div class="stat-card blue">
      <div class="label">Total Proyek</div>
      <div class="value"><?= $total_proyek ?></div>
      <a href="proyek.php" class="footer-link">View Details <span>›</span></a>
    </div>
    <div class="stat-card yellow">
      <div class="label">Planning</div>
      <div class="value"><?= $planning ?></div>
      <a href="proyek.php?status=Planning" class="footer-link">View Details <span>›</span></a>
    </div>
    <div class="stat-card green">
      <div class="label">On Going</div>
      <div class="value"><?= $ongoing ?></div>
      <a href="proyek.php?status=On Going" class="footer-link">View Details <span>›</span></a>
    </div>
    <div class="stat-card red">
      <div class="label">Selesai</div>
      <div class="value"><?= $selesai ?></div>
      <a href="proyek.php?status=Selesai" class="footer-link">View Details <span>›</span></a>
    </div>
  </div>

  <!-- CHARTS -->
  <div class="charts-row">
    <div class="chart-card">
      <div class="chart-title">📈 Tren Proyek per Bulan</div>
      <canvas id="areaChart" height="130"></canvas>
    </div>
    <div class="chart-card">
      <div class="chart-title">📊 Proyek per Jenis Pekerjaan</div>
      <canvas id="barChart" height="130"></canvas>
    </div>
  </div>

  <!-- TABLE -->
  <div class="table-card">
    <div class="table-header">📋 DataTable – Daftar Proyek</div>
    <div class="table-controls">
      <div style="display:flex;align-items:center;gap:8px;">
        Show <select id="showEntries"><option>5</option><option selected>10</option><option>25</option></select> entries
      </div>
      <div style="display:flex;align-items:center;gap:8px;">
        Search: <input type="text" id="tableSearch" placeholder="" oninput="filterTable()"/>
      </div>
    </div>
    <table id="mainTable">
      <thead>
        <tr>
          <th onclick="sortTable(0)">Nama Proyek <span class="sort-icon">↕</span></th>
          <th onclick="sortTable(1)">Klien <span class="sort-icon">↕</span></th>
          <th onclick="sortTable(2)">Jenis <span class="sort-icon">↕</span></th>
          <th onclick="sortTable(3)">Tgl Mulai <span class="sort-icon">↕</span></th>
          <th onclick="sortTable(4)">Tgl Selesai <span class="sort-icon">↕</span></th>
          <th onclick="sortTable(5)">Progres <span class="sort-icon">↕</span></th>
          <th onclick="sortTable(6)">Status <span class="sort-icon">↕</span></th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($tabel)):
          $p = $row['progres_terakhir'] ?? 0;
          $status = $row['status'];
          $badgeClass = $status == 'On Going' ? 'badge-blue' : ($status == 'Selesai' ? 'badge-green' : 'badge-gray');
          $jenis = $row['jenis_pekerjaan'];
          $jenisClass = $jenis == 'Electrical' ? 'badge-yellow' : ($jenis == 'Mechanical' ? 'badge-blue' : 'badge-gray');
        ?>
        <tr>
          <td><strong><?= htmlspecialchars($row['nama_proyek']) ?></strong></td>
          <td><?= htmlspecialchars($row['nama_klien'] ?? '-') ?></td>
          <td><span class="badge <?= $jenisClass ?>"><?= $jenis ?></span></td>
          <td><?= date('Y/m/d', strtotime($row['tanggal_mulai'])) ?></td>
          <td><?= date('Y/m/d', strtotime($row['tanggal_selesai'])) ?></td>
          <td>
            <div class="progress-wrap">
              <div class="progress-bar-bg">
                <div class="progress-bar-fill" style="width:<?= $p ?>%;background:<?= $p>=100?'#1cc88a':($p>=50?'#1A73E8':'#f4a100') ?>"></div>
              </div>
              <span class="progress-label"><?= $p ?>%</span>
            </div>
          </td>
          <td><span class="badge <?= $badgeClass ?>"><?= $status ?></span></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
// ── Area Chart ──
const areaCtx = document.getElementById('areaChart').getContext('2d');
const months  = ['Jan','Feb','Mar','Apr','Mei','Jun'];
const chartData = <?= $chart_json ?>;
new Chart(areaCtx, {
  type: 'line',
  data: {
    labels: months,
    datasets: [{
      label: 'Jumlah Proyek',
      data: chartData,
      fill: true,
      backgroundColor: 'rgba(26,115,232,0.12)',
      borderColor: '#1A73E8',
      borderWidth: 2.5,
      pointBackgroundColor: '#1A73E8',
      pointRadius: 5,
      tension: 0.35
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: {
      y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f0f0f0' } },
      x: { grid: { display: false } }
    }
  }
});

// ── Bar Chart ──
const barCtx = document.getElementById('barChart').getContext('2d');
<?php
$mec = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM proyek WHERE jenis_pekerjaan='Mechanical'"))['t'];
$elc = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM proyek WHERE jenis_pekerjaan='Electrical'"))['t'];
$me  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM proyek WHERE jenis_pekerjaan='M&E'"))['t'];
?>
new Chart(barCtx, {
  type: 'bar',
  data: {
    labels: ['Mechanical','Electrical','M&E'],
    datasets: [{
      label: 'Jumlah',
      data: [<?= $mec ?>, <?= $elc ?>, <?= $me ?>],
      backgroundColor: ['rgba(26,115,232,0.75)','rgba(26,115,232,0.55)','rgba(26,115,232,0.35)'],
      borderColor: '#1A73E8',
      borderWidth: 1.5,
      borderRadius: 5
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: {
      y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f0f0f0' } },
      x: { grid: { display: false } }
    }
  }
});

// ── Table Filter ──
function filterTable() {
  const q = document.getElementById('tableSearch').value.toLowerCase();
  document.querySelectorAll('#mainTable tbody tr').forEach(tr => {
    tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
}

// ── Table Sort ──
function sortTable(col) {
  const tb = document.getElementById('mainTable').tBodies[0];
  const rows = Array.from(tb.rows);
  const asc = tb.dataset.sortCol == col && tb.dataset.sortDir == 'asc';
  rows.sort((a, b) => {
    const x = a.cells[col].textContent.trim();
    const y = b.cells[col].textContent.trim();
    return asc ? y.localeCompare(x, undefined, {numeric:true}) : x.localeCompare(y, undefined, {numeric:true});
  });
  rows.forEach(r => tb.appendChild(r));
  tb.dataset.sortCol = col;
  tb.dataset.sortDir = asc ? 'desc' : 'asc';
}

// ── Sidebar Toggle ──
function toggleSidebar() {
  const s = document.getElementById('sidebar');
  const m = document.querySelector('.main');
  const t = document.querySelector('.topbar');
  if (s.style.width === '0px' || s.style.transform === 'translateX(-100%)') {
    s.style.transform = 'translateX(0)';
    m.style.marginLeft = '220px';
    t.style.left = '220px';
  } else {
    s.style.transform = 'translateX(-100%)';
    m.style.marginLeft = '0';
    t.style.left = '0';
  }
}
</script>
</body>
</html>