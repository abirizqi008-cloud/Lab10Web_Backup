# Lab10Web_Backup

# PRAKTIKUM 11 – AUTENTIKASI DAN MANAJEMEN SESI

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

2. Simpan project di folder `D:\xampp\htdocs\lab10web_backup\`.
=======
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

---

# PRAKTIKUM 12 – INTEGRASI API, dan WEB DINAMIS

## 1. Deskripsi Praktikum
Praktikum ini membahas integrasi API dan pengembangan web dinamis menggunakan PHP, REST API, JSON, JavaScript Fetch API, dan AJAX. Praktikum ini merupakan pengembangan dari aplikasi modular PHP OOP yang telah dibuat sebelumnya.

## 2. Tujuan Praktikum
1. Memahami konsep API dan REST API.
2. Memahami format pertukaran data JSON.
3. Memahami penggunaan HTTP method GET, POST, PUT, dan DELETE.
4. Menghubungkan JavaScript dengan API menggunakan Fetch API.
5. Menampilkan data artikel secara dinamis.
6. Menerapkan autentikasi pada operasi API yang memerlukan login.

## 3. Fitur yang Dibuat
- Menampilkan daftar artikel melalui API menggunakan metode GET.
- Menambahkan artikel baru menggunakan metode POST.
- Mengubah artikel menggunakan metode PUT.
- Menghapus artikel menggunakan metode DELETE.
- Mengirim dan menerima data menggunakan format JSON.
- Menggunakan JavaScript Fetch API untuk berkomunikasi dengan server.
- Menampilkan daftar artikel secara dinamis pada halaman web.
- Membatasi penambahan, pengubahan, dan penghapusan artikel bagi pengguna yang belum login.

## 4. File Tambahan
- `api/artikel.php` – Menangani permintaan API untuk data artikel.
- `assets/js/artikel-api.js` – Mengatur komunikasi antara halaman web dan API menggunakan Fetch API.
- `module/artikel/api-demo.php` – Menampilkan halaman demonstrasi integrasi API.
- `index.php` – Menambahkan routing untuk halaman demonstrasi API.

## 5. Alamat API dan HTTP Method

Endpoint API:

`http://localhost/lab10web_backup/api/artikel.php`

| HTTP Method | Fungsi |
|---|---|
| GET | Mengambil daftar artikel. |
| POST | Menambahkan artikel baru. |
| PUT | Mengubah artikel berdasarkan ID. |
| DELETE | Menghapus artikel berdasarkan ID. |

Data dikirim dan diterima menggunakan format JSON.

## 6. Langkah Menjalankan Program
1. Jalankan Apache dan MySQL melalui XAMPP.
2. Pastikan database `latihan_oop` tersedia.
3. Buka project `lab10web_backup` melalui VS Code.
4. Buka browser dan akses `http://localhost/lab10web_backup/`.
5. Login menggunakan akun yang sudah terdaftar untuk menguji operasi penulisan data.
6. Buka halaman `http://localhost/lab10web_backup/artikel/api-demo`.
7. Uji fitur menampilkan daftar artikel dan menambahkan artikel melalui formulir.
8. Uji metode PUT dan DELETE melalui Console pada Developer Tools browser.
9. Periksa hasil pengujian melalui tab Network dan Console.

## 7. Hasil Pengujian
Pengujian API telah dilakukan dengan hasil sebagai berikut:

- **GET:** Berhasil mengambil daftar artikel dengan status HTTP 200 OK.

- **POST:** Berhasil menambahkan artikel baru dengan status HTTP 201 Created.

![Pengujian POST HTTP 201 OK](gambar/ujiPOST201.jpg)

- **PUT:** Berhasil mengubah data artikel dengan status HTTP 200 OK.

![Pengujian PUT HTTP 200 OK](gambar/ujiPUT200.jpg)

- **DELETE:** Berhasil menghapus artikel dengan status HTTP 200 OK.

![Pengujian Delete HTTP 200 OK Setelah Login](gambar/ujiDELETEAPI.jpg)

