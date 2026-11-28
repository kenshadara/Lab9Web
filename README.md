# PRAKTIKUM 9 – PHP MODULAR

**Mata Kuliah:** Pemrograman Web  
**Topik:** Modularisasi Program, Function, Template, dan Routing  
**Project:** `lab9_php_modular`

---

## 1. Tujuan Project

Praktikum ini bertujuan menerapkan konsep PHP modular dengan membagi aplikasi menjadi beberapa file berdasarkan tanggung jawabnya.

Materi yang diterapkan:
- Pemanggilan file PHP menggunakan `include`, `require`, `include_once`, dan `require_once`.
- Pemisahan template header, navigasi, dan footer.
- Pembuatan function dengan parameter dan nilai kembalian.
- Pengelompokan konfigurasi, tampilan, helper, modul, dan aset.
- Routing menggunakan parameter URL dan whitelist.
- Integrasi aplikasi CRUD barang dengan database MySQL.

## 2. Kebutuhan Perangkat

- Windows
- XAMPP (Apache dan MySQL)
- PHP
- Visual Studio Code
- Browser
- phpMyAdmin
- Database `latihan1` dengan tabel `data_barang`

## 3. Cara Menjalankan Project

1. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
2. Letakkan folder `lab9_php_modular` di dalam `C:\xampp\htdocs\`.
3. Pastikan database `latihan1` dan tabel `data_barang` tersedia.
4. Periksa konfigurasi koneksi pada `config/database.php`.
5. Buka browser dan akses:

   `http://localhost/lab9_php_modular/`

6. Untuk membuka daftar barang:

   `http://localhost/lab9_php_modular/index.php?page=barang/list`

## 4. Struktur Direktori

```text
lab9_php_modular/
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
├── config/
│   └── database.php
├── gambar/
│   ├── hp-oppo.jpg
│   ├── hp-samsung.jpg
│   └── hp-xiaomi.jpg
├── helpers/
│   └── functions.php
├── modules/
│   ├── auth/
│   │   ├── login.php
│   │   └── logout.php
│   ├── barang/
│   │   ├── add.php
│   │   ├── delete.php
│   │   ├── edit.php
│   │   └── list.php
│   └── user/
│       ├── add.php
│       ├── delete.php
│       ├── edit.php
│       └── list.php
├── screenshots/
│   ├── dashboard.png
│   ├── data-barang.png
│   ├── function.png
│   ├── pengujian-crud-1.png
│   ├── pengujian-crud-2.png
│   ├── pengujian-crud-3.png
│   ├── pengujian-crud-4.png
│   ├── routing.png
│   ├── struktur-folder.png
│   ├── template-1.png
│   └── template-2.png
├── views/
│   ├── 404.php
│   ├── dashboard.php
│   ├── footer.php
│   └── header.php
└── index.php
```

### Keterangan Direktori

- `index.php`: pintu masuk aplikasi dan router.
- `config/`: menyimpan konfigurasi database.
- `views/`: menyimpan template dan halaman tampilan.
- `helpers/`: menyimpan function umum.
- `modules/`: menyimpan fitur aplikasi berdasarkan kelompok barang, user, dan auth.
- `assets/`: menyimpan file CSS dan JavaScript.
- `gambar/`: menyimpan gambar produk.
- `screenshots/`: menyimpan dokumentasi hasil praktikum.

## 5. Daftar Rute Aplikasi

| Halaman | URL |
|---|---|
| Dashboard | `index.php` |
| Daftar barang | `index.php?page=barang/list` |
| Tambah barang | `index.php?page=barang/add` |
| Edit barang | `index.php?page=barang/edit&id=ID` |
| Hapus barang | `index.php?page=barang/delete&id=ID` |
| Daftar pengguna | `index.php?page=user/list` |
| Tambah pengguna | `index.php?page=user/add` |
| Edit pengguna | `index.php?page=user/edit` |
| Hapus pengguna | `index.php?page=user/delete` |
| Login | `index.php?page=auth/login` |
| Logout | `index.php?page=auth/logout` |

Router menggunakan daftar rute yang diizinkan (*whitelist*). Jika nilai `page` tidak terdaftar, aplikasi menampilkan halaman `views/404.php`.

## 6. Langkah Praktikum dan Hasil

### 6.1 Eksperimen Include dan Require

**Langkah:**
1. Membuat `pesan.php` yang berisi teks sederhana.
2. Membuat `uji-include.php` untuk memanggil `pesan.php` menggunakan `include`.
3. Mengubah nama file `pesan.php` sementara untuk mengamati perilaku ketika file tidak ditemukan.
4. Mengulangi pengujian menggunakan `require`.

