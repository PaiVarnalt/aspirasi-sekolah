<?php

$nis = $_GET['nis'] ?? null;
$nama = "";
$kelas = "";

/* ===== Ambil data kalau edit ===== */
if ($nis) {
    $stmt = $conn->prepare("SELECT * FROM siswa WHERE nis = :nis");
    $stmt->execute([':nis' => $nis]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        echo "<div class='alert alert-danger'>Data tidak ditemukan</div>";
        exit;
    }

    $nama = $data['nama'];
    $kelas = $data['kelas'];
}

/* ===== Proses Submit ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nis_input = trim($_POST['nis']);
    $nama = trim($_POST['nama']);
    $kelas = trim($_POST['kelas']);
    $password = $_POST['password'];

    if ($nis_input == "" || $nama == "" || $kelas == "") {
        echo "<div class='alert alert-danger'>Semua field wajib diisi</div>";
    } else {

        if ($nis) {
            // EDIT

            if ($password != "") {
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare("
                    UPDATE siswa 
                    SET nama = :nama, kelas = :kelas, password = :password
                    WHERE nis = :nis
                ");

                $stmt->execute([
                    ':nama' => $nama,
                    ':kelas' => $kelas,
                    ':password' => $hash,
                    ':nis' => $nis
                ]);
            } else {
                $stmt = $conn->prepare("
                    UPDATE siswa 
                    SET nama = :nama, kelas = :kelas
                    WHERE nis = :nis
                ");

                $stmt->execute([
                    ':nama' => $nama,
                    ':kelas' => $kelas,
                    ':nis' => $nis
                ]);
            }

        } else {
            // TAMBAH

            $cek = $conn->prepare("SELECT COUNT(*) FROM siswa WHERE nis = :nis");
            $cek->execute([':nis' => $nis_input]);

            if ($cek->fetchColumn() > 0) {
                echo "<div class='alert alert-danger'>NIS sudah ada</div>";
            } else {

                $hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare("
                    INSERT INTO siswa (nis, nama, kelas, password, created_at)
                    VALUES (:nis, :nama, :kelas, :password, NOW())
                ");

                $stmt->execute([
                    ':nis' => $nis_input,
                    ':nama' => $nama,
                    ':kelas' => $kelas,
                    ':password' => $hash
                ]);
            }
        }

        echo "<script>window.location='?page=siswa';</script>";
    }
}
?>

<h4><?= $nis ? 'Edit' : 'Tambah' ?> Siswa</h4>

<form method="POST">

    <div class="mb-3">
        <label>NIS</label>
        <input type="text" name="nis" 
               class="form-control"
               value="<?= htmlspecialchars($nis ?? '') ?>"
               <?= $nis ? 'readonly' : '' ?>
               required>
    </div>

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama"
               class="form-control"
               value="<?= htmlspecialchars($nama) ?>"
               required>
    </div>

    <div class="mb-3">
        <label>Kelas</label>
        <input type="text" name="kelas"
               class="form-control"
               value="<?= htmlspecialchars($kelas) ?>"
               required>
    </div>

    <div class="mb-3">
        <label>Password <?= $nis ? '(Kosongkan jika tidak diubah)' : '' ?></label>
        <input type="password" name="password"
               class="form-control"
               <?= $nis ? '' : 'required' ?>>
    </div>

    <button type="submit" class="btn btn-success">
        Simpan
    </button>

</form>