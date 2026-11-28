
<?php
require_once __DIR__ . '/../../config/database.php';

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
        $query = "INSERT INTO data_barang
                  (nama, kategori, gambar, harga_beli, harga_jual, stok)
                  VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "sssddi",
            $nama,
            $kategori,
            $gambar,
            $harga_beli,
            $harga_jual,
            $stok
        );

        if (mysqli_stmt_execute($stmt)) {
            $pesan = 'Barang berhasil ditambahkan!';
        } else {
            $pesan = 'Gagal menambahkan barang: ' . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<section class="content">
    <h2>Tambah Barang</h2>

    <?php if ($pesan !== ''): ?>
        <p><?= e($pesan); ?></p>
    <?php endif; ?>

    <form method="POST" action="">

        <label>Nama Barang</label>
        <input type="text" name="nama" required>

        <br><br>

        <label>Kategori</label>
        <input type="text" name="kategori" required>

        <br><br>

        <label>Nama File Gambar</label>
        <input type="text" name="gambar">

        <br><br>

        <label>Harga Beli</label>
        <input type="number" name="harga_beli" min="0" required>

        <br><br>

        <label>Harga Jual</label>
        <input type="number" name="harga_jual" min="0" required>

        <br><br>

        <label>Stok</label>
        <input type="number" name="stok" min="0" required>

        <br><br>

        <button type="submit">Simpan Barang</button>

        <a href="index.php?page=barang/list">
            Kembali
        </a>

    </form>
</section>