**Hasil dan pembahasan:**

- `include` menghasilkan peringatan ketika file tidak ditemukan, tetapi program umumnya tetap melanjutkan eksekusi.
- `require` menghasilkan error fatal ketika file tidak ditemukan sehingga eksekusi dihentikan.
- `include_once` dan `require_once` mencegah file yang sama dimuat lebih dari satu kali.
- `require_once` sesuai digunakan untuk file penting seperti konfigurasi database.

### 6.2 Eksperimen Template Multi-Halaman

Template dibuat dengan memisahkan bagian tampilan yang digunakan bersama ke dalam `header.php` dan `footer.php`.

**Analisis hasil:**

1. Bagian yang digunakan bersama adalah struktur awal HTML, header, navigasi, dan footer.
2. Jika teks navigasi diubah pada `header.php`, perubahan akan terlihat pada halaman yang menggunakan template tersebut.
3. Konten khusus tidak diletakkan seluruhnya di `header.php` agar setiap halaman tetap memiliki isi masing-masing.
4. `require_once` menghindari penyalinan kode header ke setiap halaman dan mencegah pemuatan file yang sama berulang.

### 6.3 Latihan Function PHP

Function yang dibuat dan disimpan pada `helpers/functions.php`:

| Function | Kegunaan |
|---|---|
| `konversiCelciusKeFahrenheit($c)` | Mengubah suhu Celsius menjadi Fahrenheit. |
| `tentukanStatusNilai($nilai)` | Mengembalikan predikat berdasarkan rentang nilai. |
| `hitungTotal($harga, $jumlah)` | Menghitung total harga dikalikan jumlah barang. |
| `formatRupiah($angka)` | Mengubah angka menjadi format mata uang Rupiah. |
| `e($nilai)` | Melakukan escaping teks sebelum ditampilkan ke HTML. |

**Rentang predikat nilai:**

| Nilai | Predikat |
|---|---|
| 85–100 | A (Sangat Baik) |
| 75–84 | B (Baik) |
| 65–74 | C (Cukup) |
| 50–64 | D (Kurang) |
| Di bawah 50 | E (Tidak Lulus) |

**Contoh perhitungan:**

- Konversi 25°C: `(25 × 9/5) + 32 = 77°F`.
- Total belanja: Rp10.000 × 3 = Rp30.000.
- Format Rupiah 150000 menjadi `Rp 150.000`.

### 6.4 Latihan Terstruktur 1 – Template Multi-Halaman

**Soal:** Buat halaman Home, Profil, dan Kontak yang menggunakan header dan footer yang sama.

**Jawaban:**

Template bersama dibuat pada `views/header.php` dan `views/footer.php`. Konten halaman ditempatkan pada file tampilan masing-masing. Navigasi diletakkan pada header agar dapat digunakan bersama oleh halaman aplikasi.

### 6.5 Latihan Terstruktur 2 – Library Function

**Soal:** Buat `helpers/functions.php` yang berisi minimal empat function: `formatRupiah()`, `hitungDiskon()`, `validasiEmail()`, dan `ringkasTeks()`.

**Jawaban contoh function:**

```php
<?php
function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function hitungDiskon(float $harga, float $persen = 10): float {
    return $harga * ($persen / 100);
}

function validasiEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function ringkasTeks(string $teks, int $batas = 50): string {
    if (strlen($teks) <= $batas) {
        return $teks;
    }

    return substr($teks, 0, $batas) . '...';
}
?>
```

**Penjelasan:**

- `formatRupiah()` memformat angka menjadi Rupiah.
- `hitungDiskon()` menghitung nilai diskon.
- `validasiEmail()` memeriksa format email.
- `ringkasTeks()` membatasi panjang teks.

Function dipanggil dengan memuat file helper menggunakan `require_once`.

**Catatan:** Empat function di atas merupakan jawaban latihan. Pastikan function tambahan dimasukkan ke file project jika dosen meminta seluruh latihan dijalankan.

### 6.6 Latihan Terstruktur 3 – Router Aman

**Soal:** Kembangkan router dengan minimal lima rute, halaman 404, dan jangan menggunakan input URL secara langsung sebagai path file.

**Jawaban:**

Router dibuat di `index.php` menggunakan array `$routes`. Parameter `page` diperiksa menggunakan `array_key_exists()` sebelum file dimuat. Jika rute tidak ditemukan, status HTTP 404 diberikan dan halaman `views/404.php` ditampilkan.

**Contoh pengujian:**

- `index.php` menampilkan dashboard.
- `index.php?page=barang/list` menampilkan daftar barang.
- `index.php?page=barang/add` menampilkan form tambah barang.
- `index.php?page=admin/rahasia` seharusnya menampilkan halaman 404.
- Parameter `page` kosong atau bukan string ditangani sebagai rute tidak valid.

