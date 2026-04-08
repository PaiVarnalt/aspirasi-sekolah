<?php
include "../../lib/koneksi.php";

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: ?page=kategori");
    exit;
}

// OPTIONAL: cek apakah kategori dipakai di tabel lain
// contoh kalau ada tabel aspirasi pakai kategori
/*
$cek = $pdo->prepare("SELECT COUNT(*) FROM aspirasi WHERE id_kategori = :id");
$cek->execute([':id' => $id]);
if ($cek->fetchColumn() > 0) {
    echo "<div class='alert alert-danger'>Kategori sedang digunakan</div>";
    exit;
}
*/

$stmt = $conn->prepare("DELETE FROM kategori WHERE id_kategori = :id");
$stmt->execute([':id' => $id]);

header("Location: ?page=kategori");
exit;