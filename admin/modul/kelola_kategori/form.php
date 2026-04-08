<?php

$id   = $_GET['id'] ?? null;
$nama = "";

/* =======================
   Ambil data kalau edit
======================= */
if ($id) {
    $stmt = $conn->prepare("SELECT * FROM kategori WHERE id_kategori = :id");
    $stmt->execute([':id' => $id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        echo "<div class='alert alert-danger'>Data tidak ditemukan</div>";
        exit;
    }

    $nama = $data['nama_kategori'];
}

/* =======================
   Proses Submit
======================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama_kategori']);

    if ($nama == "") {
        echo "<div class='alert alert-danger'>Nama kategori wajib diisi</div>";
    } else {

        if ($id) {
            // UPDATE
            $update = $conn->prepare("UPDATE kategori 
                                     SET nama_kategori = :nama
                                     WHERE id_kategori = :id");
            $update->execute([
                ':nama' => $nama,
                ':id'   => $id
            ]);
        } else {
            // INSERT
            $insert = $conn->prepare("INSERT INTO kategori (nama_kategori)
                                     VALUES (:nama)");
            $insert->execute([
                ':nama' => $nama
            ]);
        }

        header("Location: ?page=kategori");
        exit;
    }
}
?>

<div class="card p-4">
    <h4 class="mb-3">
        <?= $id ? 'Edit' : 'Tambah' ?> Kategori
    </h4>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>
            <input type="text"
                   name="nama_kategori"
                   class="form-control"
                   value="<?= htmlspecialchars($nama) ?>"
                   required>
        </div>

        <button type="submit" class="btn btn-success">
            <?= $id ? 'Update' : 'Simpan' ?>
        </button>

        <a href="?page=kategori" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>