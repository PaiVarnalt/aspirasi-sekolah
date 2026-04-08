<?php
$where = [];
$params = [];

if(!empty($_GET['dari'])){
    $where[] = "DATE(a.created_at) >= ?";
    $params[] = $_GET['dari'];
}

if(!empty($_GET['sampai'])){
    $where[] = "DATE(a.created_at) <= ?";
    $params[] = $_GET['sampai'];
}

if(!empty($_GET['kategori'])){
    $where[] = "a.id_kategori = ?";
    $params[] = $_GET['kategori'];
}

if(!empty($_GET['kelas'])){
    $where[] = "s.kelas = ?";
    $params[] = $_GET['kelas'];
}

if(!empty($_GET['status'])){
    $where[] = "a.status = ?";
    $params[] = $_GET['status'];
}

$whereSQL = $where ? "WHERE " . implode(" AND ", $where) : "";

$stmt = $conn->prepare("
    SELECT 
        a.*,
        s.nama,
        s.kelas,
        k.nama_kategori,
        l.nama_lokasi
    FROM aspirasi a
    LEFT JOIN siswa s ON a.nis = s.nis
    LEFT JOIN kategori k ON a.id_kategori = k.id_kategori
    LEFT JOIN lokasi l ON a.id_lokasi = l.id_lokasi
    $whereSQL
    ORDER BY a.created_at DESC
");

$stmt->execute($params);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h4>Kelola Aspirasi</h4>

<?php
// ambil data untuk dropdown
$kategoriList = $conn->query("SELECT * FROM kategori")->fetchAll(PDO::FETCH_ASSOC);
$kelasList = $conn->query("SELECT DISTINCT kelas FROM siswa ORDER BY kelas ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<form method="GET" class="card card-body mb-4 shadow-sm">
    <input type="hidden" name="page" value="aspirasi">

    <div class="row g-3">

        <div class="col-md-2">
            <label class="form-label">Dari Tanggal</label>
            <input type="date" name="dari" class="form-control" value="<?= $_GET['dari'] ?? '' ?>">
        </div>

        <div class="col-md-2">
            <label class="form-label">Sampai Tanggal</label>
            <input type="date" name="sampai" class="form-control" value="<?= $_GET['sampai'] ?? '' ?>">
        </div>

        <div class="col-md-2">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select">
                <option value="">Semua</option>
                <?php foreach($kategoriList as $k): ?>
                <option value="<?= $k['id_kategori'] ?>"
                    <?= (($_GET['kategori'] ?? '')==$k['id_kategori'])?'selected':'' ?>>
                    <?= $k['nama_kategori'] ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Kelas</label>
            <select name="kelas" class="form-select">
                <option value="">Semua</option>
                <?php foreach($kelasList as $k): ?>
                <option value="<?= $k['kelas'] ?>" <?= (($_GET['kelas'] ?? '')==$k['kelas'])?'selected':'' ?>>
                    <?= $k['kelas'] ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua</option>
                <option value="Menunggu" <?= (($_GET['status'] ?? '')=='Menunggu')?'selected':'' ?>>Menunggu</option>
                <option value="Proses" <?= (($_GET['status'] ?? '')=='Proses')?'selected':'' ?>>Proses</option>
                <option value="Selesai" <?= (($_GET['status'] ?? '')=='Selesai')?'selected':'' ?>>Selesai</option>
            </select>
        </div>

        <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-primary w-100">
                Filter
            </button>
        </div>

    </div>
</form>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th width="100">Aksi</th>
        </tr>
    </thead>
    <tbody>

        <?php if($data): ?>
        <?php $no=1; foreach($data as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['judul']) ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['kelas']) ?></td>
            <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
            <td><?= htmlspecialchars($row['nama_lokasi']) ?></td>

            <td>
                <span class="badge bg-<?=
                    $row['status']=='Menunggu' ? 'secondary' :
                    ($row['status']=='Proses' ? 'warning' : 'success')
                ?>">
                    <?= $row['status'] ?>
                </span>
            </td>

            <td><?= $row['created_at'] ?></td>

            <td>
                <a href="?page=aspirasi&aksi=edit&id=<?= $row['id_aspirasi'] ?>" class="btn btn-sm btn-primary">
                    Detail
                </a>

                <a href="?page=aspirasi&aksi=delete&id=<?= $row['id_aspirasi'] ?>" class="btn btn-sm btn-danger"
                    onclick="return confirm('Yakin hapus aspirasi ini?')">
                    Hapus
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php else: ?>
        <tr>
            <td colspan="8" class="text-center">Belum ada aspirasi</td>
        </tr>
        <?php endif; ?>

    </tbody>
</table>