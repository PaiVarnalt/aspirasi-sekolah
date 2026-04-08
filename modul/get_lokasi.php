<?php
require_once '../lib/conn.php';

if(isset($_POST['id_kategori'])){

    $id = $_POST['id_kategori'];

    $stmt = $conn->prepare("SELECT * FROM lokasi WHERE id_kategori = ?");
    $stmt->execute([$id]);

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($data);
}