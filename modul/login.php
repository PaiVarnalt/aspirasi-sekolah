<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "lib/conn.php";

$error = "";

if(isset($_POST['login'])){

    $nis = $_POST['nis'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM siswa WHERE nis = ?");
    $stmt->execute([$nis]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user){

        // kalau password sudah di-hash
        if(password_verify($password, $user['password'])){

            $_SESSION['login'] = true;
            $_SESSION['nis'] = $user['nis'];
            $_SESSION['nama'] = $user['nama'];

            header("Location: index.php");
            exit;

        } else {
            $error = "Password salah.";
        }

    } else {
        $error = "NIS tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #e9f2ff;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .main-card {
        background-color: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        max-width: 900px;
        width: 95%;
        min-height: 550px;
    }

    /* Sisi Kiri (Biru) */
    .left-panel {
        background-color: #1a73e8;
        color: white;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        position: relative;
    }

    /* Efek Ombak (Wave) di Tengah */
    .left-panel::after {
        content: "";
        position: absolute;
        right: -2px;
        top: 0;
        height: 100%;
        width: 60px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 1000' preserveAspectRatio='none'%3E%3Cpath d='M0,0 Q100,250 0,500 T0,1000 L100,1000 L100,0 Z' fill='white'/%3E%3C/svg%3E");
        background-size: cover;
    }

    .logo-circle {
        background-color: white;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }

    .logo-circle i {
        font-size: 40px;
        color: #1a73e8;
    }

    /* Sisi Kanan (Form) */
    .right-panel {
        padding: 50px;
    }

    .form-control {
        background-color: #f0f4ff;
        border: none;
        padding: 12px 15px;
        border-radius: 8px;
    }

    .btn-signup {
        background: linear-gradient(to right, #1a73e8, #1557b0);
        border: none;
        padding: 12px;
        font-weight: 600;
        border-radius: 8px;
    }

    .social-icons i {
        font-size: 1.5rem;
        margin: 0 10px;
        cursor: pointer;
        color: #555;
        transition: 0.3s;
    }

    .social-icons i:hover {
        color: #1a73e8;
    }

    .divider {
        display: flex;
        align-items: center;
        text-align: center;
        color: #aaa;
        margin: 20px 0;
    }

    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #eee;
    }

    .divider:not(:empty)::before {
        margin-right: .5em;
    }

    .divider:not(:empty)::after {
        margin-left: .5em;
    }

    .footer-links {
        position: absolute;
        bottom: 20px;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    </style>
</head>

<body>

    <div class="d-flex align-items-center justify-content-center vh-100" style="background: #f0f5ff;">

        <div class="card border-0 shadow-lg overflow-hidden" style="max-width: 850px; border-radius: 20px;">
            <div class="row g-0">

                <div class="col-md-5 d-none d-md-flex flex-column justify-content-center align-items-center text-center p-5 text-white position-relative"
                    style="background: #1a73e8;">
                    <p class="mb-1">Welcome to</p>
                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center mb-3"
                        style="width: 70px; height: 70px;">
                        <i class="bi bi-rocket-takeoff-fill text-primary fs-2"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Aspirasi Sekolahku</h4>
                    <p class="small opacity-75 px-2">
                        Suarakan Aspirasi Anda di sini
                    </p>

                    <div
                        style="position: absolute; right: -1px; top: 0; height: 100%; width: 40px; background: url('data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 100 1000\' preserveAspectRatio=\'none\'%3E%3Cpath d=\'M0,0 Q100,250 0,500 T0,1000 L100,1000 L100,0 Z\' fill=\'white\'/%3E%3C/svg%3E') center/cover;">
                    </div>
                </div>

                <div class="col-md-7 p-4 p-lg-5 bg-white">
                    <h3 class="fw-bold text-center mb-4">Login Siswa</h3>

                    <?php if($error){ ?>
                    <div class="alert alert-danger text-center">
                        <?= $error ?>
                    </div>
                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label small fw-bold">NIS</label>
                            <input type="text" name="nis" class="form-control border-0 px-3 py-2"
                                placeholder="Masukkan NIS" required style="background: #f1f4f9;">
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">Password</label>
                            <input type="password" name="password" class="form-control border-0 px-3 py-2"
                                placeholder="Masukkan password" required style="background: #f1f4f9;">
                        </div>

                        <button type="submit" name="login" class="btn btn-primary w-100 fw-bold py-2 shadow-sm"
                            style="background: linear-gradient(90deg, #1a73e8, #1557b0); border: none; border-radius: 8px;">
                            Login
                        </button>

                    </form>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>