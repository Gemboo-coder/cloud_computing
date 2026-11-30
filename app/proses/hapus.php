
<?php

require_once "../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {

    $id = $_POST['id'];

    $stmt = $pdo->prepare("DELETE FROM buku WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: ../index.php?status=hapus");
    exit;
}

header("Location: ../index.php");
exit;
