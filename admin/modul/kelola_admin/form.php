<?php

$id = $_GET['id'] ?? null;
$username = "";

/* ===== Ambil data kalau edit ===== */
if ($id) {
    $stmt = $conn->prepare("SELECT * FROM admin WHERE id_admin = :id");
    $stmt->execute([':id' => $id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        echo "<div class='alert alert-danger'>Data tidak ditemukan</div>";
        exit;
    }

    $username = $data['username'];
}

/* ===== Proses Submit ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($username == "") {
        echo "<div class='alert alert-danger'>Username wajib diisi</div>";
    } else {

        // CEK USERNAME DUPLIKAT
        $cek = $conn->prepare("SELECT COUNT(*) FROM admin WHERE username = :username AND id_admin != :id");
        $cek->execute([
            ':username' => $username,
            ':id' => $id ?? 0
        ]);

        if ($cek->fetchColumn() > 0) {
            echo "<div class='alert alert-danger'>Username sudah digunakan</div>";
        } else {

            if ($id) {

                // EDIT
                if (!empty($password)) {
                    $hash = password_hash($password, PASSWORD_DEFAULT);

                    $stmt = $conn->prepare("
                        UPDATE admin 
                        SET username = :username,
                            password = :password
                        WHERE id_admin = :id
                    ");
                    $stmt->execute([
                        ':username' => $username,
                        ':password' => $hash,
                        ':id' => $id
                    ]);

                } else {

                    $stmt = $conn->prepare("
                        UPDATE admin 
                        SET username = :username
                        WHERE id_admin = :id
                    ");
                    $stmt->execute([
                        ':username' => $username,
                        ':id' => $id
                    ]);
                }

            } else {

                // TAMBAH
                if (empty($password)) {
                    echo "<div class='alert alert-danger'>Password wajib diisi</div>";
                    exit;
                }

                $hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare("
                    INSERT INTO admin (username, password)
                    VALUES (:username, :password)
                ");
                $stmt->execute([
                    ':username' => $username,
                    ':password' => $hash
                ]);
            }

            header("Location: ?page=admin");
            exit;
        }
    }
}
?>

<div class="card p-4">
    <h4><?= $id ? 'Edit' : 'Tambah' ?> Admin</h4>

    <form method="POST">

        <div class="mb-3">
            <label>Username</label>
            <input type="text"
                   name="username"
                   class="form-control"
                   value="<?= htmlspecialchars($username) ?>"
                   required>
        </div>

        <div class="mb-3">
            <label>Password <?= $id ? '(Kosongkan jika tidak diganti)' : '' ?></label>
            <input type="password"
                   name="password"
                   class="form-control">
        </div>

        <button type="submit" class="btn btn-success">
            <?= $id ? 'Update' : 'Simpan' ?>
        </button>

        <a href="?page=admin" class="btn btn-secondary">Kembali</a>
    </form>
</div>