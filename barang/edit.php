
<?php
require_once __DIR__ . '/../../config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    echo "<section class='content'><p>ID barang tidak valid.</p>";
    echo "<a href='index.php?page=barang/list'>Kembali</a></section>";
    return;
}

// Mengambil data barang berdasarkan ID
$query = "SELECT * FROM data_barang WHERE id_barang = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$barang = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$barang) {
    echo "<section class='content'><p>Data barang tidak ditemukan.</p>";
    echo "<a href='index.php?page=barang/list'>Kembali</a></section>";
    return;
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $gambar = trim($_POST['gambar'] ?? '');
    $harga_beli = (float) ($_POST['harga_beli'] ?? 0);
    $harga_jual = (float) ($_POST['harga_jual'] ?? 0);
    $stok = (int) ($_POST['stok'] ?? 0);

    if ($nama === '' || $kategori === '') {
        $pesan = 'Nama dan kategori wajib diisi.';
    } elseif ($harga_beli < 0 || $harga_jual < 0 || $stok < 0) {
        $pesan = 'Harga dan stok tidak boleh negatif.';
    } else {
        $query = "UPDATE data_barang
                  SET nama = ?, kategori = ?, gambar = ?,
                      harga_beli = ?, harga_jual = ?, stok = ?
                  WHERE id_barang = ?";

        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "sssddii",
            $nama,
            $kategori,
            $gambar,
            $harga_beli,
            $harga_jual,
            $stok,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php?page=barang/list");
            exit;
        } else {
            $pesan = 'Gagal mengubah data: ' . mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
        }
    }

    // Mempertahankan input terbaru jika validasi gagal
    $barang['nama'] = $nama;
    $barang['kategori'] = $kategori;
    $barang['gambar'] = $gambar;
    $barang['harga_beli'] = $harga_beli;
    $barang['harga_jual'] = $harga_jual;
    $barang['stok'] = $stok;
}
?>

<section class="content">
    <h2>Edit Barang</h2>

    <?php if ($pesan !== ''): ?>
        <p><?= e($pesan); ?></p>
    <?php endif; ?>

    <form method="POST" action="">

        <label>Nama Barang</label>
        <input type="text" name="nama"
               value="<?= e($barang['nama']); ?>" required>

        <br><br>

        <label>Kategori</label>
        <input type="text" name="kategori"
               value="<?= e($barang['kategori']); ?>" required>

        <br><br>

        <label>Nama File Gambar</label>
        <input type="text" name="gambar"
               value="<?= e($barang['gambar'] ?? ''); ?>">

        <br><br>

        <label>Harga Beli</label>
        <input type="number" name="harga_beli" min="0"
               value="<?= e((string)$barang['harga_beli']); ?>" required>

        <br><br>

        <label>Harga Jual</label>
        <input type="number" name="harga_jual" min="0"
               value="<?= e((string)$barang['harga_jual']); ?>" required>

        <br><br>

        <label>Stok</label>
        <input type="number" name="stok" min="0"
               value="<?= e((string)$barang['stok']); ?>" required>

        <br><br>

        <button type="submit">Simpan Perubahan</button>

        <a href="index.php?page=barang/list">Kembali</a>

    </form>
</section>
