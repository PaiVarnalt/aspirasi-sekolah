<?php
session_start();
include '../lib/conn.php';
include 'device_check.php';
if (!isset($_SESSION['admin_id'])) {
  header("Location: login.php"); // Jika bukan admin, kembali ke login
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Admin - Sistem Aspirasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
    body {
        background-color: #f4f7fe;
    }

    .sidebar {
        background-color: #0d6efd;
        min-height: 100vh;
        width: 240px;
        position: fixed;
        color: white;
        padding-top: 2rem;
    }

    .sidebar .brand {
        font-size: 1.4rem;
        font-weight: bold;
        padding-left: 2rem;
        margin-bottom: 3rem;
    }

    .sidebar a {
        display: block;
        padding: 12px 0 12px 2rem;
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: 0.3s;
    }

    .sidebar a.active {
        background: white;
        color: #0d6efd;
        border-radius: 30px 0 0 30px;
        font-weight: 600;
    }

    .main-content {
        margin-left: 240px;
        padding: 2rem;
    }

    .card-custom {
        border-radius: 15px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    .status-menunggu {
        background: #fff3cd;
        color: #856404;
    }

    .status-proses {
        background: #cfe2ff;
        color: #084298;
    }

    .status-selesai {
        background: #d1e7dd;
        color: #0f5132;
    }

    .badge-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
    }
    </style>
</head>

<body>

    <?php
include 'modul/sidebar.php'
?>

    <!-- Main -->
    <div class="main-content">

        <?php
    include 'modul/page.php'
    ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>