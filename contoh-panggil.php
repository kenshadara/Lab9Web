
<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/header.php';
?>

<section class="content">

    <h2>Contoh Pemanggilan Helper</h2>

    <h3>1. Format Rupiah</h3>
    <?php
    echo formatRupiah(150000);
    ?>

    <h3>2. Konversi Suhu</h3>
    <?php
    echo "25 Celsius = ";
    echo konversiCelciusKeFahrenheit(25);
    echo " Fahrenheit";
    ?>

    <h3>3. Status Nilai</h3>
    <?php
    $nilai = 78;
    echo "Nilai: " . $nilai . "<br>";
    echo "Predikat: " . e(tentukanStatusNilai($nilai));
    ?>

    <h3>4. Total Belanja</h3>
    <?php
    echo formatRupiah(hitungTotal(10000, 5));
    ?>

</section>

<?php require_once __DIR__ . '/footer.php'; ?>
