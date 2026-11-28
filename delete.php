
<?php
require_once __DIR__ . '/../../config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    echo "<section class='content'>";
    echo "<p>ID barang tidak valid.</p>";
    echo "<a href='index.php?page=barang/list'>Kembali</a>";
    echo "</section>";
    return;
}

// Mengambil data barang yang akan dihapus
$query = "SELECT * FROM data_barang WHERE id_barang = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$barang = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$barang) {
    echo "<section class='content'>";
    echo "<p>Data barang tidak ditemukan.</p>";
    echo "<a href='index.php?page=barang/list'>Kembali</a>";
    echo "</section>";
    return;
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $query = "DELETE FROM data_barang WHERE id_barang = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: index.php?page=barang/list");
        exit;
    } else {
        $pesan = "Gagal menghapus barang: " . mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
    }
}
?>

<section class="content">
    <h2>Hapus Barang</h2>

    <?php if ($pesan !== ''): ?>
        <p><?= e($pesan); ?></p>
    <?php endif; ?>

    <p>Apakah kamu yakin ingin menghapus barang berikut?</p>

    <p>
        <strong>Nama Barang:</strong>
        <?= e($barang['nama']); ?>
    </p>

    <p>
        <strong>Kategori:</strong>
        <?= e($barang['kategori']); ?>
    </p>

    <form method="POST" action="">
        <button type="submit"
                onclick="return confirm('Yakin ingin menghapus barang ini?')">
            Ya, Hapus Barang
        </button>

        <a href="index.php?page=barang/list">Batal</a>
    </form>
</section>
