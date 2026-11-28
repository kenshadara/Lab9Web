
<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/header.php';
?>

<section class="content">

    <h2>Latihan Function PHP</h2>

    <h3>1. Konversi Celsius ke Fahrenheit</h3>
    <?php
    $celsius = 30;
    $fahrenheit = konversiCelciusKeFahrenheit($celsius);

    echo $celsius . " Celsius = " . $fahrenheit . " Fahrenheit";
    ?>

    <h3>2. Menentukan Status Nilai</h3>
    <?php
    $nilai = 90;

    echo "Nilai: " . $nilai . "<br>";
    echo "Predikat: " . e(tentukanStatusNilai($nilai));
    ?>

    <h3>3. Menghitung Total Belanja</h3>
    <?php
    $harga = 25000;
    $jumlah = 3;

    $total = hitungTotal($harga, $jumlah);

    echo "Harga barang: " . formatRupiah($harga) . "<br>";
    echo "Jumlah barang: " . $jumlah . "<br>";
    echo "Total belanja: " . formatRupiah($total);
    ?>

</section>

<?php require_once __DIR__ . '/footer.php'; ?>
