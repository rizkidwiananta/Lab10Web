# Lab12Web — Integrasi API dan Web Dinamis

## Identitas
- **Nama:** RIZKI DWI ANANTA
- **NIM:** 312510369
- **Mata Kuliah:** Pemrograman Web
- **Pertemuan:** 12
- **Topik:** REST API, JSON, HTTP Method, dan Fetch/AJAX (lanjutan Praktikum 10 dan 11)

## Tujuan Praktikum
1. Memahami API, REST, endpoint, request, response, dan JSON.
2. Mengenal HTTP method GET, POST, PUT/PATCH, dan DELETE.
3. Membangun endpoint yang menghasilkan JSON dengan status HTTP yang sesuai.
4. Mengambil dan mengirim data dengan Fetch tanpa memuat ulang halaman.
5. Menerapkan validasi dan autentikasi pada endpoint.

## Teknologi yang Digunakan
- PHP (OOP, session, JSON)
- MySQL dengan MySQLi (prepared statement)
- HTML, CSS, dan JavaScript (Fetch API)
- XAMPP
- Visual Studio Code

## Struktur Folder
Project ini melanjutkan base project Praktikum 10 dan 11 (folder `lab10_php_oop`). Bagian yang ditambahkan atau diubah diberi tanda.

```text
lab10_php_oop/
├── api/
│   └── artikel.php                (BARU)
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── artikel-api.js         (BARU)
├── class/
│   ├── Auth.php
│   ├── Database.php               (diubah: method user, artikel, kategori, getInsertId)
│   └── Form.php
├── helpers/
│   └── functions.php
├── module/
│   ├── artikel/                   (BARU: index, form, hapus, api-demo)
│   ├── kategori/                  (BARU: index, form)
│   ├── admin/
│   ├── auth/
│   ├── dashboard/
│   ├── home/
│   ├── kontak/
│   ├── profil/
│   ├── system/
│   └── user/
├── template/                      (diubah: menu baru pada sidebar.php)
├── screenshots/
├── .htaccess
├── config.php
├── database.sql
├── migrasi_praktikum11.sql
├── praktikum10_tambahan.sql       (BARU)
├── latihan_user.php               (BARU)
├── index.php                      (diubah: route baru)
└── README.md
```

## Cara Menjalankan
1. Letakkan folder project di `C:\xampp\htdocs\lab10_php_oop`.
2. Nyalakan **Apache** dan **MySQL** pada XAMPP. Pastikan `mod_rewrite` aktif.
3. Di phpMyAdmin, import `database.sql`, lalu `praktikum10_tambahan.sql`.
4. Periksa `config.php` (host `localhost`, user `root`, password kosong, database `latihan1`).
5. Registrasi dan login, lalu buka `http://localhost/lab10_php_oop/artikel/api-demo`.

## Daftar Endpoint API

Endpoint: `/lab10_php_oop/api/artikel.php` (memakai tabel `data_barang`).

| Method | URL | Akses | Sukses |
|---|---|---|---|
| GET | `api/artikel.php` | Publik | 200 |
| POST | `api/artikel.php` | Login + CSRF | 201 |
| PUT / PATCH | `api/artikel.php?id=5` | Login + CSRF | 200 |
| DELETE | `api/artikel.php?id=5` | Login + CSRF | 200 |

Request POST/PUT (header `Content-Type: application/json` dan `X-CSRF-Token`); PATCH cukup field yang diubah:

```json
{"nama":"Mouse","kategori":"Komputer","harga_beli":50000,"harga_jual":75000,"stok":10}
```

Response berhasil:

```json
{"success":true,"message":"Barang berhasil ditambahkan","id":5}
```

Status gagal: 400 (input/ID), 401 (belum login), 403 (CSRF), 404 (data tidak ada), 405 (method), 500 (server).

## Skema Tabel `users`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT(10), PRIMARY KEY, AUTO_INCREMENT | ID pengguna |
| `nama` | VARCHAR(100) | Nama pengguna |
| `email` | VARCHAR(100), UNIQUE | Email untuk login |
| `password_hash` | VARCHAR(255) | Hasil `password_hash()`, bukan password asli |
| `role` | VARCHAR(20), default `user` | `user` atau `admin` |

## Daftar Route

