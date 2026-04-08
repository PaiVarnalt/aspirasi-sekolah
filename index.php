<?php
session_start();
include "lib/conn.php";

$page = $_GET['page'] ?? 'home';

$allowed = ['home','login','logout', 'setting', 'aspirasi_saya', 'semua_aspirasi'];

if(in_array($page, $allowed)){
    include "modul/$page.php";
} else {
    include "modul/home.php";
}
?>