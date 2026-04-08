<?php

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: ?page=admin");
    exit;
}

$stmt = $conn->prepare("DELETE FROM admin WHERE id_admin = :id");
$stmt->execute([':id' => $id]);

header("Location: ?page=admin");
exit;