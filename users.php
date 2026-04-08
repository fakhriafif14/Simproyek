<?php
require 'db.php';
$page_title = 'Manajemen User';
require 'includes/layout.php';

if ($_SESSION['role'] != 'admin') {
    echo '<script>alert("Akses ditolak!");location="dashboard.php"</script>'; exit;
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action == 'add') {
        $nm = mysqli_real_escape_string($conn,$_POST['nama']);
        $un = mysqli_real_escape_string($conn,$_POST['username']);
        $pw = MD5($_POST['password']);
        $rl = $_POST['role'];
        $chk = mysqli_fetch_assoc(mysqli_query($conn,"SELECT id_user FROM users WHERE username='$un'"));
        if ($chk)
            $msg = '<div class="alert alert-danger">❌ Username sudah digunakan!</div>';
        else {
            mysqli_query($conn,"INSERT INTO users (nama,username,password,role) VALUES ('$nm','$un','$pw','$rl')");
            $msg = '<div class="alert alert-success">✅ User berhasil ditambahkan!</div>';
        }
    } elseif ($action == 'edit') {
        $id=(int)$_POST['id_user'];
        $nm=mysqli_real_escape_string($conn,$_POST['nama']);
        $un=mysqli_real_escape_string($conn,$_POST['username']);
        $rl=$_POST['role'];
        // cek username unik (selain diri sendiri)
        $chk=mysqli_fetch_assoc(mysqli_query($conn,"SELECT id_user FROM users WHERE username='$un' AND id_user!=$id"));
        if ($chk)
            $msg='<div class="alert alert-danger">❌ Username sudah digunakan user lain!</div>';
        else {
            mysqli_query($conn,"UPDATE users SET nama='$nm',username='$un',role='$rl' WHERE id_user=$id");
            $msg='<div class="alert alert-success">✅ Data user diperbarui!</div>';
        }
    } elseif ($action == 'change_password') {
        $id=(int)$_POST['id_user'];
        $pw_old=MD5($_POST['password_old']);
        $pw_new=$_POST['password_new'];
        $pw_cfm=$_POST['password_confirm'];
        $chk=mysqli_fetch_assoc(mysqli_query($conn,"SELECT id_user FROM users WHERE id_user=$id AND password='$pw_old'"));
        if (!$chk)
            $msg='<div class="alert alert-danger">❌ Password lama salah!</div>';
        elseif ($pw_new!==$pw_cfm)
            $msg='<div class="alert alert-danger">❌ Konfirmasi password tidak cocok!</div>';
        elseif (strlen($pw_new)<6)
            $msg='<div class="alert alert-danger">❌ Password minimal 6 karakter!</div>';
        else {
            mysqli_query($conn,"UPDATE users SET password=MD5('".mysqli_real_escape_string($conn,$pw_new)."') WHERE id_user=$id");
            $msg='<div class="alert alert-success">✅ Password berhasil diubah!</div>';
        }
    } elseif ($action == 'delete') {
        $id=(int)$_POST['id_user'];
        if ($id==$_SESSION['id_user'])
            $msg='<div class="alert alert-danger">❌ Tidak bisa menghapus akun sendiri!</div>';
        else {
            mysqli_query($conn,"DELETE FROM users WHERE id_user=$id");
            $msg='<div class="alert alert-warning">🗑️ User berhasil dihapus!</div>';
        }
    }
}

$users = mysqli_query($conn,"SELECT * FROM users ORDER BY role,nama");
$total_u = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM users"))['t'];
$total_admin = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM users WHERE role='admin'"))['t'];
$total_mgr = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM users WHERE role='manager'"))['t'];
?>

