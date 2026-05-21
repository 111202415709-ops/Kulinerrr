# Kuliner App - Aplikasi Manajemen Kuliner

Aplikasi berbasis web untuk manajemen tempat kuliner, ulasan, dan kategori, dilengkapi dengan API RESTful yang lengkap.

## Fitur Utama

- **Manajemen CRUD Lengkap**: Kelola Tempat Kuliner, Kategori, Tag, dan Ulasan.
- **Sistem Autentikasi**: Login & Registrasi untuk Pengguna dan Kontributor.
- **Role Management**: Admin dan Kontributor dengan akses yang berbeda.
- **Upload File**: Unggah foto tempat kuliner dengan validasi gambar.
- **API RESTful**: Endpoint lengkap untuk integrasi mobile atau pihak ketiga.
- **Keamanan API**: Autentikasi berbasis API Key (`X-API-KEY`).
- **Caching**: Optimasi performa dengan caching data pada API.
- **Validasi Input**: Validasi ketat pada sisi server untuk semua input.
- **Flash Messages**: Feedback visual untuk setiap aksi pengguna.

## Arsitektur & Teknologi

- **Framework**: CodeIgniter 4 (MVC Architecture)
- **Database**: MySQL / MariaDB
- **Library Kustom**: `FileService` untuk manajemen file.
- **Helper Kustom**: `culinary_helper` untuk utilitas aplikasi.
- **API Response**: Menggunakan `ResponseTrait` untuk standar JSON REST.

## Panduan Instalasi

1. **Clone Repositori**:
   ```bash
   git clone <repository-url>
   cd kuliner-app
   ```

2. **Instal Dependensi**:
   ```bash
   composer install
   ```

3. **Konfigurasi Environment**:
   Salin file `env` menjadi `.env` dan sesuaikan pengaturan database:
   ```bash
   cp env .env
   ```
   Edit `.env`:
   ```env
   database.default.hostname = localhost
   database.default.database = kuliner_db
   database.default.username = root
   database.default.password = 
   database.default.DBDriver = MySQLi
   ```

4. **Migrasi Database**:
   ```bash
   php spark migrate
   ```

5. **Seeding Data (Opsional)**:
   ```bash
   php spark db:seed UserSeeder
   php spark db:seed CategorySeeder
   ```

6. **Jalankan Server**:
   ```bash
   php spark serve
   ```
   Aplikasi dapat diakses di `http://localhost:8080`.

## Dokumentasi API

Semua endpoint API (kecuali yang publik) membutuhkan header:
`X-API-KEY: <your_api_key>`

### Endpoints

| Method | Endpoint | Deskripsi | Auth |
|--------|----------|-----------|------|
| GET | `/api/places` | List semua tempat kuliner | Ya |
| GET | `/api/places/(:num)` | Detail tempat kuliner | Ya |
| POST | `/api/places` | Tambah tempat kuliner baru | Ya |
| PUT | `/api/places/(:num)` | Update tempat kuliner | Ya |
| DELETE| `/api/places/(:num)` | Hapus tempat kuliner | Ya |
| GET | `/api/public/kuliner` | Pencarian publik (radius) | Tidak |

## Struktur Database (ERD)

Lihat file [ERD.md](./ERD.md) untuk visualisasi database.

---
Dikembangkan dengan ❤️ menggunakan CodeIgniter 4.
