<?php
$stmt = $conn->query("SELECT * FROM siswa ORDER BY created_at DESC");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between mb-3">
    <h4>Data Siswa</h4>
    <a href="?page=siswa&aksi=add" class="btn btn-primary">+ Tambah</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Dibuat</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>

    <?php if ($data): ?>
        <?php $no=1; foreach($data as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nis']) ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['kelas']) ?></td>
            <td><?= $row['created_at'] ?></td>
            <td>
                <a href="?page=siswa&aksi=edit&nis=<?= $row['nis'] ?>" 
                   class="btn btn-warning btn-sm">Edit</a>

                <a href="?page=siswa&aksi=delete&nis=<?= $row['nis'] ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="6" class="text-center">Belum ada data</td>
        </tr>
    <?php endif; ?>

    </tbody>
</table>