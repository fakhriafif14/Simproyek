<?php
require 'db.php';
$page_title = 'Monitoring Progres';
require 'includes/layout.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? 'add_progres';
    if ($action == 'add_progres') {
        $id_proyek = (int)$_POST['id_proyek'];
        $tgl       = $_POST['tanggal_update'];
        $persen    = (int)$_POST['persentase'];
        $ket       = mysqli_real_escape_string($conn,$_POST['keterangan']);
        mysqli_query($conn,"INSERT INTO progres (id_proyek,tanggal_update,persentase,keterangan) VALUES ($id_proyek,'$tgl',$persen,'$ket')");
        if ($persen >= 100)
            mysqli_query($conn,"UPDATE proyek SET status='Selesai' WHERE id_proyek=$id_proyek");
        elseif ($persen > 0)
            mysqli_query($conn,"UPDATE proyek SET status='On Going' WHERE id_proyek=$id_proyek");
        $msg = '<div class="alert alert-success">✅ Progres berhasil disimpan!</div>';
    } elseif ($action == 'delete_progres') {
        $id = (int)$_POST['id_progres'];
        mysqli_query($conn,"DELETE FROM progres WHERE id_progres=$id");
        $msg = '<div class="alert alert-warning">🗑️ Riwayat progres dihapus!</div>';
    }
}

