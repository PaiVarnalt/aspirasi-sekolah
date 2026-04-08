<?php
session_start();

// Hapus semua session
$_SESSION = [];

// Hapus session di server
session_destroy();

// Redirect ke halaman login
header("Location: ?page=login.php");
exit;