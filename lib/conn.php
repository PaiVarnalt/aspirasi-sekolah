<?php
$host = "localhost"; // Sesuaikan dengan host database Anda
$dbname = "db_aspirasi_sekolah"; // Sesuaikan dengan nama database
$username = "root"; // Sesuaikan dengan username database
$password = ""; // Sesuaikan dengan password database

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}


?>