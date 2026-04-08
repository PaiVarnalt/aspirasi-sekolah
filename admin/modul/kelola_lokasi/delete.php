<?php

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: ?page=lokasi");
    exit;
}

$stmt = $conn->prepare("DELETE FROM lokasi WHERE id_lokasi = :id");
$stmt->execute([':id' => $id]);

header("Location: ?page=lokasi");
exit;