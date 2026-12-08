# Sistem Informasi Mahasiswa (SIM Mahasiswa)

**Capstone Project 1 — Pemrograman Web I (Pertemuan 7)**  
Aplikasi web berbasis Laravel 11 untuk mengelola data mahasiswa dengan fitur CRUD lengkap, autentikasi manual, otorisasi berbasis role (RBAC) menggunakan middleware, validasi form, dan upload pas foto.

## Fitur Utama (BAB 1–19)
- **Struktur MVC Standar Laravel**: Pemisahan Model (`User`, `Mahasiswa`), Controller (`AuthController`, `DashboardController`, `MahasiswaController`), View (Blade + Master Layout), dan Routing (`routes/web.php`).
- **CRUD Data Mahasiswa**:
  - **Create**: Tambah data mahasiswa beserta upload pas foto (`storage/app/public/mahasiswa`).
  - **Read**: Daftar mahasiswa dengan pencarian (NIM, Nama, Email), filter Program Studi & Status, pagination, serta halaman detail.
  - **Update**: Edit data mahasiswa dan pembaruan foto (foto lama otomatis dihapus).
  - **Delete**: Hapus data mahasiswa beserta file fotonya.
- **Autentikasi Manual**: Login, Register, Logout menggunakan `Auth::attempt`, `Auth::login`, `Auth::logout`, proteksi CSRF, dan regenerasi session.
- **Role-Based Access Control (RBAC) via Middleware (`RoleMiddleware`)**:
  - `admin`: Akses penuh (Dashboard + Lihat, Tambah, Edit, Hapus data mahasiswa).
  - `user`: Akses baca saja (Dashboard + Lihat daftar & detail mahasiswa). Akses ke route create/edit/delete ditolak (`403 Forbidden`).
- **Validasi Form & Proteksi Input**: `StoreMahasiswaRequest` & `UpdateMahasiswaRequest` dengan pesan validasi bahasa Indonesia, pengecekan keunikan NIM/Email, validasi file gambar (`jpg, jpeg, png`, maks 2 MB), dan escaping Blade.

## Akun Demo (Hasil Seeder)
| Role | Email | Password |
| --- | --- | --- |
| Admin (Staf) | `staf@ubhinus.ac.id` | `password123` |
| User (Mahasiswa) | `mahasiswa@mhs.ubhinus.ac.id` | `password123` |

## Cara Menjalankan Proyek
1. Pastikan dependency sudah terpasang (`composer install`) dan file `.env` sudah dikonfigurasi (default menggunakan SQLite di `database/database.sqlite`).
2. Jalankan migrasi dan seeder:
   ```bash
   php artisan migrate:fresh --seed
   ```
3. Buat symbolic link storage (untuk menampilkan pas foto):
   ```bash
   php artisan storage:link
   ```
4. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
5. Buka `http://127.0.0.1:8000` di browser.

## Menjalankan Pengujian Otomatis
```bash
php artisan test
```