| Route | Akses |
|---|---|
| `/home`, `/profil`, `/kontak`, `/user/list` | Publik (tombol ubah dan hapus pada `user/list` hanya tampil jika sudah login) |
| `/auth/register`, `/auth/login` | Publik |
| `/auth/logout` | Mengakhiri session dan cookie session |
| `/dashboard` (`dashboard/index`) | Wajib login |
| `/profil/akun` | Wajib login (nama, email, dan role dari session) |
| `/user/add`, `/user/edit`, `/user/delete` | Wajib login |
| `/admin/kelola` | Role `admin` saja (selain itu 403) |
| `/artikel/index`, `/artikel/api-demo`, `/kategori/index` | Publik |
| `/artikel/tambah`, `/artikel/ubah`, `/artikel/hapus` | Wajib login |
| `/kategori/tambah`, `/kategori/ubah` | Wajib login |
| Route lain | 404 |

## Akun Uji
Password tidak dicantumkan pada repository.

| Email | Role | Cara membuat |
|---|---|---|
| `rizkidwiananta@gmail.com` | admin | Daftar lewat form registrasi, lalu ubah role lewat phpMyAdmin |
| `seto@gmail.com` | user | Daftar lewat form registrasi |

Perintah untuk menjadikan sebuah akun admin:

```sql
UPDATE users SET role = 'admin' WHERE email = 'rizkidwiananta@gmail.com';
```

---

## Langkah Kerja & Dokumentasi

### A. Persiapan Database
API memakai tabel `data_barang`. Tabel `kategori` dan `artikel` (database `latihan1`) serta `users` (database `latihan_oop`) dibuat lewat `praktikum10_tambahan.sql`.

### B. Endpoint GET (`api/artikel.php`)
Endpoint mengirim daftar barang dalam JSON murni tanpa header dan footer HTML.

**Screenshot JSON endpoint:**
![JSON endpoint](screenshots/p12-01-get-json.png)

### C. Mengambil Data dengan Fetch (`assets/js/artikel-api.js`)
Fungsi `loadArtikel()` memeriksa `response.ok`, lalu menampilkan data dengan `textContent`. Tersedia tampilan loading, data kosong, dan error.

**Screenshot halaman demo API:**
![halaman demo API](screenshots/p12-02-halaman-demo.png)

### D. Network Tab
Request GET diperiksa melalui DevTools → Network.

**Screenshot Network GET:**
![Network GET](screenshots/p12-03-network-get.png)

### E. POST Tanpa Login
Server menolak dengan status 401 dalam bentuk JSON, bukan redirect.

**Screenshot POST tanpa login:**
![POST tanpa login](screenshots/p12-04-post-401.png)

### F. POST Setelah Login
Form dikirim dengan Fetch tanpa reload. Server mengembalikan status 201 dan daftar diperbarui.

**Screenshot POST berhasil:**
![POST berhasil](screenshots/p12-05-post-201.png)

### G. Validasi Input
Data yang kosong atau tidak sesuai ditolak dengan status 400.

**Screenshot input tidak valid:**
![input tidak valid](screenshots/p12-06-post-400.png)

### H. Data di Database
Data hasil POST tersimpan pada tabel `data_barang`.

**Screenshot data tersimpan:**
![data tersimpan](screenshots/p12-07-database.png)

### I. PUT, PATCH, dan DELETE (Pengayaan)
Memakai ID pada query string, wajib login dan token CSRF. Query menggunakan prepared statement.

### J. Tambahan Praktikum 10
`latihan_user.php` untuk insert dan delete user, serta modul artikel (judul, kategori, status, tag, isi) dan modul kategori.

**Screenshot modul artikel:**
![modul artikel](screenshots/p12-08-artikel.png)

---

## Kendala dan Solusi

1. **Error `Table 'latihan1.artikel' doesn't exist` dan `Table 'latihan1.kategori' doesn't exist`.**
   Halaman Artikel dan Kategori gagal dibuka karena tabelnya belum dibuat.
   **Solusi:** membuat tabel `kategori` dan `artikel` melalui tab SQL phpMyAdmin.

---

## Hasil Akhir
Aplikasi Data Barang kini memiliki REST API berformat JSON dan halaman yang mengambil serta mengirim data dengan Fetch. Operasi tulis dilindungi login, token CSRF, dan validasi server.

---

## Kesimpulan
Melalui Praktikum 12, saya memahami cara membuat endpoint API, memakai HTTP method dan status yang sesuai, serta bertukar data JSON dengan Fetch tanpa memuat ulang halaman.

---

## Referensi
1. Modul Praktikum 12 — Integrasi API dan Web Dinamis.
2. Modul Praktikum 11 — Autentikasi dan Manajemen Sesi PHP.
3. Modul Praktikum 10 — PHP OOP dan Framework Modular.
4. MDN — Using the Fetch API: https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch
5. PHP Manual — `json_encode()`: https://www.php.net/manual/en/function.json-encode.php
6. PHP Manual — `json_decode()`: https://www.php.net/manual/en/function.json-decode.php
