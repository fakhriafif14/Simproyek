<?php
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SIMPROYEK - PT. Ken Mandiri Teknik</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  body { background-color: #f0f2f5; }
  .sidebar { min-height: 100vh; background: linear-gradient(180deg, #0f3460 0%, #16213e 100%); width: 250px; position: fixed; top: 0; left: 0; z-index: 1000; transition: all 0.3s; }
  .sidebar .brand { padding: 20px 15px; border-bottom: 1px solid rgba(255,255,255,0.1); }
  .sidebar .nav-link { color: rgba(255,255,255,0.75); padding: 12px 20px; border-radius: 8px; margin: 2px 10px; transition: all 0.3s; }
  .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,0.15); color: white; }
  .sidebar .nav-link i { width: 25px; }
  .main-content { margin-left: 250px; padding: 20px; }
  .topbar { background: white; padding: 15px 25px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); display: flex; justify-content: space-between; align-items: center; }
  .stat-card { border-radius: 12px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: transform 0.3s; }
  .stat-card:hover { transform: translateY(-3px); }
  .table { background: white; border-radius: 10px; overflow: hidden; }
  .badge-planning { background-color: #6c757d; }
  .badge-ongoing { background-color: #0d6efd; }
  .badge-selesai { background-color: #198754; }
</style>
</head>
<body>