<div class="main">
  <div class="page-header"><div class="page-title">Manajemen User</div></div>
  <div class="breadcrumb-bar"><a href="dashboard.php">Dashboard</a> › Manajemen User</div>
  <?= $msg ?>

  <div class="stat-grid" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat-card blue">
      <div class="s-label">Total User</div>
      <div class="s-value"><?=$total_u?></div>
      <div class="s-footer">Semua akun <span>›</span></div>
    </div>
    <div class="stat-card red">
      <div class="s-label">Admin</div>
      <div class="s-value"><?=$total_admin?></div>
      <div class="s-footer">Akses penuh <span>›</span></div>
    </div>
    <div class="stat-card green">
      <div class="s-label">Manager</div>
      <div class="s-value"><?=$total_mgr?></div>
      <div class="s-footer">Akses terbatas <span>›</span></div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div class="title">👥 Daftar User Sistem</div>
      <button class="btn btn-primary btn-sm" onclick="openModal('modalTambah')">＋ Tambah User</button>
    </div>
    <div class="table-controls">
      <div style="display:flex;align-items:center;gap:8px">
        Show <select onchange="changeShow(this,'tUsers')" style="width:70px">
          <option>5</option><option selected>10</option><option>25</option>
        </select> entries
      </div>
      <div style="display:flex;align-items:center;gap:8px">
        Search: <input type="text" id="searchUsers" oninput="filterTable('tUsers','searchUsers')" placeholder="Cari..."/>
      </div>
    </div>
    <div style="overflow-x:auto">
      <table id="tUsers">
        <thead>
          <tr>
            <th onclick="sortTable('tUsers',0)"># <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tUsers',1)">Nama <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tUsers',2)">Username <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tUsers',3)">Role <span class="sort-icon">↕</span></th>
            <th onclick="sortTable('tUsers',4)">Dibuat <span class="sort-icon">↕</span></th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php $no=1; while($row=mysqli_fetch_assoc($users)):
          $isMe = $row['id_user']==$_SESSION['id_user'];
          $rc=$row['role']=='admin'?'danger':'success';
        ?>
        <tr>
          <td><?=$no++?></td>
          <td>
            <div style="display:flex;align-items:center;gap:8px">
              <div style="width:32px;height:32px;border-radius:50%;background:<?=$row['role']=='admin'?'#e74a3b':'#1A73E8'?>;display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px;font-weight:700">
                <?=strtoupper(substr($row['nama'],0,1))?>
              </div>
              <div>
                <div style="font-weight:600"><?=htmlspecialchars($row['nama'])?></div>
                <?php if($isMe): ?><div style="font-size:11px;color:#1A73E8">● Anda</div><?php endif; ?>
              </div>
            </div>
          </td>
          <td><code style="background:#f4f6f9;padding:3px 8px;border-radius:4px;font-size:12px"><?=htmlspecialchars($row['username'])?></code></td>
          <td><span class="badge badge-<?=$rc?>"><?=strtoupper($row['role'])?></span></td>
          <td><?=date('d/m/Y',strtotime($row['created_at']))?></td>
          <td>
            <div style="display:flex;gap:5px;flex-wrap:wrap">
              <button class="btn btn-warning btn-sm" onclick='editUser(<?=htmlspecialchars(json_encode($row))?>)'>✏️ Edit</button>
              <button class="btn btn-secondary btn-sm" onclick="openChangePassword(<?=$row['id_user']?>,'<?=addslashes($row['nama'])?>')">🔑 Password</button>
              <?php if(!$isMe): ?>
              <button class="btn btn-danger btn-sm" onclick="deleteUser(<?=$row['id_user']?>,'<?=addslashes($row['nama'])?>')">🗑️</button>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    <div class="table-footer"><span id="tUsers-info">Menampilkan semua data</span></div>
  </div>
</div>