![Pengujian Delete HTTP 401 tanpa Login](gambar/ujiDELETEtanpaLogin.jpg)

- **Validasi data:** Permintaan POST dengan judul dan isi kosong ditolak dengan status HTTP 400 Bad Request.

![Pengujian POST dengan judul dan isi kosong](gambar/ujiPOST400.jpg)

- **Autentikasi:** Permintaan POST tanpa login ditolak dengan status HTTP 401 Unauthorized.

![Pengujian POST tanpa Login](gambar/ujiPOST401.jpg)

- **Method tidak diizinkan:** Permintaan menggunakan metode yang tidak didukung ditolak dengan status HTTP 405 Method Not Allowed.

![Pengujian permintaan metode yang tidak didukung ditolak](gambar/ujiHTTP405.jpg)

## 8. Kesimpulan
Praktikum 12 berhasil menerapkan integrasi API dan web dinamis pada aplikasi modular PHP OOP. Melalui praktikum ini, dapat dipahami penggunaan REST API, format JSON, serta metode HTTP GET, POST, PUT, dan DELETE. Integrasi Fetch API juga berhasil dilakukan sehingga data artikel dapat ditampilkan dan dikelola secara dinamis. Pengujian menunjukkan bahwa fitur API berjalan sesuai dengan fungsi dan aturan autentikasi yang diterapkan.

---

**Kesimpulan Akhir**

Pengembangan aplikasi `lab10web_backup` pada Praktikum 11 dan Praktikum 12 berhasil menambahkan fitur autentikasi, manajemen sesi, serta integrasi REST API. Aplikasi dapat mengelola artikel melalui PHP, MySQL, JSON, dan JavaScript Fetch API.

=======
<<<<<<< HEAD
=======
# Praktikum 13 - Testing, Debugging, Evaluasi Performa, dan Usability
>>>>>>> 26c0b67 (Update README.md)

Deskripsi Praktikum

Praktikum 13 merupakan lanjutan dari Praktikum 12 yang membahas integrasi API dan web dinamis. Pada praktikum ini dilakukan pengujian aplikasi, debugging, evaluasi performa, serta pemeriksaan usability untuk mengetahui apakah aplikasi berjalan dengan baik, responsif, dan mudah digunakan.

Tujuan Praktikum

Menguji fungsi-fungsi yang terdapat pada aplikasi web.

Memastikan API dapat mengambil, menambahkan, mengubah, dan menghapus data.

Menguji validasi input dan penanganan kesalahan.

Mengidentifikasi respons HTTP dari API.

Mengukur performa aplikasi menggunakan Chrome DevTools.

Mengevaluasi kemudahan penggunaan aplikasi (usability).

Tools yang Digunakan

Visual Studio Code

XAMPP (Apache dan MySQL)

Google Chrome

Chrome Developer Tools (DevTools)

PHP

JavaScript Fetch API

Database MySQL

Langkah-Langkah dan Hasil Pengujian

1. Pengujian Halaman Daftar Artikel (Usability)

Memeriksa tampilan halaman daftar artikel, menu navigasi, pencarian artikel, serta tombol tambah, ubah, dan hapus.

Hasil: Halaman daftar artikel dapat ditampilkan dan fitur navigasi dapat digunakan.

2. Pengujian API GET (HTTP 200 OK)

Melakukan pengujian metode GET untuk mengambil data artikel dari database melalui API.

Hasil: API berhasil mengambil dan menampilkan data artikel dalam format JSON.

3. Pengujian API POST dengan Data Kosong (HTTP 400 Bad Request)

Mengirimkan data artikel tanpa mengisi judul dan isi artikel untuk menguji validasi input.

Hasil: API menolak data kosong dan memberikan respons HTTP 400 Bad Request.

4. Pengujian API POST Tanpa Login (HTTP 401 Unauthorized)

Menguji akses penambahan artikel melalui API ketika pengguna belum login.

Hasil: API menolak permintaan dan memberikan respons HTTP 401 Unauthorized.

5. Pengujian API PUT (HTTP 200 OK)

Melakukan pengujian metode PUT untuk mengubah data artikel yang sudah tersimpan.

