<?php
$stmt = $conn->query("SELECT * FROM kategori ORDER BY id_kategori DESC");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold">Kelola Kategori</h3>
        <p class="text-muted mb-0">Semua Kategori</p>
    </div>
<a href="?page=kategori&aksi=add" class="btn btn-primary">+ Tambah</a>
</div>

<div class="card card-custom p-4">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>

            <?php if(count($data) > 0): ?>
                <?php $no=1; foreach($data as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
                    <td>
<a href="?page=kategori&aksi=edit&id=<?= $row['id_kategori'] ?>" class="btn btn-warning btn-sm">Edit</a>

<a href="?page=kategori&aksi=delete&id=<?= $row['id_kategori'] ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" class="text-center text-muted">
                        Belum ada data kategori
                    </td>
                </tr>
            <?php endif; ?>

            </tbody>
        </table>
    </div>
</div>