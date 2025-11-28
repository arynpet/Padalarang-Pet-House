# Padalarang Pet House - Aplikasi CRUD Hewan

Aplikasi manajemen data hewan sederhana untuk Padalarang Pet House.

## Informasi Pembuat
* **Nama Siswa:** Muhammad Aryan Veda Pratama
* **Bahasa Pemrograman:** PHP Native (Versi 8.2.12)
* **Database:** MySQL
* **Frontend:** HTML + Tailwind CSS (via CDN)

## Struktur Fitur
Aplikasi ini memiliki fitur CRUD:
1.  **Create:** Menambahkan data hewan baru.
2.  **Read:** Menampilkan daftar hewan dalam tabel.
3.  **Update:** Mengedit informasi hewan yang sudah ada.
4.  **Delete:** Menghapus data hewan yang tidak diperlukan.
5.  **Search:** Mencari data hewan secara real-time berdasarkan nama atau jenis hewan.

## Cara Menjalankan Aplikasi

### 1. Persiapan Database
1.  Buka aplikasi **XAMPP** dan jalankan modul **Apache** dan **MySQL**.
2.  Buka browser dan akses `http://localhost/phpmyadmin`.
3.  Buat database baru dengan nama `padalarang_pet_house`.
4.  Klik tab **Import**, pilih file `database.sql` yang ada di folder proyek ini, lalu klik **Go**.

### 2. Konfigurasi Proyek
1.  Salin folder proyek ini ke dalam folder `htdocs` di dalam instalasi XAMPP Anda (biasanya `C:\xampp\htdocs\padalarang-pet-house`).
2.  Buka file `koneksi.php` dan pastikan konfigurasi sesuai dengan XAMPP Anda (default: user `root`, password kosong).

### 3. Menjalankan di Browser
1.  Buka browser (Chrome/Firefox/Edge).
2.  Akses alamat: `http://localhost/padalarang-pet-house/`
3.  Aplikasi siap digunakan.

### Catatan Penting
1.  **Folder Uploads:** Pastikan Anda membuat folder bernama `uploads` di dalam direktori proyek agar fitur upload gambar berfungsi.