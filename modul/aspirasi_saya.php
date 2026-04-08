<?php
require_once "lib/conn.php";

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION['login'])){
    header("Location: index.php?page=login");
    exit;
}

$nis = $_SESSION['nis'];

$stmt = $conn->prepare("
    SELECT a.*, 
           k.nama_kategori,
           l.nama_lokasi
    FROM aspirasi a
    JOIN kategori k ON a.id_kategori = k.id_kategori
    LEFT JOIN lokasi l ON a.id_lokasi = l.id_lokasi
    WHERE a.nis = ?
    ORDER BY a.created_at DESC
");

$stmt->execute([$nis]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Aspirasi Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
    .aspirasi-card {
        border-left-width: 6px !important;
        border-radius: 14px;
        transition: all .25s ease;
    }

    .aspirasi-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
    }

    .aspirasi-title {
        font-size: 1.05rem;
    }

    .aspirasi-text {
        font-size: .9rem;
        line-height: 1.5;
    }

    .feedback-box {
        background: #f8f9fa;
        border-left: 4px solid #0d6efd;
        border-radius: 8px;
    }

    .badge-status {
        font-size: .75rem;
        padding: 6px 10px;
    }
    </style>
</head>

<body>


    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-primary mb-0">
                <i class="bi bi-chat-dots me-2"></i> Aspirasi Saya
            </h4>

            <a href="?page=home" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <?php if(count($data) == 0){ ?>
        <div class="alert alert-info shadow-sm">
            Kamu belum pernah mengirim aspirasi.
        </div>
        <?php } ?>

        <div class="row g-4">

            <?php foreach($data as $row){ 

$statusClass = "bg-warning";
if($row['status']=="Selesai") $statusClass="bg-success";
if($row['status']=="Menunggu") $statusClass="bg-secondary";

$border = '';

if ($row['status'] == 'Menunggu') {
    $border = 'border-secondary'; // abu
} elseif ($row['status'] == 'Proses') {
    $border = 'border-warning'; // kuning
} elseif ($row['status'] == 'Selesai') {
    $border = 'border-success'; // hijau
}
?>

            <div class="col-sm-12 col-md-6 aspirasi-item" data-date="<?= $row['created_at'] ?>">

                <div class="card shadow-sm <?= $border ?> aspirasi-card">

                    <div class="card-body d-flex flex-column gap-2">

                        <div class="d-flex justify-content-between align-items-center">

                            <span class="badge <?= $statusClass ?> badge-status">
                                <i class="bi bi-circle-fill me-1"></i>
                                <?= $row['status'] ?>
                            </span>

                            <small class="text-muted">
                                <i class="bi bi-clock"></i>
                                <?= date('d M Y H:i', strtotime($row['created_at'])) ?>
                            </small>

                        </div>

                        <h6 class="fw-semibold aspirasi-title">
                            <?= htmlspecialchars($row['judul']) ?>
                        </h6>

                        <p class="small text-muted mb-1">
                            <i class="bi bi-tag"></i>
                            <?= $row['nama_kategori'] ?>

                            <?php if(!empty($row['nama_lokasi'])){ ?>
                            • <i class="bi bi-geo-alt"></i> <?= $row['nama_lokasi'] ?>
                            <?php } ?>
                        </p>

                        <p class="aspirasi-text text-secondary">
                            <?= substr(htmlspecialchars($row['isi_aspirasi']),0,120) ?>...
                        </p>

                        <?php if(!empty($row['feedback'])){ ?>
                        <div class="feedback-box p-2 small mt-2">

                            <div class="fw-semibold text-primary mb-1">
                                <i class="bi bi-reply-fill"></i> Feedback Admin
                            </div>

                            <?= htmlspecialchars($row['feedback']) ?>

                        </div>
                        <?php } ?>

                    </div>
                </div>
            </div>

            <?php } ?>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>