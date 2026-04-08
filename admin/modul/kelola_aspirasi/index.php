<?php
include "../lib/koneksi.php";

$aksi = $_GET['aksi'] ?? 'data';

switch($aksi){

    case 'edit':
        include "form.php";   // detail + update status
        break;

    case 'delete':
        include "delete.php"; // kalau mau fitur hapus
        break;

    default:
        include "data.php";   // list aspirasi
        break;
}
?>