<!-- Modal Tambah User -->
<div class="modal-overlay" id="modalTambah">
  <div class="modal-box">
    <div class="modal-header">
      <h5>➕ Tambah User Baru</h5>
      <button class="modal-close" onclick="closeModal('modalTambah')">×</button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="add">
      <div class="modal-body">
        <div class="form-grid col1">
          <div class="form-group">
            <label class="form-label">Nama Lengkap *</label>
            <input type="text" name="nama" class="form-control" required placeholder="Nama lengkap user">
          </div>
          <div class="form-group">
            <label class="form-label">Username *</label>
            <input type="text" name="username" class="form-control" required placeholder="Username unik">
          </div>
          <div class="form-group">
            <label class="form-label">Password * <small style="color:#aaa">(min. 6 karakter)</small></label>
            <input type="password" name="password" class="form-control" required minlength="6">
          </div>
          <div class="form-group">
            <label class="form-label">Role *</label>
            <select name="role" class="form-control">
              <option value="admin">Admin (Akses Penuh)</option>
              <option value="manager" selected>Manager (Akses Terbatas)</option>
            </select>
          </div>
        </div>
        <div style="margin-top:14px;padding:12px;background:#fff3cd;border-radius:6px;font-size:12px;color:#664d03">
          ℹ️ <strong>Admin</strong>: Akses penuh (tambah, edit, hapus semua data)<br>
          ℹ️ <strong>Manager</strong>: Hanya bisa lihat dan update progres proyek
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambah')">Batal</button>
        <button type="submit" class="btn btn-primary">💾 Simpan User</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit User -->
<div class="modal-overlay" id="modalEdit">
  <div class="modal-box">
    <div class="modal-header">
      <h5>✏️ Edit User</h5>
      <button class="modal-close" onclick="closeModal('modalEdit')">×</button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="edit">
      <input type="hidden" name="id_user" id="eu_id">
      <div class="modal-body">
        <div class="form-grid col1">
          <div class="form-group">
            <label class="form-label">Nama Lengkap *</label>
            <input type="text" name="nama" id="eu_nama" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Username *</label>
            <input type="text" name="username" id="eu_username" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Role *</label>
            <select name="role" id="eu_role" class="form-control">
              <option value="admin">Admin</option>
              <option value="manager">Manager</option>
            </select>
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

<!-- Modal Ganti Password -->
<div class="modal-overlay" id="modalPassword">
  <div class="modal-box">
    <div class="modal-header">
      <h5>🔑 Ganti Password</h5>
      <button class="modal-close" onclick="closeModal('modalPassword')">×</button>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="change_password">
      <input type="hidden" name="id_user" id="cp_id">
      <div class="modal-body">
        <div class="form-group" style="margin-bottom:14px">
          <label class="form-label">User</label>
          <input type="text" id="cp_nama" class="form-control" readonly style="background:#f0f0f0">
        </div>
        <div class="form-grid col1">
          <div class="form-group">
            <label class="form-label">Password Lama *</label>
            <input type="password" name="password_old" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Password Baru * <small style="color:#aaa">(min. 6 karakter)</small></label>
            <input type="password" name="password_new" class="form-control" required minlength="6">
          </div>
          <div class="form-group">
            <label class="form-label">Konfirmasi Password Baru *</label>
            <input type="password" name="password_confirm" class="form-control" required minlength="6">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('modalPassword')">Batal</button>
        <button type="submit" class="btn btn-primary">🔑 Simpan Password</button>
      </div>
    </form>
  </div>
</div>

<form id="deleteUserForm" method="POST" style="display:none">
  <input type="hidden" name="action" value="delete">
  <input type="hidden" name="id_user" id="deleteUserId">
</form>

<script>
function editUser(d){
  document.getElementById('eu_id').value = d.id_user;
  document.getElementById('eu_nama').value = d.nama;
  document.getElementById('eu_username').value = d.username;
  document.getElementById('eu_role').value = d.role;
  openModal('modalEdit');
}
function openChangePassword(id, nama){
  document.getElementById('cp_id').value = id;
  document.getElementById('cp_nama').value = nama;
  openModal('modalPassword');
}
function deleteUser(id, nama){
  showConfirm('Hapus User','Hapus user "'+nama+'" dari sistem?',function(){
    document.getElementById('deleteUserId').value = id;
    document.getElementById('deleteUserForm').submit();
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