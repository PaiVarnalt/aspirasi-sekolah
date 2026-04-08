<?php
include "../lib/koneksi.php";

$aksi = $_GET['aksi'] ?? 'data';

switch($aksi){

    case 'add':
        include "form.php";
        break;

    case 'edit':
        include "form.php";
        break;

    case 'delete':
        include "delete.php";
        break;

    default:
        include "data.php";
        break;
}
?>