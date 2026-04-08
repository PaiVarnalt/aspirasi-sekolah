<?php
$id = $_GET['id'] ?? null;

if(!$id){
    echo "<div class='alert alert-danger'>ID tidak ditemukan</div>";
    exit;
}

$stmt = $conn->prepare("
    SELECT 
        a.*,
        s.nama,
        s.kelas,
        k.nama_kategori,
        l.nama_lokasi
    FROM aspirasi a
    LEFT JOIN siswa s ON a.nis = s.nis
    LEFT JOIN kategori k ON a.id_kategori = k.id_kategori
    LEFT JOIN lokasi l ON a.id_lokasi = l.id_lokasi
    WHERE a.id_aspirasi = :id
");

$stmt->execute([':id'=>$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$data){
    echo "<div class='alert alert-danger'>Data tidak ditemukan</div>";
    exit;
}

/* =========================
   PROSES UPDATE
========================= */
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $status   = $_POST['status'];
    $feedback = trim($_POST['feedback']);

    $update = $conn->prepare("
        UPDATE aspirasi
        SET status = :status,
            feedback = :feedback
        WHERE id_aspirasi = :id
    ");

    $update->execute([
        ':status'=>$status,
        ':feedback'=>$feedback,
        ':id'=>$id
    ]);

    echo "<script>window.location='?page=aspirasi';</script>";
    exit;
}
?>

<h4>Detail Aspirasi</h4>

<div class="card p-4">

    <p><strong>Judul:</strong> <?= htmlspecialchars($data['judul']) ?></p>
    <p><strong>Nama:</strong> <?= htmlspecialchars($data['nama']) ?></p>
    <p><strong>Kelas:</strong> <?= htmlspecialchars($data['kelas']) ?></p>
    <p><strong>Kategori:</strong> <?= htmlspecialchars($data['nama_kategori']) ?></p>
    <p><strong>Lokasi:</strong> <?= htmlspecialchars($data['nama_lokasi']) ?></p>

    <p><strong>Isi Aspirasi:</strong></p>
    <div class="border p-3 mb-3">
        <?= nl2br(htmlspecialchars($data['isi_aspirasi'])) ?>
    </div>

    <?php if($data['bukti_gambar']): ?>
        <p><strong>Bukti Gambar:</strong></p>
        <img src="../uploads/<?= $data['bukti_gambar'] ?>" 
             width="250" 
             class="mb-3">
    <?php else: ?>
        <p><em>Tidak ada bukti gambar</em></p>
    <?php endif; ?>

    <hr>

    <form method="POST">

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Menunggu" <?= $data['status']=='Menunggu'?'selected':'' ?>>
                    Menunggu
                </option>
                <option value="Proses" <?= $data['status']=='Proses'?'selected':'' ?>>
                    Proses
                </option>
                <option value="Selesai" <?= $data['status']=='Selesai'?'selected':'' ?>>
                    Selesai
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label>Feedback</label>
            <textarea name="feedback" 
                      class="form-control" 
                      rows="4"><?= htmlspecialchars($data['feedback']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-success">
            Simpan Perubahan
        </button>

        <a href="?page=aspirasi" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>