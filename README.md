# Lab11Web — Autentikasi dan Manajemen Sesi PHP

## Identitas
- **Nama:** RIZKI DWI ANANTA
- **NIM:** 312510369
- **Mata Kuliah:** Pemrograman Web
- **Pertemuan:** 11
- **Topik:** Autentikasi dan Manajemen Sesi PHP (lanjutan Praktikum 10 — PHP OOP dan Framework Modular)

## Tujuan Praktikum
1. Memahami konsep autentikasi, otorisasi, session, dan cookie.
2. Membuat registrasi pengguna dengan password hash.
3. Mengimplementasikan login, logout, dan verifikasi password.
4. Mengelola session PHP serta membatasi akses route berdasarkan status login dan role.
5. Mengintegrasikan fitur autentikasi dengan class Database, router, module, dan template Praktikum 10.

## Teknologi yang Digunakan
- PHP (OOP, session, `password_hash()`, `password_verify()`)
- MySQL dengan MySQLi (prepared statement)
- HTML dan CSS
- XAMPP
- Visual Studio Code

## Struktur Folder
Project ini melanjutkan base project Praktikum 10 (folder `lab10_php_oop`). Bagian yang ditambahkan atau diubah pada Praktikum 11 diberi tanda.

```text
lab10_php_oop/
├── assets/
│   └── css/
│       └── style.css              (diubah: gaya form autentikasi)
├── class/
│   ├── Auth.php                   (BARU)
│   ├── Database.php               (diubah: 3 method baru)
│   └── Form.php
├── helpers/
│   └── functions.php
├── module/
│   ├── admin/                     (BARU)
│   │   └── kelola.php
│   ├── auth/                      (BARU)
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── register.php
│   ├── dashboard/
│   │   └── index.php              (diubah: wajib login, menampilkan data session)
│   ├── home/
│   │   └── index.php
│   ├── kontak/
│   │   └── index.php
│   ├── profil/
│   │   ├── index.php
│   │   └── akun.php               (BARU: profil dari session)
│   ├── system/
│   │   └── 404.php
│   └── user/
│       ├── list.php               (diubah: tombol aksi hanya untuk yang login)
│       ├── add.php
│       ├── edit.php
│       └── delete.php
├── template/
│   ├── header.php
│   ├── sidebar.php                (diubah: menu sesuai status login dan role)
│   └── footer.php
├── screenshots/                   (dokumentasi gambar)
├── gambar/
├── .htaccess
├── config.php
├── database.sql                   (diubah: tabel users)
├── migrasi_praktikum11.sql        (BARU)
├── index.php                      (diubah: session, route auth, proteksi route)
└── README.md
```

## Cara Menjalankan
1. Letakkan folder project di `C:\xampp\htdocs\lab10_php_oop`.
2. Nyalakan modul **Apache** dan **MySQL** pada XAMPP Control Panel. Pastikan `mod_rewrite` aktif.
3. Periksa konfigurasi database pada `config.php` (host `localhost`, user `root`, password kosong, database `latihan1`).
4. Buka `http://localhost/phpmyadmin/`, pilih database `latihan1`, lalu jalankan isi file `migrasi_praktikum11.sql` pada tab **SQL** untuk membuat tabel `users`. Jika database dibuat dari awal, cukup import `database.sql`.
5. Buka `http://localhost/lab10_php_oop/auth/register` untuk membuat akun, lalu login di `http://localhost/lab10_php_oop/auth/login`.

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
Tabel `users` belum ada pada database `latihan1` karena `database.sql` Praktikum 10 hanya berisi `data_barang`. Karena itu tabel dibuat lengkap dengan kolom `id`, `nama`, `email` (unik), `password_hash`, dan `role` menggunakan `migrasi_praktikum11.sql`.

**Screenshot:**
![Struktur Tabel users](screenshots/04-hash-password.png)

### B. Memperluas Class Database (`class/Database.php`)
Menambahkan method `findUserByEmail()` untuk mencari pengguna berdasarkan email, `registerUser()` untuk menyimpan pengguna baru dengan role `user`, dan `getAllUsers()` untuk halaman admin. Semua query memakai prepared statement. Method CRUD Praktikum 10 tidak diubah.

### C. Membuat Class Auth (`class/Auth.php`)
Class `Auth` memusatkan pemeriksaan status login dan role melalui method `check()`, `user()`, `requireLogin()`, dan `requireRole()`. Jika belum login, pengguna dialihkan ke `/auth/login`. Jika role tidak sesuai, server menjawab 403.

**Screenshot struktur direktori:**
![Struktur Direktori](screenshots/01-struktur-direktori.png)

### D. Memperbarui Front Controller (`index.php`)
`session_start()` dipanggil paling awal. Route autentikasi ditambahkan ke whitelist, dan route yang wajib login didaftarkan di `$protectedRoutes`. Route `admin/kelola` dibatasi role admin melalui `$roleRoutes`. Pemeriksaan dilakukan di server sebelum template menghasilkan output.