**Alasan menggunakan whitelist:**

Input URL tidak boleh langsung digabungkan menjadi path `require`, karena dapat membuka risiko pemanggilan file yang tidak dimaksudkan atau *path traversal*.

### 6.7 Latihan Terstruktur 4 – Refactoring CRUD

**Soal:** Refactor aplikasi CRUD sebelumnya mengikuti struktur direktori modular. Semua halaman harus menggunakan template bersama dan dapat diakses melalui router.

**Jawaban:**

Aplikasi CRUD barang diintegrasikan ke struktur modular. Koneksi database diletakkan pada `config/database.php` dan menggunakan MySQLi. Halaman barang dikelompokkan ke `modules/barang/`, template berada pada `views/`, function umum berada pada `helpers/functions.php`, dan akses halaman diatur oleh `index.php`.

Fitur yang diuji:

- **Create:** menambahkan data barang.
- **Read:** menampilkan daftar barang dari database.
- **Update:** mengubah data barang.
- **Delete:** menghapus data barang.

Data barang yang digunakan antara lain HP OPPO Android, HP Xiaomi Android, dan HP Samsung Android. Gambar produk disimpan pada folder `gambar/`.

### 6.8 URL Rewrite dengan .htaccess (Opsional)

Materi menjelaskan bahwa `.htaccess` dapat membuat URL lebih ringkas, misalnya dari `index.php?page=user/list` menjadi `/user/list`.

