<?php
$stmt = $conn->query("SELECT * FROM admin ORDER BY id_admin DESC");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between mb-3">
    <h4>Data Admin</h4>
    <a href="?page=admin&aksi=add" class="btn btn-primary">+ Tambah</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Username</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>

    <?php if ($data): ?>
        <?php $no=1; foreach($data as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td>
                <a href="?page=admin&aksi=edit&id=<?= $row['id_admin'] ?>" 
                   class="btn btn-warning btn-sm">Edit</a>

                <a href="?page=admin&aksi=delete&id=<?= $row['id_admin'] ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="3" class="text-center">Belum ada data</td>
        </tr>
    <?php endif; ?>

    </tbody>
</table>