<?php
require 'db.php';
$page_title = 'Data Klien';
require 'includes/layout.php';

if ($_SESSION['role'] != 'admin') {
    echo '<script>alert("Akses ditolak!");location="dashboard.php"</script>'; exit;
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action == 'add') {
        $nm = mysqli_real_escape_string($conn,$_POST['nama_klien']);
        $al = mysqli_real_escape_string($conn,$_POST['alamat']);
        $tp = mysqli_real_escape_string($conn,$_POST['no_telp']);
        $em = mysqli_real_escape_string($conn,$_POST['email']);
        mysqli_query($conn,"INSERT INTO klien (nama_klien,alamat,no_telp,email) VALUES ('$nm','$al','$tp','$em')");
        $msg = '<div class="alert alert-success">✅ Klien berhasil ditambahkan!</div>';
    } elseif ($action == 'edit') {
        $id=(int)$_POST['id_klien'];
        $nm=mysqli_real_escape_string($conn,$_POST['nama_klien']);
        $al=mysqli_real_escape_string($conn,$_POST['alamat']);
        $tp=mysqli_real_escape_string($conn,$_POST['no_telp']);
        $em=mysqli_real_escape_string($conn,$_POST['email']);
        mysqli_query($conn,"UPDATE klien SET nama_klien='$nm',alamat='$al',no_telp='$tp',email='$em' WHERE id_klien=$id");
        $msg = '<div class="alert alert-success">✅ Klien berhasil diperbarui!</div>';
    } elseif ($action == 'delete') {
        $id=(int)$_POST['id_klien'];
        mysqli_query($conn,"DELETE FROM klien WHERE id_klien=$id");
        $msg = '<div class="alert alert-warning">🗑️ Klien berhasil dihapus!</div>';
    }
}

$kliens = mysqli_query($conn,"SELECT k.*,(SELECT COUNT(*) FROM proyek WHERE id_klien=k.id_klien) as jml_proyek FROM klien k ORDER BY nama_klien");
$total_klien = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM klien"))['t'];
?>

<div class="main">
  <div class="page-header"><div class="page-title">Data Klien</div></div>
  <div class="breadcrumb-bar"><a href="dashboard.php">Dashboard</a> › Data Klien</div>
  <?= $msg ?>

  <div class="stat-grid" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat-card blue">
      <div class="s-label">Total Klien</div>
      <div class="s-value"><?= $total_klien ?></div>
      <div class="s-footer">View Details <span>›</span></div>
    </div>
    <?php
    $aktif = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(DISTINCT id_klien) t FROM proyek WHERE status='On Going'"))['t'];
    $selesai_k = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(DISTINCT id_klien) t FROM proyek WHERE status='Selesai'"))['t'];
    ?>
    <div class="stat-card green">
      <div class="s-label">Klien Proyek Aktif</div>
      <div class="s-value"><?= $aktif ?></div>
      <div class="s-footer">View Details <span>›</span></div>
    </div>
    <div class="stat-card yellow">
      <div class="s-label">Klien Proyek Selesai</div>
      <div class="s-value"><?= $selesai_k ?></div>
      <div class="s-footer">View Details <span>›</span></div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div class="title">🏢 Daftar Klien</div>
      <button class="btn btn-primary btn-sm" onclick="openModal('modalTambah')">＋ Tambah Klien</button>
    </div>
    <div class="table-controls">
      <div style="display:flex;align-items:center;gap:8px">
        Show <select onchange="changeShow(this,'tKlien')" style="width:70px">
          <option>5</option><option selected>10</option><option>25</option>
        </select> entries
      </div>
      <div style="display:flex;align-items:center;gap:8px">
        Search: <input type="text" id="searchKlien" oninput="filterTable('tKlien','searchKlien')" placeholder="Cari..."/>
      </div>
    </div>
    <div style="overflow-x:auto">
      <table id="tKlien">
        <thead>
          <tr>
            <th onclick="sortTable('tKlien',0)"># <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tKlien',1)">Nama Klien <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tKlien',2)">Alamat <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tKlien',3)">No. Telp <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tKlien',4)">Email <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tKlien',5)">Jml Proyek <span class="sort-icon">↕</span></th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php $no=1; while($row=mysqli_fetch_assoc($kliens)): ?>
        <tr>
          <td><?=$no++?></td>
          <td><strong><?=htmlspecialchars($row['nama_klien'])?></strong></td>
          <td style="max-width:200px"><?=htmlspecialchars($row['alamat'])?></td>
          <td><?=htmlspecialchars($row['no_telp'])?></td>
          <td><?=htmlspecialchars($row['email'])?></td>
          <td><span class="badge badge-primary"><?=$row['jml_proyek']?> Proyek</span></td>
          <td>
            <div style="display:flex;gap:5px">
              <button class="btn btn-warning btn-sm" onclick='editKlien(<?=htmlspecialchars(json_encode($row))?>)'>✏️ Edit</button>
              <button class="btn btn-danger btn-sm" onclick="deleteKlien(<?=$row['id_klien']?>,'<?=addslashes($row['nama_klien'])?>')">🗑️</button>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    <div class="table-footer"><span id="tKlien-info">Menampilkan semua data</span></div>
  </div>