Contoh aturan:

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.+)$ index.php?page=$1 [QSA,L]
```

**Penjelasan:**

- `RewriteEngine On` mengaktifkan mesin rewrite.
- `RewriteCond` memeriksa bahwa permintaan bukan file atau direktori fisik yang sudah tersedia.
- `RewriteRule` meneruskan URL ke `index.php` dengan parameter `page`.
- Fitur ini memerlukan `mod_rewrite` aktif dan konfigurasi Apache mengizinkan penggunaan `.htaccess`.

**Status:** URL rewrite merupakan materi opsional. Project ini menggunakan pola URL `index.php?page=...`; aturan rewrite tidak menjadi syarat agar routing yang dibuat dapat berjalan.

## 7. Tantangan Mandiri

### 1. Menu Aktif (Active Navigation)

Menu aktif dapat ditentukan berdasarkan nilai parameter `page`, kemudian diberikan class CSS khusus pada tautan yang sesuai. Hal ini memudahkan pengguna mengetahui halaman yang sedang dibuka.

### 2. Helper Pesan Sukses dan Gagal CRUD

Dapat dibuat helper untuk menampilkan pesan seperti “Data berhasil ditambahkan” atau “Data gagal dihapus”. Pesan dapat disimpan sementara menggunakan session, lalu ditampilkan setelah proses CRUD.

### 3. Pembatasan Akses Setelah Login

Halaman tertentu dapat memeriksa status session login sebelum ditampilkan. Jika pengguna belum login, aplikasi mengarahkan pengguna ke halaman login. Modul login/logout tersedia pada project; pemeriksaan akses perlu diterapkan pada rute yang memang dibatasi.

### 4. URL Rewrite dengan .htaccess

Dapat diterapkan dengan aturan pada bagian 6.8 setelah `mod_rewrite` dan `AllowOverride` Apache dikonfigurasi.

**Catatan status:** Tantangan mandiri di atas merupakan pengembangan lanjutan dari materi. Fitur tidak dinyatakan sudah diterapkan apabila belum diuji pada project.

## 8. Pertanyaan Pemahaman dan Jawaban

**1. Jelaskan pengertian modularisasi program dan minimal tiga manfaatnya.**

Modularisasi adalah teknik membagi aplikasi menjadi bagian-bagian kecil berdasarkan fungsi atau tanggung jawab masing-masing.

Manfaatnya:
- Mengurangi pengulangan kode.
- Memudahkan pemeliharaan dan perbaikan.
- Memudahkan penggunaan kembali komponen.
- Membuat struktur program lebih mudah dipahami dan dikembangkan.

**2. Apa perbedaan include dan require ketika file yang dipanggil tidak ditemukan?**

`include` menghasilkan peringatan dan program umumnya tetap melanjutkan eksekusi. `require` menghasilkan error fatal sehingga eksekusi dihentikan.

**3. Mengapa require_once sesuai digunakan untuk memuat konfigurasi database?**

Karena konfigurasi database merupakan file penting yang harus tersedia. `require_once` memastikan file dimuat dan mencegah pemuatan berulang yang dapat menimbulkan deklarasi atau koneksi yang tidak diperlukan.

**4. Jelaskan perbedaan parameter, argumen, dan nilai return pada function.**

Parameter adalah variabel pada deklarasi function. Argumen adalah nilai yang dikirim saat function dipanggil. Nilai `return` adalah hasil yang dikembalikan oleh function kepada bagian program yang memanggilnya.

**5. Mengapa header dan footer sebaiknya dipisahkan dari konten halaman?**

Karena header dan footer digunakan bersama oleh banyak halaman. Pemisahan membuat tampilan konsisten dan perubahan cukup dilakukan pada satu file, sedangkan konten khusus tetap berada pada halaman masing-masing.

**6. Apa fungsi index.php pada pola routing yang dipraktikkan?**

`index.php` menjadi pintu masuk aplikasi. File ini membaca parameter `page`, memeriksa rute yang diizinkan, kemudian memuat halaman yang sesuai.

**7. Mengapa router sebaiknya menggunakan whitelist rute?**

Whitelist membatasi halaman yang boleh dimuat sehingga input URL tidak bebas menentukan file yang akan dijalankan. Hal ini membuat routing lebih aman dan terkontrol.

**8. Apa risiko jika input page langsung digabungkan menjadi path file yang di-require?**

Pengguna dapat mencoba memasukkan path yang tidak semestinya, termasuk percobaan *path traversal* atau pemanggilan file lain yang tidak diizinkan.

**9. Apa fungsi aturan RewriteCond dan RewriteRule pada .htaccess?**

`RewriteCond` menetapkan kondisi sebelum aturan rewrite dijalankan, misalnya memastikan permintaan bukan file atau direktori yang sudah ada. `RewriteRule` menentukan pola URL dan tujuan pengalihannya.

**10. Sebutkan bagian aplikasi CRUD yang paling tepat dipindahkan ke config, views, helpers, dan modules.**

- `config`: konfigurasi database dan konfigurasi aplikasi.
- `views`: header, footer, dashboard, dan tampilan bersama.
- `helpers`: function umum seperti format Rupiah, validasi, dan escaping.
- `modules`: fitur CRUD seperti daftar, tambah, edit, dan hapus data barang atau pengguna.

## 9. Debugging dan Kendala

| Kendala | Penyebab/Pemeriksaan | Solusi |
|---|---|---|
| Failed opening required | Path file salah atau file tidak tersedia. | Periksa struktur folder dan gunakan `__DIR__` untuk membentuk path. |
| Function already declared | File function dimuat lebih dari sekali. | Gunakan `require_once` atau `include_once`. |
| CSS tidak tampil | Path aset tidak sesuai dengan lokasi project. | Periksa alamat CSS pada template dan gunakan path yang sesuai. |
| Halaman 404 dari router | Nilai `page` tidak terdaftar pada whitelist. | Periksa ejaan parameter dan daftar rute. |
| URL rewrite tidak bekerja | `mod_rewrite` atau `AllowOverride` belum aktif. | Periksa konfigurasi Apache dan lokasi `.htaccess`. |
| Konten tampil ganda | Header/footer dipanggil dari lebih dari satu tempat. | Gunakan satu pengelola layout dan hindari pemanggilan berulang. |

## 10. Dokumentasi Screenshot

Screenshot hasil praktikum disimpan pada folder `screenshots/`.

### Struktur Folder

![Struktur folder project](screenshots/struktur-folder.png)

### Template

![Template 1](screenshots/template-1.png)

![Template 2](screenshots/template-2.png)

### Function

![Function PHP](screenshots/function.png)

### Routing

![Routing aplikasi](screenshots/routing.png)

### Dashboard

![Dashboard aplikasi](screenshots/dashboard.png)

### Data Barang

![Data barang](screenshots/data-barang.png)

### Pengujian CRUD

![Pengujian CRUD 1](screenshots/pengujian-crud-1.png)

![Pengujian CRUD 2](screenshots/pengujian-crud-2.png)

![Pengujian CRUD 3](screenshots/pengujian-crud-3.png)

![Pengujian CRUD 4](screenshots/pengujian-crud-4.png)

## 11. Kesimpulan

Praktikum 9 menerapkan modularisasi pada aplikasi PHP dengan memisahkan konfigurasi database, template tampilan, helper, modul fitur, dan aset. Aplikasi menggunakan router pada `index.php` dengan whitelist rute serta mengintegrasikan operasi CRUD barang menggunakan MySQLi.

Pemisahan tersebut membuat kode lebih terstruktur, mengurangi pengulangan, dan memudahkan pengembangan serta pemeliharaan aplikasi.

---

**Praktikum 9 – PHP Modular**