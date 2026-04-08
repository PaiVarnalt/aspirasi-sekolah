<?php
session_start();
include "../lib/conn.php";

/* =========================
   BLOK AKSES MOBILE
========================= */
function isMobile() {
    return preg_match('/(android|iphone|ipad|ipod|mobile|windows phone)/i', $_SERVER['HTTP_USER_AGENT']);
}

if(isMobile()){
    echo "
    <div style='display:flex;height:100vh;justify-content:center;align-items:center;font-family:Arial;text-align:center;'>
        <div>
            <h2>Akses Ditolak</h2>
            <p>Panel Admin hanya bisa diakses melalui Desktop / Laptop.</p>
        </div>
    </div>
    ";
    exit;
}

/* =========================
   CEK SUDAH LOGIN
========================= */
if(isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit;
}

/* =========================
   PROSES LOGIN
========================= */
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if($username == "" || $password == ""){
        $error = "Username dan Password wajib diisi";
    } else {

        $stmt = $conn->prepare("SELECT * FROM admin WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if($admin){

            if(password_verify($password, $admin['password'])){

                $_SESSION['admin_id'] = $admin['id_admin'];
                $_SESSION['admin_username'] = $admin['username'];

                header("Location: index.php");
                exit;

            } else {
                $error = "Password salah";
            }

        } else {
            $error = "Username tidak ditemukan";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
    body {
        background-color: #f8f9fa;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .login-card {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        max-width: 900px;
        width: 100%;
    }

    .login-sidebar {
        background-color: #0d6efd;
        color: white;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }

    .login-form-container {
        background: white;
        padding: 50px;
    }

    .rocket-icon {
        font-size: 80px;
        margin-bottom: 20px;
    }

    .btn-primary {
        background-color: #0d6efd;
        border: none;
        padding: 10px 40px;
        border-radius: 30px;
        font-weight: 600;
    }

    .form-control {
        border: none;
        border-bottom: 1px solid #dee2e6;
        border-radius: 0;
        padding-left: 35px;
    }

    .form-control:focus {
        box-shadow: none;
        border-color: #0d6efd;
    }

    .input-group-text {
        background: transparent;
        border: none;
        position: absolute;
        z-index: 10;
        padding-left: 0;
        color: #6c757d;
    }
    </style>
</head>

<body>

    <div class="container">
        <div class="row login-card g-0 mx-auto">
            <div class="col-md-5 login-sidebar d-none d-md-flex">
                <div class="rocket-icon">
                    <i class="bi bi-rocket-takeoff-fill"></i>
                </div>
                <h2 class="fw-bold">Kelola Aspirasi</h2>
                <p class="small opacity-75">Sistem Administrasi Terpadu</p>
            </div>

            <div class="col-md-7 login-form-container">
                <h2 class="text-center mb-2 fw-bold" style="color: #444;">Admin Log in</h2>
                <p class="text-center text-muted small mb-4">Silakan masuk ke panel admin Anda</p>

                <?php if(isset($error)): ?>
                <div class="alert alert-danger text-center">
                    <?= $error ?>
                </div>
                <?php endif; ?>

                <form method="POST">

                    <div class="mb-4 position-relative">
                        <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="Username" required>
                    </div>

                    <div class="mb-4 position-relative">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>

                    <div class="text-center mb-4">
                        <button type="submit" class="btn btn-primary px-5">Log In</button>
                    </div>

                </form>

                <hr class="mt-5">
                <div class="text-muted" style="font-size: 11px;">
                    Rifqicode &copy; 2026
                </div>
            </div>
        </div>
    </div>


    <script>
    if (window.innerWidth <= 1024) {
        document.body.innerHTML = `
        <div style="
            display:flex;
            height:100vh;
            justify-content:center;
            align-items:center;
            font-family:Arial;
            text-align:center;
        ">
            <div>
                <h2>Akses Ditolak</h2>
                <p>Panel Admin hanya bisa diakses melalui Desktop / Laptop.</p>
            </div>
        </div>
    `;
    }
    </script>
</body>

</html>