$proyeks = mysqli_query($conn,"SELECT p.*,k.nama_klien,
  (SELECT persentase FROM progres WHERE id_proyek=p.id_proyek ORDER BY tanggal_update DESC LIMIT 1) as prog_last
  FROM proyek p LEFT JOIN klien k ON p.id_klien=k.id_klien ORDER BY p.status ASC, p.nama_proyek");

// Riwayat terbaru
$riwayat = mysqli_query($conn,"SELECT pr.*,p.nama_proyek FROM progres pr
  JOIN proyek p ON pr.id_proyek=p.id_proyek
  ORDER BY pr.created_at DESC LIMIT 20");
?>

<div class="main">
  <div class="page-header"><div class="page-title">Monitoring Progres</div></div>
  <div class="breadcrumb-bar"><a href="dashboard.php">Dashboard</a> › Monitoring Progres</div>
  <?= $msg ?>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">

    <!-- PROYEK CARDS -->
    <div>
      <div class="card">
        <div class="card-header"><div class="title">📋 Daftar Proyek</div></div>
        <div style="padding:14px;display:flex;flex-direction:column;gap:12px;max-height:600px;overflow-y:auto">
          <?php while($row=mysqli_fetch_assoc($proyeks)):
            $p=$row['prog_last']??0;
            $pc=$p>=100?'#1cc88a':($p>=50?'#1A73E8':'#f4a100');
            $bc=$row['status']=='On Going'?'primary':($row['status']=='Selesai'?'success':'secondary');
          ?>
          <div style="border:1px solid #e9ecef;border-radius:8px;padding:14px;transition:box-shadow .2s" onmouseover="this.style.boxShadow='0 4px 12px rgba(0,0,0,0.08)'" onmouseout="this.style.boxShadow='none'">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:8px">
              <div>
                <div style="font-weight:600;font-size:13.5px;color:#212529"><?=htmlspecialchars($row['nama_proyek'])?></div>
                <div style="font-size:12px;color:#888;margin-top:2px"><?=htmlspecialchars($row['nama_klien'])?></div>
              </div>
              <span class="badge badge-<?=$bc?>"><?=$row['status']?></span>
            </div>
            <div style="display:flex;justify-content:space-between;font-size:12px;color:#888;margin-bottom:6px">
              <span>📅 <?=date('d/m/Y',strtotime($row['tanggal_mulai']))?></span>
              <span>⏰ <?=date('d/m/Y',strtotime($row['tanggal_selesai']))?></span>
            </div>
            <div class="progress-wrap" style="margin-bottom:10px">
              <div class="progress-bar-bg" style="height:9px">
                <div class="progress-bar-fill" style="width:<?=$p?>%;background:<?=$pc?>"></div>
              </div>
              <span class="progress-label"><?=$p?>%</span>
            </div>
            <button class="btn btn-primary btn-sm" style="width:100%" onclick="openUpdateModal(<?=$row['id_proyek']?>,'<?=addslashes($row['nama_proyek'])?>',<?=$p?>)">
              📈 Update Progres
            </button>
          </div>
          <?php endwhile; ?>
        </div>
      </div>
    </div>

    <!-- RIWAYAT -->
    <div>
      <div class="card">
        <div class="card-header"><div class="title">📜 Riwayat Update Terbaru</div></div>
        <div class="table-controls">
          <div></div>
          <div style="display:flex;align-items:center;gap:8px">
            Search: <input type="text" id="searchRiwayat" oninput="filterTable('tRiwayat','searchRiwayat')" placeholder="Cari..."/>
          </div>
        </div>
        <div style="overflow-x:auto;max-height:540px;overflow-y:auto">
          <table id="tRiwayat">
            <thead>
              <tr>
                <th>Proyek</th>
                <th onclick="sortTable('tRiwayat',1)">Tanggal <span class="sort-icon">↕</span></th>
                <th onclick="sortTable('tRiwayat',2)">% <span class="sort-icon">↕</span></th>
                <th>Keterangan</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
            <?php while($r=mysqli_fetch_assoc($riwayat)):
              $pc=$r['persentase']>=100?'success':($r['persentase']>=50?'primary':'warning');
            ?>
            <tr>
              <td style="max-width:140px"><small><?=htmlspecialchars($r['nama_proyek'])?></small></td>
              <td><small><?=date('d/m/Y',strtotime($r['tanggal_update']))?></small></td>
              <td><span class="badge badge-<?=$pc?>"><?=$r['persentase']?>%</span></td>
              <td style="max-width:160px"><small><?=htmlspecialchars($r['keterangan'])?></small></td>
              <td>
                <?php if($_SESSION['role']=='admin'): ?>
                <button class="btn btn-danger btn-sm" onclick="deleteProgres(<?=$r['id_progres']?>)">🗑️</button>
                <?php endif; ?>
              </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Update Progres -->
<div class="modal-overlay" id="modalProgres">
  <div class="modal-box">
    <div class="modal-header">
      <h5>📈 Update Progres Proyek</h5>
      <button class="modal-close" onclick="closeModal('modalProgres')">×</button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="add_progres">
      <input type="hidden" name="id_proyek" id="prog_id">
      <div class="modal-body">
        <div class="form-grid col1">
          <div class="form-group">
            <label class="form-label">Proyek</label>
            <input type="text" id="prog_nama" class="form-control" readonly style="background:#f0f0f0">
          </div>
          <div class="form-group">
            <label class="form-label">Tanggal Update *</label>
            <input type="date" name="tanggal_update" class="form-control" value="<?=date('Y-m-d')?>" required>
          </div>
          <div class="form-group">
            <label class="form-label">Persentase Progres: <strong id="persen_val" style="color:#1A73E8">0</strong>%</label>
            <input type="range" name="persentase" id="persen_range" class="form-control" min="0" max="100" value="0"
              style="padding:4px 0;background:transparent;border:none;cursor:pointer"
              oninput="document.getElementById('persen_val').textContent=this.value">
            <div style="display:flex;justify-content:space-between;font-size:11px;color:#aaa;margin-top:2px">
              <span>0%</span><span>50%</span><span>100%</span>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Keterangan Pekerjaan *</label>
            <textarea name="keterangan" class="form-control" rows="3" required placeholder="Deskripsikan pekerjaan yang telah dilakukan..."></textarea>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modalProgres')">Batal</button>
        <button type="submit" class="btn btn-primary">💾 Simpan Progres</button>
      </div>
    </form>
  </div>
</div>

<form id="deleteProgresForm" method="POST" style="display:none">
  <input type="hidden" name="action" value="delete_progres">
  <input type="hidden" name="id_progres" id="deleteProgresId">
</form>

<script>
function openUpdateModal(id, nama, persen) {
  document.getElementById('prog_id').value = id;
  document.getElementById('prog_nama').value = nama;
  document.getElementById('persen_range').value = persen;
  document.getElementById('persen_val').textContent = persen;
  openModal('modalProgres');
}
function deleteProgres(id) {
  showConfirm('Hapus Riwayat','Hapus riwayat progres ini?',function(){
    document.getElementById('deleteProgresId').value = id;
    document.getElementById('deleteProgresForm').submit();
  });
}
</script>
</body></html>