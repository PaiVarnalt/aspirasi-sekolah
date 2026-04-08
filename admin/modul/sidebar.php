<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>
<!-- Sidebar -->
<div class="sidebar">
    <div class="brand">Aspirasi Admin</div>
    <a href="?page=dashboard" class="<?= ($page == 'dashboard') ? 'active' : '' ?>">
        <i class="bi bi-speedometer2 me-2"></i>Dashboard
    </a>

    <a href="?page=aspirasi" class="<?= ($page == 'aspirasi') ? 'active' : '' ?>">
        <i class="bi bi-chat-dots-fill me-2"></i>Kelola Aspirasi
    </a>

    <a href="?page=kategori" class="<?= ($page == 'kategori') ? 'active' : '' ?>">
        <i class="bi bi-tags me-2"></i>Kelola Kategori
    </a>

    <a href="?page=lokasi" class="<?= ($page == 'lokasi') ? 'active' : '' ?>">
        <i class="bi bi-geo-alt me-2"></i>Kelola Lokasi
    </a>

    <a href="?page=siswa" class="<?= ($page == 'siswa') ? 'active' : '' ?>">
        <i class="bi bi-people-fill me-2"></i>Data Siswa
    </a>

    <a href="?page=admin" class="<?= ($page == 'admin') ? 'active' : '' ?>">
        <i class="bi bi-person-badge me-2"></i>Data Admin
    </a>

    <a href="?page=logout" class="<?= ($page == 'logout') ? 'active' : '' ?>">
        <i class="bi bi-box-arrow-left me-2"></i>logout
    </a>
</div>