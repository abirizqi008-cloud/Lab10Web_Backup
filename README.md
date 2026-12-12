# Lab10Web_Backup

# PRAKTIKUM 11 – AUTENTIKASI DAN OTORISASI

## 1. Identitas Praktikum
- **Nama** : Muhammad Agusti Abi Rizqi
- **NIM / Kelas** : 312510042 / I253A
- **Prodi. / Semester** : Teknik Informatika / 3
- **Mata Kuliah** : Pemrograman Web
- **Dosen Pengampu** : Agung Nugroho, S.Kom., M.Kom.

## 2. Deskripsi Praktikum
Praktikum ini membahas penerapan autentikasi dan otorisasi pada aplikasi web menggunakan PHP dan MySQL. Tujuannya adalah membuat sistem login, registrasi, session, serta pembatasan hak akses pengguna agar aplikasi lebih aman.

## 3. Tujuan Praktikum
1. Memahami proses autentikasi dan otorisasi.
2. Membuat fitur registrasi dan login pengguna.
3. Menerapkan keamanan password menggunakan `password_hash()` dan `password_verify()`.
4. Mengelola session menggunakan PHP.
5. Membatasi akses halaman berdasarkan status login dan role pengguna.
6. Memahami proses logout dan pengamanan dashboard.

## 4. Fitur yang Dibuat
- Registrasi akun pengguna.

![Halaman Registrasi](gambar/halamanregistrasi.jpg)

- Login menggunakan username dan password.

![Login](gambar/halamanlogin2.jpg)

- Penyimpanan password dalam bentuk hash.
- Pengelolaan session pengguna.
- Dashboard setelah berhasil login.

![Halaman Dashboard Setelah Login](gambar/halamandashboard1.jpg)

- Navigasi berdasarkan status login.
- Logout pengguna.
- Pembatasan akses dashboard bagi pengguna yang belum login.

![Akses Pengguna](gambar/logoutdanproteksihalaman.jpg)

- Menampilkan daftar artikel.

![Daftar Artikel](gambar/daftrahalamanartikel.jpg)

- Menambah, mengedit, dan menghapus artikel.

![Menambahkan Artikel](gambar/tambahartikel.jpg)

![Mengedit Artikel](gambar/ubahartikel.jpg)

![Menghapus Artikel](gambar/hapusartikel.jpg)

## 5. File Penting
- `Database.php` – Mengatur koneksi database.
- `Auth.php` – Mengelola autentikasi pengguna.
- `index.php` – Halaman utama dan pengaturan routing.

Selain file tersebut, terdapat file pendukung untuk halaman login, registrasi, dashboard, dan pengelolaan artikel.

## 6. Langkah Menjalankan Program
1. Jalankan Apache dan MySQL melalui XAMPP.
2. Simpan project di folder `D:\xampp\htdocs\lab10web_backup`.
3. Pastikan database dan tabel yang dibutuhkan sudah tersedia.
4. Buka browser.
5. Akses alamat `http://localhost/lab10web_backup/`.
6. Lakukan registrasi akun jika belum memiliki akun.
7. Login menggunakan akun yang telah dibuat.
8. Setelah berhasil login, pengguna dapat mengakses dashboard dan mengelola artikel.
9. Klik logout untuk keluar dari aplikasi.

## 7. Hasil Pengujian
Pengujian praktikum telah dilakukan dengan hasil sebagai berikut:

- Registrasi pengguna berhasil.
- Login berhasil menggunakan akun yang terdaftar.
- Dashboard berhasil ditampilkan setelah login.
- Logout berhasil dilakukan.
- Dashboard tidak dapat diakses setelah logout tanpa login kembali.
- Daftar artikel berhasil ditampilkan.
- Penambahan artikel berhasil.
- Pengeditan artikel berhasil.
- Penghapusan artikel berhasil.

Seluruh fitur utama berhasil dijalankan sesuai dengan tujuan praktikum.

## 8. Kesimpulan
Praktikum 11 berhasil menerapkan sistem autentikasi dan otorisasi menggunakan PHP dan MySQL. Melalui praktikum ini, dapat dipahami cara membuat login, registrasi, mengelola session, mengamankan password, serta membatasi akses pengguna. Sistem juga berhasil diuji melalui fitur pengelolaan artikel dan proses logout.