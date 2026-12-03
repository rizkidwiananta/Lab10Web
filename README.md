# Lab10Web — Praktikum 10 PHP OOP dan Framework Modular

## Identitas

- **Nama:** RIZKI DWI ANANTA
- **NIM:** 312510369
- **Mata Kuliah:** Pemrograman Web
- **Pertemuan:** 10
- **Topik:** PHP OOP dan Framework Modular

---

## Tujuan Praktikum

1. Memahami konsep Object-Oriented Programming (OOP) pada PHP.
2. Membuat class, object, property, constructor, dan method.
3. Membuat class Form untuk menghasilkan elemen formulir HTML.
4. Membuat class Database untuk mengelola koneksi dan operasi database.
5. Memahami struktur aplikasi PHP modular dan sistem routing.
6. Mengintegrasikan konsep OOP dan modular dengan fitur CRUD.

---

## Teknologi yang Digunakan

- PHP
- MySQL
- MySQLi
- HTML
- CSS
- XAMPP
- Visual Studio Code

---

## Struktur Folder

```text
lab10_php_oop/
├── assets/
│   └── css/
│       └── style.css
├── class/
│   ├── Database.php
│   └── Form.php
├── helpers/
│   └── functions.php
├── module/
│   ├── dashboard/
│   │   └── index.php
│   ├── home/
│   │   └── index.php
│   ├── profil/
│   │   └── index.php
│   ├── kontak/
│   │   └── index.php
│   ├── system/
│   │   └── 404.php
│   └── user/
│       ├── list.php
│       ├── add.php
│       ├── edit.php
│       └── delete.php
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── gambar/
├── .htaccess
├── config.php
├── database.sql
├── index.php
├── mobil.php
├── mahasiswa.php
├── produk.php
├── form_input.php
├── database_test.php
└── README.md
```

---

## Cara Menjalankan

1. Letakkan folder proyek di dalam `C:\xampp\htdocs\lab10_php_oop`.
2. Jalankan **Apache** dan **MySQL** melalui XAMPP.
3. Buka `http://localhost/phpmyadmin/`.
4. Import file `database.sql` untuk membuat database `latihan1` dan tabel `data_barang`.
5. Periksa konfigurasi koneksi pada file `config.php`.
6. Buka browser dan akses:

   `http://localhost/lab10_php_oop/dashboard`

7. Gunakan menu navigasi untuk membuka halaman aplikasi dan Data Barang.

---

## Langkah Kerja & Dokumentasi

### A. Membuat Class dan Object

Membuat file `mobil.php` dan `mahasiswa.php` sebagai latihan dasar OOP. Class Mobil memiliki property warna, merk, dan harga serta method untuk mengubah warna dan menampilkan informasi mobil.

Class Mahasiswa digunakan untuk menyimpan data mahasiswa dan mengubah program studi. Latihan ini menunjukkan penggunaan object, constructor, property, dan method.


### B. Membuat Class Produk

Membuat file `produk.php` sebagai latihan pengayaan OOP. Class Produk memiliki data kode, nama, harga, dan stok. Method digunakan untuk mengubah harga, menambah stok, dan menampilkan informasi produk.


### C. Membuat Class Form (`class/Form.php`)

Membuat class Form untuk membantu menghasilkan elemen formulir HTML. Field yang digunakan meliputi text, textarea, select, radio, checkbox, password, date, dan file.

Pengujian dilakukan melalui `form_input.php`. Data formulir dikirim menggunakan metode POST dan ditampilkan kembali pada halaman.


### D. Membuat Class Database (`class/Database.php`)

Membuat class Database untuk menghubungkan aplikasi PHP dengan MySQL menggunakan MySQLi. Class ini menyediakan method untuk menjalankan query serta mengambil, menambah, mengubah, dan menghapus data barang.

Konfigurasi koneksi disimpan pada `config.php`, sedangkan struktur database tersedia pada `database.sql`.


### E. Membuat Struktur Framework Modular

Membagi halaman aplikasi ke dalam folder `module/`, class ke dalam folder `class/`, template ke dalam folder `template/`, dan fungsi bantuan ke dalam folder `helpers/`.

Pemisahan ini membuat kode lebih terorganisasi dan memudahkan pengembangan aplikasi.


### F. Membuat Sistem Routing (`index.php`)

Membuat `index.php` sebagai front controller untuk mengatur halaman yang akan ditampilkan berdasarkan URL. Daftar route digunakan agar hanya halaman yang telah ditentukan yang dapat diakses.

File `.htaccess` membantu mengarahkan URL ke front controller. Jika route tidak ditemukan, aplikasi menampilkan halaman 404.


### G. Membuat Halaman dan Template

Membuat halaman Dashboard, Home, Profil, dan Kontak di dalam folder `module/`. Bagian tampilan yang digunakan bersama dipisahkan ke dalam `template/header.php`, `template/sidebar.php`, dan `template/footer.php`.


### H. Mengintegrasikan CRUD Data Barang

Mengintegrasikan fitur CRUD dari Praktikum 9 menggunakan class Database. Modul pengelolaan data berada di folder `module/user`.

- `list.php` untuk menampilkan data barang (Read).
- `add.php` untuk menambahkan data barang (Create).
- `edit.php` untuk mengubah data barang (Update).
- `delete.php` untuk menghapus data barang (Delete).

Form tambah dan edit juga mendukung unggah gambar barang.


---

## Hasil Akhir Praktikum

Aplikasi Lab10Web menggabungkan latihan OOP dan framework modular. Aplikasi memiliki contoh class dan object, formulir yang dibuat melalui class Form, koneksi database melalui class Database, sistem routing, template halaman, serta fitur CRUD data barang.


---

## Kesimpulan

Melalui Praktikum 10, saya mempelajari penerapan konsep OOP dengan membuat class dan object serta menggunakan property dan method. Saya juga memahami penggunaan class Form dan Database, serta penerapan framework modular melalui pemisahan folder, template, dan routing.

Integrasi dengan CRUD data barang menunjukkan bahwa konsep OOP dan modular dapat digunakan untuk membuat aplikasi PHP yang lebih terstruktur dan mudah dikembangkan.

---

## Referensi

1. Modul Praktikum 10 — PHP OOP dan Framework Modular.
2. Modul Praktikum 9 — PHP Modular.
3. Dokumentasi PHP: https://www.php.net/docs.php
4. Dokumentasi MySQL: https://dev.mysql.com/doc/
