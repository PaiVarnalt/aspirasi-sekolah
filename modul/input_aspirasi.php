<?php
require_once '../lib/conn.php';

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION['login'])){
    header("Location: ../index.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $judul        = $_POST['judul'];
    $nis          = $_SESSION['nis']; 
    $id_kategori  = $_POST['kategori'];
    $id_lokasi    = !empty($_POST['lokasi']) ? $_POST['lokasi'] : null;
    $isi          = $_POST['isi'];

    $namaFile = null;

    // ===== Upload Gambar =====
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] === 0){

        $folder = "../uploads/";
        if(!is_dir($folder)){
            mkdir($folder, 0777, true);
        }

        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if(in_array($ext, $allowed)){

            $namaFile = time() . "_" . rand(100,999) . "." . $ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], $folder . $namaFile);

        }
    }

    // ===== Insert =====
    $stmt = $conn->prepare("
        INSERT INTO input_aspirasi
        (judul, nis, id_kategori, id_lokasi, isi_aspirasi, bukti_gambar)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $judul,
        $nis,
        $id_kategori,
        $id_lokasi,
        $isi,
        $namaFile
    ]);

    $_SESSION['toast'] = "Aspirasi berhasil dikirim";
    header("Location: ../index.php?page=home");
    exit;
}