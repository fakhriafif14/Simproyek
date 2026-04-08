<?php
require 'db.php';
$page_title = 'Laporan';
require 'includes/layout.php';

$filter_status = $_GET['status'] ?? '';
$filter_jenis  = $_GET['jenis']  ?? '';
$filter_dari   = $_GET['dari']   ?? '';
$filter_sampai = $_GET['sampai'] ?? '';

$where = "WHERE 1=1";
if ($filter_status) $where .= " AND p.status='".mysqli_real_escape_string($conn,$filter_status)."'";
if ($filter_jenis)  $where .= " AND p.jenis_pekerjaan='".mysqli_real_escape_string($conn,$filter_jenis)."'";
if ($filter_dari)   $where .= " AND p.tanggal_mulai>='$filter_dari'";
if ($filter_sampai) $where .= " AND p.tanggal_selesai<='$filter_sampai'";

$data = mysqli_query($conn,"SELECT p.*,k.nama_klien,
  (SELECT persentase FROM progres WHERE id_proyek=p.id_proyek ORDER BY tanggal_update DESC LIMIT 1) as prog
  FROM proyek p LEFT JOIN klien k ON p.id_klien=k.id_klien $where ORDER BY p.created_at DESC");

$stats = [];
foreach(['Planning','On Going','Selesai'] as $s)
    $stats[$s] = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM proyek WHERE status='$s'"))['t'];
$total_p = array_sum($stats);
$avg_prog = mysqli_fetch_assoc(mysqli_query($conn,"SELECT AVG(sub.prog) avg FROM (SELECT MAX(persentase) prog FROM progres GROUP BY id_proyek) sub"))['avg'] ?? 0;
?>

<div class="main">
  <div class="page-header"><div class="page-title">Laporan Proyek</div></div>
  <div class="breadcrumb-bar"><a href="dashboard.php">Dashboard</a> › Laporan</div>

  <!-- Stat summary -->
  <div class="stat-grid">
    <div class="stat-card blue">
      <div class="s-label">Total Proyek</div>
      <div class="s-value"><?=$total_p?></div>
      <div class="s-footer">Semua proyek <span>›</span></div>
    </div>
    <div class="stat-card yellow">
      <div class="s-label">Planning</div>
      <div class="s-value"><?=$stats['Planning']?></div>
      <div class="s-footer">Belum dimulai <span>›</span></div>
    </div>
    <div class="stat-card green">
      <div class="s-label">Selesai</div>
      <div class="s-value"><?=$stats['Selesai']?></div>
      <div class="s-footer">100% selesai <span>›</span></div>
    </div>
    <div class="stat-card red">
      <div class="s-label">Rata-rata Progres</div>
      <div class="s-value"><?=round($avg_prog)?>%</div>
      <div class="s-footer">Seluruh proyek <span>›</span></div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div class="title">📄 Laporan Manajemen Proyek</div>
      <button class="btn btn-success btn-sm" onclick="window.print()">🖨️ Cetak / PDF</button>
    </div>

    <!-- Filter -->
    <div style="padding:14px 20px;border-bottom:1px solid #f0f0f0;background:#fafafa">
      <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
        <div>
          <div style="font-size:11px;font-weight:600;color:#666;margin-bottom:4px">Status</div>
          <select name="status" class="form-control" style="width:130px">
            <option value="">Semua Status</option>
            <option <?=$filter_status=='Planning'?'selected':''?>>Planning</option>
            <option <?=$filter_status=='On Going'?'selected':''?>>On Going</option>
            <option <?=$filter_status=='Selesai'?'selected':''?>>Selesai</option>
          </select>
        </div>
        <div>
          <div style="font-size:11px;font-weight:600;color:#666;margin-bottom:4px">Jenis</div>
          <select name="jenis" class="form-control" style="width:130px">
            <option value="">Semua Jenis</option>
            <option <?=$filter_jenis=='Mechanical'?'selected':''?>>Mechanical</option>
            <option <?=$filter_jenis=='Electrical'?'selected':''?>>Electrical</option>
            <option <?=$filter_jenis=='M&E'?'selected':''?>>M&E</option>
          </select>
        </div>
        <div>
          <div style="font-size:11px;font-weight:600;color:#666;margin-bottom:4px">Tgl Mulai Dari</div>
          <input type="date" name="dari" class="form-control" value="<?=$filter_dari?>">
        </div>
        <div>
          <div style="font-size:11px;font-weight:600;color:#666;margin-bottom:4px">Sampai</div>
          <input type="date" name="sampai" class="form-control" value="<?=$filter_sampai?>">
        </div>
        <button type="submit" class="btn btn-primary">🔍 Filter</button>
        <a href="laporan.php" class="btn btn-secondary">✕ Reset</a>
      </form>
    </div>

    <div class="table-controls">
      <div style="display:flex;align-items:center;gap:8px">
        Show <select onchange="changeShow(this,'tLaporan')" style="width:70px">
          <option>10</option><option selected>25</option><option>50</option><option>100</option>
        </select> entries
      </div>
      <div style="display:flex;align-items:center;gap:8px">
        Search: <input type="text" id="searchLaporan" oninput="filterTable('tLaporan','searchLaporan')" placeholder="Cari..."/>
      </div>
    </div>

    <!-- Print Header -->
    <div class="print-only" style="display:none;text-align:center;padding:20px 0 10px">
      <h3 style="margin:0">PT. KEN MANDIRI TEKNIK</h3>
      <p style="margin:4px 0;font-size:13px">Laporan Manajemen Proyek Mechanical &amp; Electrical</p>
      <p style="font-size:12px;color:#666">Tanggal Cetak: <?=date('d F Y')?><?= ($filter_status||$filter_jenis)?" | Filter: ".implode(', ',array_filter([$filter_status,$filter_jenis])):'' ?></p>
      <hr style="margin:10px 0">
    </div>

    <div style="overflow-x:auto">
      <table id="tLaporan">
        <thead>
          <tr>
            <th onclick="sortTable('tLaporan',0)"># <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tLaporan',1)">Nama Proyek <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tLaporan',2)">Klien <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tLaporan',3)">Jenis <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tLaporan',4)">Tgl Mulai <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tLaporan',5)">Tgl Selesai <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tLaporan',6)">Progres <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tLaporan',7)">Status <span class="sort-icon">↕</span></th>
          </tr>
        </thead>
        <tbody>
        <?php $no=1; while($row=mysqli_fetch_assoc($data)):
          $p=$row['prog']??0;
          $bc=$row['status']=='On Going'?'primary':($row['status']=='Selesai'?'success':'secondary');
          $jc=$row['jenis_pekerjaan']=='Electrical'?'warning':($row['jenis_pekerjaan']=='Mechanical'?'info':'secondary');
          $pc=$p>=100?'#1cc88a':($p>=50?'#1A73E8':'#f4a100');
        ?>
        <tr>
          <td><?=$no++?></td>
          <td><strong><?=htmlspecialchars($row['nama_proyek'])?></strong></td>
          <td><?=htmlspecialchars($row['nama_klien']??'-')?></td>
          <td><span class="badge badge-<?=$jc?>"><?=$row['jenis_pekerjaan']?></span></td>
          <td><?=date('d/m/Y',strtotime($row['tanggal_mulai']))?></td>
          <td><?=date('d/m/Y',strtotime($row['tanggal_selesai']))?></td>
          <td>
            <div class="progress-wrap">
              <div class="progress-bar-bg"><div class="progress-bar-fill" style="width:<?=$p?>%;background:<?=$pc?>"></div></div>
              <span class="progress-label"><?=$p?>%</span>
            </div>
          </td>
          <td><span class="badge badge-<?=$bc?>"><?=$row['status']?></span></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    <div class="table-footer"><span id="tLaporan-info">Menampilkan semua data</span></div>
  </div>
</div>

<style>
@media print {
  .sidebar,.topbar,.card-header button,form,.table-controls { display:none!important; }
  .main { margin-left:0!important; padding-top:10px!important; }
  .print-only { display:block!important; }
  .breadcrumb-bar { display:none; }
  body { background:#fff; }
}
</style>
<script>
function changeShow(sel,tableId){
  const n=parseInt(sel.value);
  const rows=document.querySelectorAll('#'+tableId+' tbody tr');
  rows.forEach((r,i)=>r.style.display=i<n?'':'none');
  document.getElementById(tableId+'-info').textContent='Menampilkan '+Math.min(n,rows.length)+' dari '+rows.length+' data';
}
</script>
</body></html>