
<?php
require_once "config/koneksi.php";

$stmt = $pdo->query("SELECT * FROM buku ORDER BY id DESC");
$dataBuku = $stmt->fetchAll(PDO::FETCH_ASSOC);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Data Buku</h3>
        <a href="tambah.php" class="btn btn-primary">+ Tambah Buku</a>
    </div>

    <?php if (isset($_GET['status'])): ?>
        <div class="alert alert-success">
            <?php
            $pesan = [
                'tambah' => 'Data berhasil ditambahkan!',
                'update' => 'Data berhasil diperbarui!',
                'hapus' => 'Data berhasil dihapus!'
            ];
            echo e($pesan[$_GET['status']] ?? 'Operasi berhasil.');
            ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun Terbit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($dataBuku) > 0): ?>
                        <?php $no = 1; ?>

                        <?php foreach ($dataBuku as $buku): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= e($buku['judul_buku']) ?></td>
                                <td><?= e($buku['penulis']) ?></td>
                                <td><?= e($buku['penerbit']) ?></td>
                                <td><?= e($buku['tahun_terbit']) ?></td>

                                <td>
                                    <a href="edit.php?id=<?= e($buku['id']) ?>"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="proses/hapus.php"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                        <input type="hidden" name="id"
                                               value="<?= e($buku['id']) ?>">

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada data buku.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <p class="text-muted mb-0">
                Total buku: <?= count($dataBuku) ?>
            </p>

        </div>
    </div>

</div>

</body>
</html>
