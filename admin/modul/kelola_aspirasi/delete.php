<?php
$id = $_GET['id'] ?? null;

if(!$id){
    echo "<script>window.location='?page=aspirasi';</script>";
    exit;
}

/* =========================
   Ambil nama file dulu
========================= */
$stmt = $conn->prepare("SELECT bukti_gambar FROM aspirasi WHERE id_aspirasi = :id");
$stmt->execute([':id'=>$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if($data){

    // Hapus file kalau ada
    if(!empty($data['bukti_gambar'])){
        $filePath = "../../uploads/" . $data['bukti_gambar'];

        if(file_exists($filePath)){
            unlink($filePath);
        }
    }

    // Hapus data dari database
    $delete = $conn->prepare("DELETE FROM aspirasi WHERE id_aspirasi = :id");
    $delete->execute([':id'=>$id]);
}

echo "<script>window.location='?page=aspirasi';</script>";
exit;