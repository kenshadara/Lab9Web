
<?php
require_once __DIR__ . '/../../config/database.php';

// Mengambil seluruh data barang
$query = "SELECT * FROM data_barang ORDER BY id_barang DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Gagal mengambil data: " . mysqli_error($conn));
}
?>

<section class="content">
    <h2>Data Barang</h2>

    <p>
        <a href="index.php?page=barang/add" class="btn btn-tambah">
    + Tambah Barang
</a>
    </p>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Gambar</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php
            $no = 1;

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nama']); ?></td>
                    <td><?= htmlspecialchars($row['kategori']); ?></td>

                    <td>
                        <?php if (!empty($row['gambar'])) { ?>
                            <img
                                src="gambar/<?= rawurlencode(basename($row['gambar'])); ?>"
                                alt="<?= htmlspecialchars($row['nama']); ?>"
                                width="80"
                                height="80"
                                style="object-fit: cover;"
                            >
                        <?php } else { ?>
                            Tidak ada gambar
                        <?php } ?>
                    </td>

                    <td><?= formatRupiah((float)$row['harga_beli']); ?></td>
                    <td><?= formatRupiah((float)$row['harga_jual']); ?></td>
                    <td><?= htmlspecialchars($row['stok']); ?></td>

                    <td>
                        <a class="btn btn-edit"
   href="index.php?page=barang/edit&id=<?= (int)$row['id_barang']; ?>">
    Edit
</a>

<a class="btn btn-hapus"
   href="index.php?page=barang/delete&id=<?= (int)$row['id_barang']; ?>">
    Hapus
</a>
                    </td>
                </tr>
            <?php
                }
            } else {
            ?>
                <tr>
                    <td colspan="8" align="center">
                        Belum ada data barang.
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</section>

<?php
mysqli_free_result($result);
?>
