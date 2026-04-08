<?php
$stmt = $conn->query("
    SELECT l.*, k.nama_kategori 
    FROM lokasi l
    JOIN kategori k ON l.id_kategori = k.id_kategori
    ORDER BY l.id_lokasi DESC
");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between mb-3">
    <h4>Data Lokasi</h4>
    <a href="?page=lokasi&aksi=add" class="btn btn-primary">+ Tambah</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Kategori</th>
            <th>Nama Lokasi</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>

    <?php if ($data): ?>
        <?php $no=1; foreach($data as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
            <td><?= htmlspecialchars($row['nama_lokasi']) ?></td>
            <td>
                <a href="?page=lokasi&aksi=edit&id=<?= $row['id_lokasi'] ?>" 
                   class="btn btn-warning btn-sm">Edit</a>

                <a href="?page=lokasi&aksi=delete&id=<?= $row['id_lokasi'] ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="4" class="text-center">Belum ada data</td>
        </tr>
    <?php endif; ?>

    </tbody>
</table>