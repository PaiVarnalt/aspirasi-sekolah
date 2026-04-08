<?php
include "../lib/koneksi.php";

// Total Aspirasi
$stmt = $conn->query("SELECT COUNT(*) as total FROM aspirasi");
$totalAspirasi = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Total Siswa
$stmt = $conn->query("SELECT COUNT(*) as total FROM siswa");
$totalSiswa = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Status Menunggu
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM aspirasi WHERE status = ?");
$stmt->execute(['menunggu']);
$totalMenunggu = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Status Proses
$stmt->execute(['proses']);
$totalProses = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Status Selesai
$stmt->execute(['selesai']);
$totalSelesai = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
        }

        .container {
            width: 90%;
            margin: 30px auto;
        }

        .card {
            display: inline-block;
            width: 23%;
            margin: 1%;
            padding: 20px;
            border-radius: 8px;
            color: white;
            text-align: center;
            font-size: 18px;
        }

        .blue { background: #3498db; }
        .green { background: #2ecc71; }
        .orange { background: #f39c12; }
        .red { background: #e74c3c; }
        .purple { background: #9b59b6; }

        h2 {
            margin: 0;
            font-size: 32px;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="card blue">
        <h2><?= $totalAspirasi ?></h2>
        Total Aspirasi
    </div>

    <div class="card green">
        <h2><?= $totalSiswa ?></h2>
        Total Siswa
    </div>

    <div class="card orange">
        <h2><?= $totalMenunggu ?></h2>
        Menunggu
    </div>

    <div class="card purple">
        <h2><?= $totalProses ?></h2>
        Diproses
    </div>

    <div class="card red">
        <h2><?= $totalSelesai ?></h2>
        Selesai
    </div>

</div>

</body>
</html>