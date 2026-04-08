<?php
error_reporting(0);

$page = $_GET['page'] ?? 'dashboard';

$allowed = ['admin','siswa','kategori','lokasi','logout','dashboard','aspirasi'];

if (in_array($page, $allowed)) {

    if ($page == 'logout') {
        include "modul/logout.php";
    } else {
        include "modul/kelola_$page/index.php";
    }

} else {
    echo "<h3>Halaman tidak ditemukan</h3>";
}
?>