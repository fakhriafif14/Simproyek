<?php
// search.php — API endpoint untuk global search
require 'db.php';
if (!isset($_SESSION['id_user'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');

$q = trim($_GET['q'] ?? '');
if (strlen($q) < 2) {
    echo json_encode(['results' => [], 'total' => 0]);
    exit;
}

$kw = '%' . mysqli_real_escape_string($conn, $q) . '%';
$results = [];

// ── 1. PROYEK ──
$rp = mysqli_query($conn, "
    SELECT p.id_proyek, p.nama_proyek, p.status, p.jenis_pekerjaan,
           k.nama_klien,
           (SELECT persentase FROM progres WHERE id_proyek=p.id_proyek ORDER BY tanggal_update DESC LIMIT 1) as prog
    FROM proyek p
    LEFT JOIN klien k ON p.id_klien = k.id_klien
    WHERE p.nama_proyek LIKE '$kw'
       OR p.deskripsi   LIKE '$kw'
       OR p.jenis_pekerjaan LIKE '$kw'
       OR k.nama_klien  LIKE '$kw'
       OR p.status      LIKE '$kw'
    ORDER BY p.created_at DESC
    LIMIT 6
");
while ($r = mysqli_fetch_assoc($rp)) {
    $results[] = [
        'type'     => 'proyek',
        'id'       => $r['id_proyek'],
        'title'    => $r['nama_proyek'],
        'subtitle' => $r['nama_klien'] ?? '-',
        'meta'     => $r['jenis_pekerjaan'],
        'status'   => $r['status'],
        'prog'     => $r['prog'] ?? 0,
        'url'      => 'proyek.php',
        'icon'     => '📁',
    ];
}

// ── 2. KLIEN ──
$rk = mysqli_query($conn, "
    SELECT k.id_klien, k.nama_klien, k.alamat, k.no_telp, k.email,
           (SELECT COUNT(*) FROM proyek WHERE id_klien=k.id_klien) as jml
    FROM klien k
    WHERE k.nama_klien LIKE '$kw'
       OR k.alamat     LIKE '$kw'
       OR k.email      LIKE '$kw'
       OR k.no_telp    LIKE '$kw'
    ORDER BY k.nama_klien
    LIMIT 4
");
while ($r = mysqli_fetch_assoc($rk)) {
    $results[] = [
        'type'     => 'klien',
        'id'       => $r['id_klien'],
        'title'    => $r['nama_klien'],
        'subtitle' => $r['alamat'] ?? '-',
        'meta'     => $r['jml'] . ' proyek',
        'status'   => '',
        'prog'     => null,
        'url'      => 'klien.php',
        'icon'     => '🏢',
    ];
}

// ── 3. PROGRES / RIWAYAT ──
$rpr = mysqli_query($conn, "
    SELECT pr.id_progres, pr.keterangan, pr.persentase, pr.tanggal_update,
           p.nama_proyek
    FROM progres pr
    JOIN proyek p ON pr.id_proyek = p.id_proyek
    WHERE pr.keterangan  LIKE '$kw'
       OR p.nama_proyek  LIKE '$kw'
    ORDER BY pr.tanggal_update DESC
    LIMIT 4
");
while ($r = mysqli_fetch_assoc($rpr)) {
    $results[] = [
        'type'     => 'progres',
        'id'       => $r['id_progres'],
        'title'    => $r['nama_proyek'],
        'subtitle' => $r['keterangan'],
        'meta'     => date('d/m/Y', strtotime($r['tanggal_update'])),
        'status'   => '',
        'prog'     => $r['persentase'],
        'url'      => 'progres.php',
        'icon'     => '📊',
    ];
}

// ── 4. USER (admin only) ──
if ($_SESSION['role'] === 'admin') {
    $ru = mysqli_query($conn, "
        SELECT id_user, nama, username, role
        FROM users
        WHERE nama     LIKE '$kw'
           OR username LIKE '$kw'
           OR role     LIKE '$kw'
        LIMIT 3
    ");
    while ($r = mysqli_fetch_assoc($ru)) {
        $results[] = [
            'type'     => 'user',
            'id'       => $r['id_user'],
            'title'    => $r['nama'],
            'subtitle' => '@' . $r['username'],
            'meta'     => strtoupper($r['role']),
            'status'   => $r['role'],
            'prog'     => null,
            'url'      => 'users.php',
            'icon'     => '👤',
        ];
    }
}

echo json_encode([
    'results' => $results,
    'total'   => count($results),
    'query'   => $q,
]);