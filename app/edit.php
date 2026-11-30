
<?php
require_once "config/koneksi.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM buku WHERE id = ?");
$stmt->execute([$_GET['id']]);

$buku = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$buku) {
    die("Data buku tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $judul = trim($_POST['judul_buku']);
    $penulis = trim($_POST['penulis']);
    $penerbit = trim($_POST['penerbit']);
    $tahun = $_POST['tahun_terbit'];

    if ($judul === '' || $penulis === '' || $penerbit === '') {
        die("Semua kolom wajib diisi.");
    }

    $stmt = $pdo->prepare(
        "UPDATE buku SET
         judul_buku = ?,
         penulis = ?,
         penerbit = ?,
         tahun_terbit = ?
         WHERE id = ?"
    );

    $stmt->execute([
        $judul,
        $penulis,
        $penerbit,
        $tahun,
        $_GET['id']
    ]);

    header("Location: index.php?status=update");
    exit;
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm">
        <div class="card-header">
            <h4>Edit Buku</h4>
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul_buku"
                           class="form-control"
                           value="<?= e($buku['judul_buku']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis"
                           class="form-control"
                           value="<?= e($buku['penulis']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penerbit</label>
                    <input type="text" name="penerbit"
                           class="form-control"
                           value="<?= e($buku['penerbit']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit"
                           class="form-control"
                           min="1901" max="2155"
                           value="<?= e($buku['tahun_terbit']) ?>" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update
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
