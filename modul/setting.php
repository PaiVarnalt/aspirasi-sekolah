<?php
require_once "lib/conn.php";

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION['login'])){
    header("Location: index.php?page=login");
    exit;
}

$notif = "";

if($_SERVER['REQUEST_METHOD'] === "POST"){

    $nis = $_SESSION['nis'];
    $pass_lama = $_POST['password_lama'];
    $pass_baru = $_POST['password_baru'];
    $konfirmasi = $_POST['konfirmasi'];

    $stmt = $conn->prepare("SELECT password FROM siswa WHERE nis = ?");
    $stmt->execute([$nis]);
    $siswa = $stmt->fetch(PDO::FETCH_ASSOC);

    if($siswa && password_verify($pass_lama, $siswa['password'])){

        if($pass_baru === $konfirmasi){

            $hash = password_hash($pass_baru, PASSWORD_DEFAULT);

            $update = $conn->prepare("UPDATE siswa SET password=? WHERE nis=?");
            $update->execute([$hash, $nis]);

            $notif = "<div class='alert alert-success'>Password berhasil diubah</div>";

        } else {
            $notif = "<div class='alert alert-danger'>Konfirmasi password tidak sama</div>";
        }

    } else {
        $notif = "<div class='alert alert-danger'>Password lama salah</div>";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Pengaturan Akun</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
    body {
        background: #f8f9fa;
    }

    .card {
        border-radius: 16px;
    }
    </style>

</head>

<body>

    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-primary mb-0">
                <i class="bi bi-gear me-2"></i> Pengaturan Akun
            </h4>

            <a href="?page=home" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-5">

                <div class="card shadow border-0">
                    <div class="card-body p-4">

                        <?= $notif ?>

                        <form method="POST">

                            <div class="mb-3">
                                <label class="form-label">Password Lama</label>
                                <input type="password" name="password_lama" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password Baru</label>
                                <input type="password" name="password_baru" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Konfirmasi Password</label>
                                <input type="password" name="konfirmasi" class="form-control" required>
                            </div>

                            <button class="btn btn-primary w-100">
                                <i class="bi bi-save me-2"></i> Ubah Password
                            </button>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>