Hasil: Data artikel berhasil diperbarui dan API memberikan respons HTTP 200 OK.

6. Pengujian API DELETE (HTTP 200 OK)

Melakukan pengujian metode DELETE untuk menghapus data artikel berdasarkan ID.

Hasil: Data artikel berhasil dihapus dan API memberikan respons HTTP 200 OK.

7. Pengujian Evaluasi Performa Menggunakan Chrome DevTools

Merekam aktivitas aplikasi melalui menu Performance pada Chrome DevTools untuk mengetahui aktivitas pemrosesan halaman.

Hasil: Rekaman Performance berhasil dilakukan dan disimpan dalam bentuk file Performance Trace.

8. Pengujian Summary Hasil Pengukuran Performa

Memeriksa bagian Summary pada Chrome DevTools untuk melihat hasil pengukuran, seperti Scripting, System, Rendering, Painting, dan Total.

Hasil: Ringkasan pengukuran performa berhasil ditampilkan. Hasil rekaman menunjukkan durasi sekitar 56,42 detik, dengan rincian yang terlihat pada Summary.

Ringkasan Hasil Pengujian

No.

Nama Pengujian

Hasil

1

Halaman Daftar Artikel (Usability)

Berhasil

2

API GET

HTTP 200 OK

3

API POST Data Kosong

HTTP 400

4

API POST Tanpa Login

HTTP 401

5

API PUT

HTTP 200 OK

6

API DELETE

HTTP 200 OK

7

Rekaman Performance

Berhasil

8

Summary Performa

Berhasil

Kesimpulan

Berdasarkan Praktikum 13, pengujian aplikasi dilakukan untuk memastikan fitur-fitur berjalan sesuai fungsinya. Pengujian API menunjukkan bahwa aplikasi dapat mengambil, menambahkan, mengubah, dan menghapus data serta menangani kesalahan input dan akses tanpa login.

Evaluasi menggunakan Chrome DevTools juga berhasil menampilkan rekaman aktivitas aplikasi dan ringkasan pengukuran performa. Dengan demikian, pengujian dan evaluasi dapat membantu mengetahui kondisi aplikasi serta menjadi dasar untuk perbaikan dan pengembangan selanjutnya.

Dokumentasi Praktikum 13

Simpan screenshot hasil pengujian pada folder gambar, kemudian gunakan nama file berikut:

gambar/
├── praktikum13/
│   ├── pengujian-usability.jpg
│   ├── pengujian-api-get.jpg
│   ├── pengujian-api-post-400.jpg
│   ├── pengujian-api-post-401.jpg
│   ├── pengujian-api-put.jpg
│   ├── pengujian-api-delete.jpg
│   ├── performance-recording.jpg
│   └── performance-summary.jpg

Contoh penyisipan gambar di README.md:

#### 1. Pengujian Halaman Daftar Artikel (Usability)

![Pengujian Usability](gambar/daftarartikel.jpg)

#### 2. Pengujian API GET

![Pengujian API GET](gambar/ujiPUT200.jpg)

#### 3. Pengujian API POST Data Kosong (HTTP 400)

![Pengujian API POST 400](gambar/ujiPOST400.jpg)

#### 4. Pengujian API POST Tanpa Login (HTTP 401)

![Pengujian API POST 401](gambar/ujiPOST401.jpg)

#### 5. Pengujian API PUT sebelum Login

![Pengujian API PUT](gambar/ujiPOST401.jpg)

#### 6. Pengujian API DELETE sesudah login

![Pengujian API DELETE](gambar/ujiDELETEAPI.jpg)

#### 7. Hasil Rekaman Performance

![Performance Recording](gambar/hasilrekamanperformance1.png)

![Performance Recording](gambar/hasilrekamanperformance2.png)

![Performance Recording](gambar/hasilrekamanperformance3.png)

![Performance Recording](gambar/hasilrekamanperformance4.png)

#### 8. Summary Hasil Pengukuran Performa

![Performance Summary](gambar/hasilrekamanperformance(summary).jpg)