</div>

<!-- Modal Tambah -->
<div class="modal-overlay" id="modalTambah">
  <div class="modal-box">
    <div class="modal-header">
      <h5>➕ Tambah Klien Baru</h5>
      <button class="modal-close" onclick="closeModal('modalTambah')">×</button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="add">
      <div class="modal-body">
        <div class="form-grid col1">
          <div class="form-group">
            <label class="form-label">Nama Klien *</label>
            <input type="text" name="nama_klien" class="form-control" required placeholder="PT. / CV. ...">
          </div>
          <div class="form-group">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap..."></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">No. Telepon</label>
            <input type="text" name="no_telp" class="form-control" placeholder="021-...">
          </div>
          <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="email@domain.com">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambah')">Batal</button>
        <button type="submit" class="btn btn-primary">💾 Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal-overlay" id="modalEdit">
  <div class="modal-box">
    <div class="modal-header">
      <h5>✏️ Edit Klien</h5>
      <button class="modal-close" onclick="closeModal('modalEdit')">×</button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="edit">
      <input type="hidden" name="id_klien" id="ek_id">
      <div class="modal-body">
        <div class="form-grid col1">
          <div class="form-group">
            <label class="form-label">Nama Klien *</label>
            <input type="text" name="nama_klien" id="ek_nama" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" id="ek_alamat" class="form-control" rows="2"></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">No. Telepon</label>
            <input type="text" name="no_telp" id="ek_telp" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" id="ek_email" class="form-control">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modalEdit')">Batal</button>
        <button type="submit" class="btn btn-warning">💾 Update</button>
      </div>
    </form>
  </div>
</div>

<form id="deleteKlienForm" method="POST" style="display:none">
  <input type="hidden" name="action" value="delete">
  <input type="hidden" name="id_klien" id="deleteKlienId">
</form>

<script>
function editKlien(d) {
  document.getElementById('ek_id').value     = d.id_klien;
  document.getElementById('ek_nama').value   = d.nama_klien;
  document.getElementById('ek_alamat').value = d.alamat;
  document.getElementById('ek_telp').value   = d.no_telp;
  document.getElementById('ek_email').value  = d.email;
  openModal('modalEdit');
}
function deleteKlien(id, nama) {
  showConfirm('Hapus Klien','Hapus klien "'+nama+'"? Proyek terkait tidak akan ikut terhapus.',function(){
    document.getElementById('deleteKlienId').value = id;
    document.getElementById('deleteKlienForm').submit();
  });
}
function changeShow(sel,tableId){
  const n=parseInt(sel.value);
  const rows=document.querySelectorAll('#'+tableId+' tbody tr');
  rows.forEach((r,i)=>r.style.display=i<n?'':'none');
  document.getElementById(tableId+'-info').textContent='Menampilkan '+Math.min(n,rows.length)+' dari '+rows.length+' data';
}
</script>
</body></html>