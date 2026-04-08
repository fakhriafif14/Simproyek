<?php
require 'db.php';
$page_title = 'Data Proyek';
require 'includes/layout.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action == 'add') {
        $nm = mysqli_real_escape_string($conn, $_POST['nama_proyek']);
        $kl = (int)$_POST['id_klien'];
        $jp = mysqli_real_escape_string($conn, $_POST['jenis_pekerjaan']);
        $ds = mysqli_real_escape_string($conn, $_POST['deskripsi']);
        $tm = $_POST['tanggal_mulai'];
        $ts = $_POST['tanggal_selesai'];
        $st = mysqli_real_escape_string($conn, $_POST['status']);
        if (mysqli_query($conn, "INSERT INTO proyek (nama_proyek,id_klien,jenis_pekerjaan,deskripsi,tanggal_mulai,tanggal_selesai,status) VALUES ('$nm',$kl,'$jp','$ds','$tm','$ts','$st')"))
            $msg = '<div class="alert alert-success">✅ Proyek berhasil ditambahkan!</div>';
        else $msg = '<div class="alert alert-danger">❌ Gagal menambahkan proyek!</div>';

    } elseif ($action == 'edit') {
        $id = (int)$_POST['id_proyek'];
        $nm = mysqli_real_escape_string($conn, $_POST['nama_proyek']);
        $kl = (int)$_POST['id_klien'];
        $jp = mysqli_real_escape_string($conn, $_POST['jenis_pekerjaan']);
        $ds = mysqli_real_escape_string($conn, $_POST['deskripsi']);
        $tm = $_POST['tanggal_mulai'];
        $ts = $_POST['tanggal_selesai'];
        $st = mysqli_real_escape_string($conn, $_POST['status']);
        if (mysqli_query($conn, "UPDATE proyek SET nama_proyek='$nm',id_klien=$kl,jenis_pekerjaan='$jp',deskripsi='$ds',tanggal_mulai='$tm',tanggal_selesai='$ts',status='$st' WHERE id_proyek=$id"))
            $msg = '<div class="alert alert-success">✅ Proyek berhasil diperbarui!</div>';
        else $msg = '<div class="alert alert-danger">❌ Gagal memperbarui proyek!</div>';

    } elseif ($action == 'delete') {
        $id = (int)$_POST['id_proyek'];
        mysqli_query($conn, "DELETE FROM tim_proyek WHERE id_proyek=$id");
        mysqli_query($conn, "DELETE FROM progres WHERE id_proyek=$id");
        if (mysqli_query($conn, "DELETE FROM proyek WHERE id_proyek=$id"))
            $msg = '<div class="alert alert-warning">🗑️ Proyek berhasil dihapus!</div>';
    }
}

$filter_status = $_GET['status'] ?? '';
$filter_jenis  = $_GET['jenis']  ?? '';
$where = "WHERE 1=1";
if ($filter_status) $where .= " AND p.status='".mysqli_real_escape_string($conn,$filter_status)."'";
if ($filter_jenis)  $where .= " AND p.jenis_pekerjaan='".mysqli_real_escape_string($conn,$filter_jenis)."'";