### E. Registrasi (`module/auth/register.php`)
Form menerima nama, email, password, dan konfirmasi password. Server memvalidasi input (nama dan email valid, password minimal 8 karakter, konfirmasi sama, email belum terdaftar). Password disimpan dengan `password_hash()`. Role selalu `user`, dan field `role` dari form diabaikan sehingga pengguna tidak bisa mendaftar sebagai admin.

**Screenshot registrasi berhasil:**
![Registrasi](screenshots/02-registrasi.png)

**Screenshot validasi:**
![Validasi Registrasi](screenshots/03-validasi.png)


### F. Login dan Logout (`module/auth/login.php`, `module/auth/logout.php`)
Login mengambil pengguna berdasarkan email lalu memeriksa password dengan `password_verify()`. Jika benar, `session_regenerate_id(true)` dipanggil dan data `id`, `nama`, `email`, `role` disimpan ke `$_SESSION["user"]` (tanpa password). Jika salah, pesan yang ditampilkan bersifat umum. Logout mengosongkan session, menghapus cookie session, lalu memanggil `session_destroy()`.

**Screenshot login gagal:**
![Login Gagal](screenshots/05-login-gagal.png)

### G. Dashboard dan Profil Akun
Dashboard menampilkan nama, email, dan role dari session. Halaman `profil/akun` menampilkan data akun yang sedang login. Keduanya hanya dapat dibuka setelah login.

**Screenshot profil akun:**
![Profil Akun](screenshots/11-profil-akun.png)

### H. Pembatasan Akses Route
Dashboard, profil akun, tambah, ubah, dan hapus barang tidak dapat dibuka tanpa login. Server mengalihkan ke halaman login.

**Screenshot akses ditolak setelah logout:**
![Akses Ditolak](screenshots/07-logout-akses-ditolak.png)

### I. Hak Akses Role
Route `admin/kelola` hanya dapat dibuka role `admin`. Role `user` mendapat respons 403. Menu "Kelola Pengguna" pada sidebar hanya tampil untuk admin, tetapi yang membatasi akses adalah pemeriksaan di router.

**Screenshot role user ditolak (403):**
![Role User 403](screenshots/09-role-user-403.png)

**Screenshot role admin berhasil:**
![Role Admin](screenshots/10-role-admin-kelola.png)

### J. Navigasi Template (`template/sidebar.php`)
Menu menyesuaikan status login. Pengguna yang belum login melihat Login dan Registrasi. Pengguna yang sudah login melihat Dashboard, Tambah Barang, Akun Saya, dan Logout, serta Kelola Pengguna khusus admin.

### K. Integrasi CRUD Praktikum 10
Halaman CRUD lama tetap berjalan. Daftar barang dapat dilihat siapa saja, sedangkan tambah, ubah, dan hapus hanya dapat dilakukan setelah login.

**Screenshot CRUD setelah login:**
![CRUD Setelah Login](screenshots/12-crud-setelah-login.png)

---

## Kendala dan Solusi

1. **Error `#1146 - Table 'latihan1.users' doesn't exist`.**
   Query `UPDATE users SET role = 'admin' ...` gagal karena tabel `users` belum ada di database. Modul mengasumsikan tabel tersebut sudah dibuat pada Praktikum 10, padahal `database.sql` hanya berisi tabel `data_barang`.
   **Solusi:** membuat tabel `users` lengkap lewat `migrasi_praktikum11.sql`, mendaftarkan akun melalui form registrasi terlebih dahulu, baru menjalankan `UPDATE` untuk mengubah role menjadi admin.

2. **Tampilan form registrasi dan profil belum rapi.**
   Label dan kolom isian berjejer ke samping karena CSS terbaru belum terpakai.
   **Solusi:** menambahkan gaya `.auth-form` dan `.tabel-profil` pada `assets/css/style.css`, lalu memuat ulang halaman tanpa cache dengan `Ctrl + F5`.

---

## Hasil Akhir
Aplikasi Data Barang kini memiliki fitur registrasi, login, logout, session, pembatasan akses route, dan role `user` serta `admin`. Password disimpan sebagai hash, query memakai prepared statement, dan pemeriksaan akses dilakukan di sisi server. Fitur CRUD, class Form, class Database, template, dan routing dari Praktikum 10 tetap berjalan.

---

## Kesimpulan
Melalui Praktikum 11, saya memahami alur autentikasi mulai dari registrasi dengan `password_hash()`, verifikasi dengan `password_verify()`, pembuatan session setelah login, sampai penghapusan session saat logout. Saya juga memahami perbedaan autentikasi dan otorisasi, serta bahwa menyembunyikan menu tidak cukup sehingga akses harus diperiksa di sisi server pada setiap route yang dilindungi.

---

## Referensi
1. Modul Praktikum 11 — Autentikasi dan Manajemen Sesi PHP.
2. Modul Praktikum 10 — PHP OOP dan Framework Modular.
3. PHP Manual — Sessions: https://www.php.net/manual/en/book.session.php
4. PHP Manual — `password_hash()`: https://www.php.net/manual/en/function.password-hash.php
5. PHP Manual — `password_verify()`: https://www.php.net/manual/en/function.password-verify.php
6. PHP Manual — MySQLi Prepared Statements: https://www.php.net/manual/en/mysqli.quickstart.preparedstatements.php
