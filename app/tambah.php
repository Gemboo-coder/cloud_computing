
<?php
require_once "config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $judul = trim($_POST['judul_buku']);
    $penulis = trim($_POST['penulis']);
    $penerbit = trim($_POST['penerbit']);
    $tahun = $_POST['tahun_terbit'];

    if ($judul === '' || $penulis === '' || $penerbit === '') {
        die("Semua kolom wajib diisi.");
    }

    $stmt = $pdo->prepare(
        "INSERT INTO buku (judul_buku, penulis, penerbit, tahun_terbit)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->execute([$judul, $penulis, $penerbit, $tahun]);

    header("Location: index.php?status=tambah");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm">
        <div class="card-header">
            <h4>Tambah Buku</h4>
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul_buku"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penerbit</label>
                    <input type="text" name="penerbit"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit"
                           class="form-control"
                           min="1901" max="2155"
                           value="<?= date('Y') ?>" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