$proyeks = mysqli_query($conn, "SELECT p.*,k.nama_klien,
  (SELECT persentase FROM progres WHERE id_proyek=p.id_proyek ORDER BY tanggal_update DESC LIMIT 1) as prog
  FROM proyek p LEFT JOIN klien k ON p.id_klien=k.id_klien $where ORDER BY p.created_at DESC");
$kliens = mysqli_query($conn, "SELECT * FROM klien ORDER BY nama_klien");

$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM proyek"))['t'];
$pl    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM proyek WHERE status='Planning'"))['t'];
$og    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM proyek WHERE status='On Going'"))['t'];
$sl    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM proyek WHERE status='Selesai'"))['t'];
?>

<div class="main">
  <div class="page-header">
    <div class="page-title">Data Proyek</div>
  </div>
  <div class="breadcrumb-bar">
    <a href="dashboard.php">Dashboard</a> › Data Proyek
    <?= $filter_status ? " › $filter_status" : '' ?>
  </div>

  <?= $msg ?>

  <!-- STAT CARDS -->
  <div class="stat-grid">
    <div class="stat-card blue">
      <div class="s-label">Total Proyek</div>
      <div class="s-value"><?= $total ?></div>
      <div class="s-footer" onclick="location='proyek.php'">View Details <span>›</span></div>
    </div>
    <div class="stat-card yellow">
      <div class="s-label">Planning</div>
      <div class="s-value"><?= $pl ?></div>
      <div class="s-footer" onclick="location='proyek.php?status=Planning'">View Details <span>›</span></div>
    </div>
    <div class="stat-card green">
      <div class="s-label">On Going</div>
      <div class="s-value"><?= $og ?></div>
      <div class="s-footer" onclick="location='proyek.php?status=On+Going'">View Details <span>›</span></div>
    </div>
    <div class="stat-card red">
      <div class="s-label">Selesai</div>
      <div class="s-value"><?= $sl ?></div>
      <div class="s-footer" onclick="location='proyek.php?status=Selesai'">View Details <span>›</span></div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div class="title">📁 Daftar Proyek</div>
      <?php if ($_SESSION['role']=='admin'): ?>
      <button class="btn btn-primary btn-sm" onclick="openModal('modalTambah')">＋ Tambah Proyek</button>
      <?php endif; ?>
    </div>

    <!-- Filter Bar -->
    <div style="padding:14px 20px;border-bottom:1px solid #f0f0f0;display:flex;gap:10px;flex-wrap:wrap;align-items:center">
      <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        <select name="status" class="form-control" style="width:auto" onchange="this.form.submit()">
          <option value="">Semua Status</option>
          <option <?= $filter_status=='Planning'?'selected':'' ?>>Planning</option>
          <option <?= $filter_status=='On Going'?'selected':'' ?>>On Going</option>
          <option <?= $filter_status=='Selesai'?'selected':'' ?>>Selesai</option>
        </select>
        <select name="jenis" class="form-control" style="width:auto" onchange="this.form.submit()">
          <option value="">Semua Jenis</option>
          <option <?= $filter_jenis=='Mechanical'?'selected':'' ?>>Mechanical</option>
          <option <?= $filter_jenis=='Electrical'?'selected':'' ?>>Electrical</option>
          <option <?= $filter_jenis=='M&E'?'selected':'' ?>>M&E</option>
        </select>
        <?php if($filter_status||$filter_jenis): ?>
        <a href="proyek.php" class="btn btn-secondary btn-sm">✕ Reset</a>
        <?php endif; ?>
      </form>
    </div>

    <div class="table-controls">
      <div style="display:flex;align-items:center;gap:8px">
        Show <select onchange="changeShow(this,'tProyek')" style="width:70px">
          <option>5</option><option selected>10</option><option>25</option><option>50</option>
        </select> entries
      </div>
      <div style="display:flex;align-items:center;gap:8px">
        Search: <input type="text" id="searchProyek" oninput="filterTable('tProyek','searchProyek')" placeholder="Cari..."/>
      </div>
    </div>

    <div class="card-body-flush" style="overflow-x:auto">
      <table id="tProyek">
        <thead>
          <tr>
            <th onclick="sortTable('tProyek',0)"># <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tProyek',1)">Nama Proyek <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tProyek',2)">Klien <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tProyek',3)">Jenis <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tProyek',4)">Tgl Mulai <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tProyek',5)">Tgl Selesai <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tProyek',6)">Progres <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tProyek',7)">Status <span class="sort-icon">↕</span></th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php $no=1; while($row=mysqli_fetch_assoc($proyeks)):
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
              <div class="progress-bar-bg">
                <div class="progress-bar-fill" style="width:<?=$p?>%;background:<?=$pc?>"></div>
              </div>
              <span class="progress-label"><?=$p?>%</span>
            </div>
          </td>
          <td><span class="badge badge-<?=$bc?>"><?=$row['status']?></span></td>
          <td>
            <div style="display:flex;gap:5px">
              <button class="btn btn-warning btn-sm" onclick='editProyek(<?=htmlspecialchars(json_encode($row))?>)'>✏️</button>
              <?php if($_SESSION['role']=='admin'): ?>
              <button class="btn btn-danger btn-sm" onclick="deleteProyek(<?=$row['id_proyek']?>,'<?=addslashes($row['nama_proyek'])?>')">🗑️</button>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    <div class="table-footer">
      <span id="tProyek-info">Menampilkan semua data</span>
    </div>
  </div>
</div>

<!-- Modal Tambah -->
<div class="modal-overlay" id="modalTambah">
  <div class="modal-box modal-lg">
    <div class="modal-header">
      <h5>➕ Tambah Proyek Baru</h5>
      <button class="modal-close" onclick="closeModal('modalTambah')">×</button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="add">
      <div class="modal-body">
        <div class="form-grid">
          <div class="form-group col-span-2">
            <label class="form-label">Nama Proyek *</label>
            <input type="text" name="nama_proyek" class="form-control" required placeholder="Masukkan nama proyek">
          </div>
          <div class="form-group">
            <label class="form-label">Klien *</label>
            <select name="id_klien" class="form-control" required>
              <option value="">-- Pilih Klien --</option>
              <?php mysqli_data_seek($kliens,0); while($k=mysqli_fetch_assoc($kliens)): ?>
              <option value="<?=$k['id_klien']?>"><?=htmlspecialchars($k['nama_klien'])?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Jenis Pekerjaan *</label>
            <select name="jenis_pekerjaan" class="form-control" required>
              <option>Mechanical</option>
              <option>Electrical</option>
              <option>M&E</option>
            </select>
          </div>
          <div class="form-group col-span-2">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi pekerjaan..."></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Tanggal Mulai *</label>
            <input type="date" name="tanggal_mulai" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Tanggal Selesai *</label>
            <input type="date" name="tanggal_selesai" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
              <option>Planning</option>
              <option>On Going</option>
              <option>Selesai</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambah')">Batal</button>
        <button type="submit" class="btn btn-primary">💾 Simpan Proyek</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal-overlay" id="modalEdit">
  <div class="modal-box modal-lg">
    <div class="modal-header">
      <h5>✏️ Edit Proyek</h5>
      <button class="modal-close" onclick="closeModal('modalEdit')">×</button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="edit">
      <input type="hidden" name="id_proyek" id="e_id">
      <div class="modal-body">
        <div class="form-grid">
          <div class="form-group col-span-2">
            <label class="form-label">Nama Proyek *</label>
            <input type="text" name="nama_proyek" id="e_nama" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Klien *</label>
            <select name="id_klien" id="e_klien" class="form-control" required>
              <?php mysqli_data_seek($kliens,0); while($k=mysqli_fetch_assoc($kliens)): ?>
              <option value="<?=$k['id_klien']?>"><?=htmlspecialchars($k['nama_klien'])?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Jenis Pekerjaan *</label>
            <select name="jenis_pekerjaan" id="e_jenis" class="form-control">
              <option>Mechanical</option><option>Electrical</option><option>M&E</option>
            </select>
          </div>
          <div class="form-group col-span-2">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" id="e_desc" class="form-control" rows="3"></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Tanggal Mulai *</label>
            <input type="date" name="tanggal_mulai" id="e_mulai" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Tanggal Selesai *</label>
            <input type="date" name="tanggal_selesai" id="e_selesai" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" id="e_status" class="form-control">
              <option>Planning</option><option>On Going</option><option>Selesai</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modalEdit')">Batal</button>
        <button type="submit" class="btn btn-warning">💾 Update Proyek</button>
      </div>
    </form>
  </div>
</div>

<!-- Hidden delete form -->
<form id="deleteForm" method="POST" style="display:none">
  <input type="hidden" name="action" value="delete">
  <input type="hidden" name="id_proyek" id="deleteId">
</form>

<script>
function editProyek(d) {
  document.getElementById('e_id').value    = d.id_proyek;
  document.getElementById('e_nama').value  = d.nama_proyek;
  document.getElementById('e_klien').value = d.id_klien;
  document.getElementById('e_jenis').value = d.jenis_pekerjaan;
  document.getElementById('e_desc').value  = d.deskripsi;
  document.getElementById('e_mulai').value  = d.tanggal_mulai;
  document.getElementById('e_selesai').value= d.tanggal_selesai;
  document.getElementById('e_status').value = d.status;
  openModal('modalEdit');
}
function deleteProyek(id, nama) {
  showConfirm('Hapus Proyek', 'Hapus proyek "'+nama+'" beserta semua data progresnya?', function(){
    document.getElementById('deleteId').value = id;
    document.getElementById('deleteForm').submit();
  });
}
function changeShow(sel, tableId) {
  const n = parseInt(sel.value);
  const rows = document.querySelectorAll('#'+tableId+' tbody tr');
  rows.forEach((r,i) => r.style.display = i < n ? '' : 'none');
  document.getElementById(tableId+'-info').textContent =
    'Menampilkan '+Math.min(n,rows.length)+' dari '+rows.length+' data';
}
</script>
<?php
$html = ''; // close body/html handled by footer
?>
</body></html>