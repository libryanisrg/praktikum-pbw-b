# praktikum-pbw-b
Repository untuk Tugas Praktikum PBW
# Tugas Praktikum Pemrograman Berbasis Web (PBW)

## Tugas 1 (Pertemuan 1)

### 5 Bagian Kode Penting:
1. `$_SERVER['REQUEST_METHOD'] === 'POST'`: Mengecek apakah form telah disubmit menggunakan metode POST sebelum memproses data hitungan.
2. `switch ($operator)`: Struktur kontrol yang mengevaluasi nilai operator matematika dan menjalankan blok kode yang sesuai (tambah, kurang, bagi, kali, atau modulus).
3. `htmlspecialchars()`: Fungsi keamanan penting untuk mencegah serangan XSS dengan mengubah karakter khusus HTML menjadi entitas HTML.
4. `foreach ($mahasiswa as $kunci => $nilai)`: Perulangan yang digunakan untuk menampilkan setiap key dan value dari array assosiatif biodata secara dinamis.
5. `function statusKelulusan(float $ipk): string`: Deklarasi fungsi dengan *type hinting* yang memastikan parameter input berupa angka desimal (float) dan wajib mengembalikan teks (string).

### 1 Error, Penyebab, dan Langkah Perbaikan:
* **Error:** `DivisionByZeroError` saat membagi angka dengan nol.
* **Penyebab:** Secara matematis angka tidak bisa dibagi nol, dan PHP akan menghasilkan error fatal jika operasi ini diteruskan tanpa pengecekan.
* **Langkah Perbaikan:** Menambahkan kondisi `if ($b == 0)` sebelum operasi pembagian atau modulus dieksekusi, lalu menampilkan pesan peringatan khusus ke layar.

### Screenshot Hasil Modifikasi
**Sebelum Modifikasi:**
![Screenshot Sebelum Tugas 1](screenshots/biodata_sebelum.jpeg)

**Sesudah Modifikasi:**
![Screenshot Sesudah Tugas 1](screenshots/biodata1_sesudah.png)
![Screenshot Sesudah Tugas 1](screenshots/biodata2_sesudah.png)

**Sebelum Modifikasi:**
![Screenshot Sebelum Tugas 1](screenshots/kalkulator_sebelum.jpeg)

**Sesudah Modifikasi:**
![Screenshot Sesudah Tugas 1](screenshots/kalkolator1_sesudah.png)
![Screenshot Sesudah Tugas 1](screenshots/kalkolator2_sesudah.png)
![Screenshot Sesudah Tugas 1](screenshots/kalkolator3_sesudah.png)

---

## Tugas 2 (Pertemuan 2)

### 5 Bagian Kode Penting:
1. `interface BisaDihitung`: Mendefinisikan kerangka standar (kontrak) bahwa setiap kelas yang mengimplementasikannya wajib memiliki metode `hargaAkhir()`.
2. `class ProdukDiskon extends Produk`: Menerapkan konsep *Inheritance* (pewarisan), di mana `ProdukDiskon` mewarisi properti dan metode dari *class parent* `Produk`.
3. `parent::__construct($nama, $harga)`: Memanggil konstruktor dari kelas induk (`Produk`) agar tidak perlu menulis ulang inisialisasi properti `$nama` dan `$harga` di kelas anak.
4. `protected string $nama`: Modifier akses `protected` memungkinkan properti ini diakses oleh kelas itu sendiri dan kelas turunannya, namun tidak bisa diakses langsung dari luar objek.
5. `throw new InvalidArgumentException()`: Cara standar untuk menangani dan melemparkan peringatan error ketika parameter yang diinputkan pengguna tidak lolos validasi (misalnya IPK di luar batas 0-4).

### 1 Error, Penyebab, dan Langkah Perbaikan:
* **Error:** `Uncaught InvalidArgumentException: IPK harus 0 sampai 4.`
* **Penyebab:** Terjadi saat menginisialisasi objek `Mahasiswa` baru, nilai parameter IPK yang dimasukkan melebihi rentang valid (misal: 4.5).
* **Langkah Perbaikan:** Pastikan nilai float yang dipassing pada saat memanggil `new Mahasiswa()` berada di rentang 0 hingga 4. Error handling ini sengaja dibuat agar objek selalu memiliki data yang valid.

### Screenshot Hasil Modifikasi
**Sebelum Modifikasi:**
![Screenshot Sebelum Tugas 2](screenshots/hitung_sebelum.jpeg)

