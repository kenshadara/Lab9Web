
<?php

// 1. Function format Rupiah
function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// 2. Function keamanan teks HTML
function e(string $nilai): string {
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8');
}

// 3. Function konversi Celsius ke Fahrenheit
function konversiCelciusKeFahrenheit($c) {
    return ($c * 9/5) + 32;
}

// 4. Function menentukan status nilai
function tentukanStatusNilai($nilai) {
    if ($nilai >= 85) {
        return "A (Sangat Baik)";
    } elseif ($nilai >= 75) {
        return "B (Baik)";
    } elseif ($nilai >= 65) {
        return "C (Cukup)";
    } elseif ($nilai >= 50) {
        return "D (Kurang)";
    } else {
        return "E (Tidak Lulus)";
    }
}

// 5. Function menghitung total belanja
function hitungTotal($harga, $jumlah) {
    return $harga * $jumlah;
}

?>
