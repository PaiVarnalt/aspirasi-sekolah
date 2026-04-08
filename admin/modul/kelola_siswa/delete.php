<?php
$nis = $_GET['nis'];

$stmt = $conn->prepare("DELETE FROM siswa WHERE nis = :nis");
$stmt->execute([':nis' => $nis]);

echo "<script>window.location='?page=siswa';</script>";