**Sesudah Modifikasi:**
![Screenshot Sesudah Tugas 2](screenshots/hitung1_sesudah.png)
![Screenshot Sebelum Tugas 2](screenshots/hitung2_sesudah.png)

**Sebelum Modifikasi:**
![Screenshot Sebelum Tugas 2](screenshots/identitas_sebelum.jpeg)

**Sesudah Modifikasi:**
![Screenshot Sesudah Tugas 2](screenshots/identitas1_sesudah.png)
![Screenshot Sebelum Tugas 2](screenshots/identitas2_sesudah.png)

---

## Pertemuan 3 - Data Definition Language (DDL)

### Penjelasan Ringkas:
1. **CREATE DATABASE & TABLE**: Membuat database `akademik` beserta tabel `mahasiswa`, `dosen`, `mata_kuliah`, dan `krs`.
2. **Primary Key & Foreign Key**: Menghubungkan tabel `krs` dan `mata_kuliah` ke tabel induk (`mahasiswa` & `dosen`).
3. **Constraints**: Menerapkan validasi `CHECK` untuk nilai IPK (0.00 - 4.00) dan `UNIQUE` pada email.

### Screenshot Hasil:
![Struktur Tabel Pertemuan 3](screenshots/hasil-p3-1.png)
![Struktur Tabel Pertemuan 3](screenshots/hasil-p3-2.png)
![Struktur Tabel Pertemuan 3](screenshots/hasil-p3-3.png)

---

## Pertemuan 4 - Data Manipulation Language (DML)

### Penjelasan Ringkas:
1. **INSERT**: Memasukkan baris data mahasiswa baru ke dalam tabel `mahasiswa`.
2. **SELECT & WHERE**: Menyaring data mahasiswa dengan IPK >= 3.50 dan mengurutkannya.
3. **UPDATE & DELETE**: Memperbarui IPK mahasiswa serta menghapus baris data berdasarkan NIM.
4. **GROUP BY**: Merekap jumlah mahasiswa dan rata-rata IPK per program studi.

### Screenshot Hasil:
![Hasil Query Pertemuan 4](screenshots/hasil-p4.png)

## Pertemuan 7 - Konsep MVC (`penjualan-mvc`)

### Penjelasan Ringkas:
Pola arsitektur **MVC (Model–View–Controller)** memisahkan aplikasi web berbasis PHP dan MySQL menjadi tiga komponen utama agar kode lebih terstruktur, mudah dirawat, serta memudahkan kolaborasi dan pengembangan fitur:
1. **Model (`pertemuan7/models/ProdukModel.php`):** Mengelola data dan berinteraksi langsung dengan database MySQL (`SELECT`, `INSERT`, `UPDATE`, `DELETE`) menggunakan *prepared statement*.
2. **View (`pertemuan7/views/produk/`):** Menampilkan antarmuka pengguna berupa tabel daftar produk (`index.php`), form tambah produk (`create.php`), dan form ubah data produk (`edit.php`).
3. **Controller (`pertemuan7/controllers/ProdukController.php`):** Mengatur alur aksi pengguna (`index`, `create`, `store`, `edit`, `update`, `delete`) serta menghubungkan `Model` dan `View`.
4. **Router & Koneksi (`pertemuan7/index.php` & `pertemuan7/koneksi.php`):** Menghubungkan aplikasi ke database `db_penjualan` dan mengarahkan parameter `?action=...` ke method pada `ProdukController`.

### A. Struktur Folder MVC
![Struktur Folder](screenshots/Tgs7-StrukturFolder.png)

### B. Database & Tabel `produk` di phpMyAdmin
![Database phpMyAdmin](screenshots/Tgs7-Database.png)

### C. Halaman Daftar Produk (`index.php`)
![Halaman Index](screenshots/Tgs7-DataProduk.png)

### D. Halaman Create & Edit Produk (`create.php` & `edit.php`)
![Halaman Create](screenshots/Tgs7-CreateProduk.png)
![Halaman Edit](screenshots/Tgs7-EditProduk.png)

### D. Halaman Delete & Hasil Delete Produk (`create.php` & `edit.php`)
![Halaman Delete](screenshots/Tgs7-DeleteProduk.png)
![Halaman Hasil Delete](screenshots/Tgs7-HasilDeleteProduk.png)