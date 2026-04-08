<?php

$id = $_GET['id'] ?? null;
$nama = "";
$id_kategori = "";

/* ===== Ambil semua kategori untuk dropdown ===== */
$kategori = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori ASC")
                  ->fetchAll(PDO::FETCH_ASSOC);

/* ===== Ambil data kalau edit ===== */
if ($id) {
    $stmt = $conn->prepare("SELECT * FROM lokasi WHERE id_lokasi = :id");
    $stmt->execute([':id' => $id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        echo "<div class='alert alert-danger'>Data tidak ditemukan</div>";
        exit;
    }

    $nama = $data['nama_lokasi'];
    $id_kategori = $data['id_kategori'];
}

/* ===== Proses Submit ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama_lokasi']);
    $id_kategori = $_POST['id_kategori'];

    if ($nama == "" || $id_kategori == "") {
        echo "<div class='alert alert-danger'>Semua field wajib diisi</div>";
    } else {

        if ($id) {
            $stmt = $conn->prepare("
                UPDATE lokasi 
                SET nama_lokasi = :nama,
                    id_kategori = :kategori
                WHERE id_lokasi = :id
            ");
            $stmt->execute([
                ':nama'     => $nama,
                ':kategori' => $id_kategori,
                ':id'       => $id
            ]);
        } else {
            $stmt = $conn->prepare("
                INSERT INTO lokasi (nama_lokasi, id_kategori)
                VALUES (:nama, :kategori)
            ");
            $stmt->execute([
                ':nama'     => $nama,
                ':kategori' => $id_kategori
            ]);
        }

        header("Location: ?page=lokasi");
        exit;
    }
}
?>

<div class="card p-4">
    <h4><?= $id ? 'Edit' : 'Tambah' ?> Lokasi</h4>

    <form method="POST">

        <div class="mb-3">
            <label>Kategori</label>
            <select name="id_kategori" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                <?php foreach($kategori as $k): ?>
                    <option value="<?= $k['id_kategori'] ?>"
                        <?= $k['id_kategori'] == $id_kategori ? 'selected' : '' ?>>
                        <?= htmlspecialchars($k['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Nama Lokasi</label>
            <input type="text"
                   name="nama_lokasi"
                   class="form-control"
                   value="<?= htmlspecialchars($nama) ?>"
                   required>
        </div>

        <button type="submit" class="btn btn-success">
            <?= $id ? 'Update' : 'Simpan' ?>
        </button>

        <a href="?page=lokasi" class="btn btn-secondary">Kembali</a>
    </form>
</div>