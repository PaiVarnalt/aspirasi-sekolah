<?php
include "lib/conn.php";

/* ===============================
   QUERY DATA
=================================*/

// total aspirasi
$total = $conn->query("SELECT COUNT(*) FROM aspirasi")->fetchColumn();

// ambil data aspirasi join siswa + kategori
$data = $conn->prepare("
    SELECT a.*, 
           k.nama_kategori,
           l.nama_lokasi,
           s.nama
    FROM aspirasi a
    JOIN kategori k ON a.id_kategori = k.id_kategori
    LEFT JOIN lokasi l ON a.id_lokasi = l.id_lokasi
    JOIN siswa s ON a.nis = s.nis
    ORDER BY a.created_at DESC
    LIMIT 4
");
$data->execute();
$data = $data->fetchAll(PDO::FETCH_ASSOC);

// ambil kategori untuk dropdown
$kategori = $conn->query("SELECT * FROM kategori")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aspirasi Sekolahku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
    :root {
        --primary: #4f46e5;
        --dark: #3730a3;
        --soft: #f3f4f6;
    }

    body {
        font-family: 'Inter', 'Segoe UI', sans-serif;
        background: #f8fafc;
        overflow-x: hidden;
    }

    /* HERO */
    .hero-bg {
        background: linear-gradient(135deg, var(--primary), var(--dark));
        color: white;
        padding: 100px 0;
        position: relative;
        overflow: hidden;
    }

    .hero-bg::after {
        content: "";
        position: absolute;
        width: 500px;
        height: 500px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
        top: -150px;
        right: -150px;
    }

    /* TITLE */
    .section-title {
        font-weight: 700;
        margin-bottom: 40px;
        position: relative;
        display: inline-block;
    }

    .section-title::after {
        content: '';
        height: 4px;
        width: 100%;
        background: var(--primary);
        position: absolute;
        left: 0;
        bottom: -10px;
        border-radius: 2px;
    }

    /* CARD */
    .card {
        border: none;
        border-radius: 15px;
        transition: all .3s ease;
    }

    .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 35px rgba(0, 0, 0, 0.08);
    }

    /* STATUS BADGE */
    .badge {
        padding: 6px 12px;
        border-radius: 50px;
        font-size: 12px;
    }

    /* FORM */
    #formAspirasi .card {
        border-radius: 20px;
        transition: .3s;
    }

    #formAspirasi .card:focus-within {
        box-shadow: 0 10px 30px rgba(79, 70, 229, 0.2);
        transform: translateY(-4px);
    }

    /* BUTTON */
    .btn-primary {
        background: var(--primary);
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
    }

    .btn-primary:hover {
        background: var(--dark);
    }

    /* LIST */
    .aspirasi-item {
        transition: .3s ease;
    }

    .aspirasi-item.hide {
        opacity: 0;
        transform: scale(.95);
        display: none;
    }

    /* FOOTER */
    footer {
        background: #111827;
    }

    /* SCROLL REVEAL */
    .reveal {
        opacity: 0;
        transform: translateY(40px);
        transition: all .8s cubic-bezier(.2, .8, .2, 1);
    }

    .reveal.active {
        opacity: 1;
        transform: translateY(0);
    }

    /* HERO fade scale */
    .hero-bg {
        animation: heroFade 1.2s ease forwards;
    }

    @keyframes heroFade {
        from {
            opacity: 0;
            transform: scale(1.05);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    #tentang .list-group-item {
        color: #212529;
        background: transparent;
    }

    .feedback-box {
        background: #f8f9fa;
        border-left: 4px solid #0d6efd;
        border-radius: 8px;
    }
    .aspirasi-box {
        background: #f8f9fa;
        border-left: 4px solid #9f9f9f;
        border-radius: 8px;
    }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">ASPIRASI <span class="text-dark">SEKOLAHKU</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 pt-3 pt-lg-0">

                    <li class="nav-item">
                        <a class="nav-link" href="#tentang">Tentang</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#alur">Alur</a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-primary px-3" href="#formAspirasi">
                            Buat Aspirasi
                        </a>
                    </li>

                    <?php if(isset($_SESSION['login'])){ ?>

                    <li class="nav-item dropdown ms-lg-3">
                        <a class="nav-link dropdown-toggle fw-semibold" href="#" role="button"
                            data-bs-toggle="dropdown">
                            <?= $_SESSION['nama'] ?>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                            <li>
                                <a class="dropdown-item" href="?page=aspirasi_saya">
                                    <i class="bi bi-chat-dots me-2"></i> Aspirasi Saya
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="?page=setting">
                                    <i class="bi bi-gear me-2"></i> Setting
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a class="dropdown-item text-danger" href="?page=logout">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </a>
                            </li>

                        </ul>
                    </li>

                    <?php } else { ?>

                    <li class="nav-item ms-lg-3">
                        <a href="?page=login" class="btn btn-outline-primary px-3">
                            Login
                        </a>
                    </li>

                    <?php } ?>

                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero-bg text-center">
        <div class="container px-4">
            <h1 class="display-4 fw-bold">Aspirasi Sekolahku</h1>
            <p class="lead">Tuliskan aspirasi untuk sekolah!</p>
            <p class="lead">Total Aspirasi Masuk</p>
            <h2 id="counter" class="fw-bold"><?= $total ?></h2>

            <a href="#formAspirasi" class="btn btn-light mt-3">
                Buat Aspirasi
            </a>
        </div>
    </section>

    <!-- TENTANG -->
    <section id="tentang" class="py-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <h2 class="section-title reveal">Kenapa Harus Lewat Platform Ini?</h2>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item border-0 ps-0 reveal"><i
                                class="bi bi-check-circle text-primary me-2"></i> Proses cepat & transparan</li>
                        <li class="list-group-item border-0 ps-0 reveal"><i
                                class="bi bi-check-circle text-primary me-2"></i> Status bisa dipantau langsung</li>
                        <li class="list-group-item border-0 ps-0 reveal"><i
                                class="bi bi-check-circle text-primary me-2"></i> Bisa upload bukti foto</li>
                        <li class="list-group-item border-0 ps-0 reveal"><i
                                class="bi bi-check-circle text-primary me-2"></i> Semua aspirasi terdokumentasi</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="p-4 bg-light rounded shadow-sm reveal">
                        <h5 class="fw-bold"><i class="bi bi-shield-check text-primary me-2"></i> Sistem Terverifikasi
                        </h5>
                        <p class="small text-muted mb-0">Setiap laporan melalui tahap verifikasi sebelum diteruskan ke
                            pihak terkait.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ALUR -->
    <section id="alur" class="py-5 bg-light">
        <div class="container reveal">
            <h2 class="section-title mx-auto" style="width:fit-content;">Alur Pengajuan Aspirasi</h2>

            <div class="row mt-4 g-4">
                <div class="row">
                    <div class="col-md-3">
                        <div class="card card-hover p-3 reveal border-start border-primary border-4">
                            <h6 class="fw-bold">1. Kirim</h6>
                            <p class="small text-muted">Isi form dengan lengkap.</p>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card card-hover p-3 reveal border-start border-warning border-4">
                            <h6 class="fw-bold">2. Verifikasi</h6>
                            <p class="small text-muted">Admin melakukan pengecekan.</p>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card card-hover p-3 reveal border-start border-info border-4">
                            <h6 class="fw-bold">3. Diproses</h6>
                            <p class="small text-muted">Diteruskan ke pihak terkait.</p>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card card-hover p-3 reveal border-start border-success border-4">
                            <h6 class="fw-bold">4. Selesai</h6>
                            <p class="small text-muted">Aspirasi ditindaklanjuti.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FORM ASPIRASI -->
    <div class="container py-5">

        <h2 class="section-title mb-4">
            Kirim Aspirasi
        </h2>
        <div class="row g-4">
            <!-- FORM -->
            <div class="col-lg-8">

                <section id="formAspirasi" class="p-4 rounded-4 shadow-sm">

                    <?php if(isset($_SESSION['login'])){ ?>

                    <form action="modul/input_aspirasi.php" method="POST" enctype="multipart/form-data"
                        class="card p-4 shadow-sm">

                        <div class="mb-3">
                            <label class="form-label">Judul</label>
                            <input type="text" name="judul" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" id="kategoriSelect" class="form-select" required>

                                <option value="">Pilih kategori</option>

                                <?php foreach($kategori as $k){ ?>

                                <option value="<?= $k['id_kategori'] ?>">
                                    <?= $k['nama_kategori'] ?>
                                </option>

                                <?php } ?>

                            </select>
                        </div>

                        <div class="mb-3 d-none" id="lokasiWrapper">
                            <label class="form-label">Lokasi</label>

                            <select name="lokasi" id="lokasiSelect" class="form-select">
                                <option value="">Pilih lokasi</option>
                            </select>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Isi Aspirasi</label>

                            <textarea name="isi" class="form-control" rows="4" required></textarea>

                            <small class="text-muted">
                                Jelaskan aspirasi kamu secara jelas agar mudah diproses.
                            </small>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Upload Foto Bukti</label>
                            <input type="file" name="foto" class="form-control">

                            <small class="text-muted">
                                Opsional. Upload foto jika ada bukti pendukung.
                            </small>

                        </div>

                        <button class="btn btn-primary w-100">
                            <i class="bi bi-send me-1"></i>
                            Kirim Aspirasi
                        </button>

                    </form>

                    <?php } else { ?>

                    <div class="alert alert-warning text-center shadow-sm rounded-4 p-4">

                        <h6 class="fw-bold mb-2">
                            Kamu belum login
                        </h6>

                        <p class="mb-3 small">
                            Login dulu buat kirim aspirasi dan dukung aspirasi lainnya.
                        </p>

                        <a href="?page=login" class="btn btn-primary px-4">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Login Sekarang
                        </a>

                    </div>

                    <?php } ?>

                </section>

            </div>


            <!-- PANDUAN -->
            <div class="col-lg-4">

                <div class="card shadow-sm border-0 rounded-4">

                    <div class="card-body">

                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-info-circle text-primary me-2"></i>
                            Panduan Membuat Aspirasi
                        </h5>

                        <div class="d-flex mb-3">
                            <div class="me-3 text-primary fw-bold">1</div>
                            <div class="small">
                                Tulis <b>judul aspirasi</b> yang jelas agar mudah dipahami.
                            </div>
                        </div>

                        <div class="d-flex mb-3">
                            <div class="me-3 text-primary fw-bold">2</div>
                            <div class="small">
                                Pilih <b>kategori</b> sesuai dengan jenis aspirasi kamu.
                            </div>
                        </div>

                        <div class="d-flex mb-3">
                            <div class="me-3 text-primary fw-bold">3</div>
                            <div class="small">
                                Jika tersedia, pilih <b>lokasi kejadian</b> yang berkaitan.
                            </div>
                        </div>

                        <div class="d-flex mb-3">
                            <div class="me-3 text-primary fw-bold">4</div>
                            <div class="small">
                                Jelaskan masalah atau aspirasi kamu secara <b>detail dan jelas</b>.
                            </div>
                        </div>

                        <div class="d-flex">
                            <div class="me-3 text-primary fw-bold">5</div>
                            <div class="small">
                                Tambahkan <b>foto bukti</b> jika ada untuk memperkuat laporan.
                            </div>
                        </div>

                        <hr>

                        <div class="small text-muted">
                            <i class="bi bi-shield-check text-success me-1"></i>
                            Aspirasi akan diverifikasi oleh admin sebelum diproses.
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- LAPORAN PUBLIK -->
    <section id="laporan-publik" class="py-5 bg-white">
        <div class="container">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0">Aspirasi Terbaru</h2>

                <select id="sortSelect" class="form-select w-auto">
                    <option value="new">Terbaru</option>
                    <option value="old">Terlama</option>
                </select>

            </div>

            <div class="row g-3" id="aspirasiList">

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
                    <div class="card shadow-sm <?= $border ?> border-start border-4">
                        <div class="card-body ">

                            <span class="badge <?= $statusClass ?> mb-2">
                                <?= $row['status'] ?>
                            </span>

                            <h6 class="fw-bold mb-1">
                                <?= htmlspecialchars($row['judul']) ?>
                            </h6>

                            <p class="small text-muted mb-1">
                                <i class="bi bi-clock"></i>
                                <?= date('d M Y H:i', strtotime($row['created_at'])) ?>
                            </p>

                            <p class="small text-muted mb-2">
                                <?= $row['nama_kategori'] ?>
                    
                                <?php if(!empty($row['nama_lokasi'])){ ?>
                                • <?= $row['nama_lokasi'] ?>
                                <?php } ?>

                                • <?= $row['nama'] ?>
                            </p>

                            <div class="aspirasi-box p-2 small mt-2">
                            <p class="text mb-3">
                                <?= substr(htmlspecialchars($row['isi_aspirasi']),0,120) ?>
                            </p>
                            </div>

                            <?php if($row['bukti_gambar']){ ?>
                            <img src="uploads/<?= $row['bukti_gambar'] ?>" class="img-fluid rounded mb-2"
                                style="max-height:150px; object-fit:cover;">
                            <?php } ?>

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

            <div class="text-center mt-4">
                <a href="?page=semua_aspirasi" class="btn btn-outline-primary px-4 py-2 rounded-pill">
                    <i class="bi bi-list-ul me-2"></i> Lihat Semua Aspirasi
                </a>
            </div>

        </div>
    </section>

    <footer class="bg-dark text-white py-4 text-center">
        <small>&copy; 2026 Portal Aspirasi Digital</small>
    </footer>

    <?php if(isset($_SESSION['toast'])){ ?>
    <div class="toast align-items-center text-bg-success border-0 position-fixed bottom-0 end-0 m-4 show">
        <div class="d-flex">
            <div class="toast-body">
                <?= $_SESSION['toast']; ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto"
                onclick="this.parentElement.parentElement.remove()"></button>
        </div>
    </div>
    <?php unset($_SESSION['toast']); } ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const items = document.querySelectorAll(".aspirasi-item");

        items.forEach((el, i) => {
            el.style.opacity = 0;
            el.style.transform = "translateY(20px)";
            setTimeout(() => {
                el.style.transition = ".5s ease";
                el.style.opacity = 1;
                el.style.transform = "translateY(0)";
            }, i * 100);
        });
    });

    document.getElementById("sortSelect").addEventListener("change", function() {
        const list = document.getElementById("aspirasiList");
        const items = Array.from(document.querySelectorAll(".aspirasi-item"));

        items.sort((a, b) => {
            let dateA = new Date(a.dataset.date);
            let dateB = new Date(b.dataset.date);
            return this.value === "new" ? dateB - dateA : dateA - dateB;
        });

        list.innerHTML = "";
        items.forEach(item => list.appendChild(item));
    });

    function revealOnScroll() {
        const reveals = document.querySelectorAll(".reveal");

        reveals.forEach((el, index) => {
            const windowHeight = window.innerHeight;
            const elementTop = el.getBoundingClientRect().top;
            const visiblePoint = 100;

            if (elementTop < windowHeight - visiblePoint) {
                setTimeout(() => {
                    el.classList.add("active");
                }, index * 100);
            }
        });
    }

    window.addEventListener("scroll", revealOnScroll);
    window.addEventListener("load", revealOnScroll);

    const kategoriSelect = document.getElementById("kategoriSelect");
    const lokasiWrapper = document.getElementById("lokasiWrapper");
    const lokasiSelect = document.getElementById("lokasiSelect");

    kategoriSelect.addEventListener("change", function() {

        let idKategori = this.value;

        fetch("modul/get_lokasi.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "id_kategori=" + idKategori
            })
            .then(res => res.json())
            .then(data => {

                lokasiSelect.innerHTML = '<option value=""></option>';

                if (data.length > 0) {

                    data.forEach(item => {
                        lokasiSelect.innerHTML += `
                    <option value="${item.id_lokasi}">
                        ${item.nama_lokasi}
                    </option>
                `;
                    });

                    // munculin dengan fade
                    lokasiWrapper.classList.remove("d-none");
                    lokasiWrapper.style.opacity = 0;

                    let op = 0;
                    let fade = setInterval(() => {
                        if (op >= 1) {
                            clearInterval(fade);
                        }
                        lokasiWrapper.style.opacity = op;
                        op += 0.1;
                    }, 30);

                    lokasiSelect.setAttribute("required", "required");

                } else {

                    // kalau kosong → sembunyikan lagi
                    lokasiWrapper.classList.add("d-none");
                    lokasiSelect.removeAttribute("required");
                }

            });

    });
    </script>
</body>

</html>