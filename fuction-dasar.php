<?php

require_once __DIR__ . '/helpers.php';

tampilkanSalam();

echo "<br>";

sapaPengguna("Kensha");

$luas = hitungLuasPersegiPanjang(8, 5);

echo "<br>";
echo "Luas: " . $luas;

echo "<br>";

echo "Diskon 10%: " . hitungDiskon(200000);

echo "<br>";

echo "Diskon 15%: " . hitungDiskon(200000, 15);

echo "<br>";
echo "25 Celcius = " . konversiCelciusKeFahrenheit(25) . " Fahrenheit";

echo "<br>";
echo "Nilai 80 mendapatkan predikat: " . tentukanStatusNilai(80);

echo "<br>";
echo "Total belanja: " . formatRupiah(hitungTotal(15000, 3));

?>