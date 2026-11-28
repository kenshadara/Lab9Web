
<?php

// 1. Format Rupiah
function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// 2. Mengamankan teks HTML
function e(string $nilai): string {
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8');
}

// 3. Konversi Celsius ke Fahrenheit
function konversiCelciusKeFahrenheit($c) {
    return ($c * 9/5) + 32;
}

// 4. Menentukan status nilai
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

// 5. Menghitung total belanja
function hitungTotal($harga, $jumlah) {
    return $harga * $jumlah;
}

?>
