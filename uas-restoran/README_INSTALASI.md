# UAS Restoran - Data Menu Restoran

Project Ujian Akhir Semester Rekayasa Web menggunakan Laravel 12.

## Spesifikasi Project

- **Framework**: Laravel 12
- **PHP Version**: 8.3
- **Database**: MySQL (db_uas_restoran)
- **Tema**: Data Menu Restoran
- **Fitur**: 
  - Authentication (Login/Logout)
  - CRUD Menu
  - Upload Gambar
  - Export PDF
  - DataTables
  - SweetAlert2
  - Bootstrap 5
  - Responsive Design

## Requirement

- PHP >= 8.3
- Composer
- MySQL
- Extension PHP: OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath, Fileinfo

## Instalasi

### 1. Clone atau Extract Project

```bash
cd C:\laragon\www\UAS_Restoran
```

### 2. Install Dependencies

```bash
cd uas-restoran
composer install
```

### 3. Konfigurasi Database

Pastikan MySQL sudah running (jika menggunakan Laragon, start Apache & MySQL).

Buat database dengan nama `db_uas_restoran`:

```sql
CREATE DATABASE db_uas_restoran;
```

Atau melalui phpMyAdmin:
1. Buka http://localhost/phpmyadmin
2. Klik tab "Databases"
3. Isi nama database: `db_uas_restoran`
4. Klik "Create"

### 4. Setup Environment

File `.env` sudah dikonfigurasi dengan:
- Database: `db_uas_restoran`
- Username: `root`
- Password: (kosong)

Jika password MySQL Anda berbeda, edit file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_uas_restoran
DB_USERNAME=root
DB_PASSWORD=password_anda
```

### 5. Generate Application Key (jika belum)

```bash
php artisan key:generate
```

### 6. Jalankan Migration dan Seeder

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan:
- Membuat tabel `users`, `menus`, dan tabel lainnya
- Mengisi data dummy 15 menu restoran
- Membuat user admin

### 7. Buat Storage Link

```bash
php artisan storage:link
```

### 8. Jalankan Development Server

```bash
php artisan serve
```

Project akan berjalan di: http://localhost:8000

## Akun Login

**Username**: `admin`  
**Password**: `admin123`

## Fitur Aplikasi

### Halaman Public (Tanpa Login)

1. **Home** (http://localhost:8000)
   - Navbar
   - Hero Section
   - Tentang Restoran
   - Daftar Menu dengan Card Bootstrap
   - Footer

2. **Detail Menu** (http://localhost:8000/menu/{id})
   - Informasi lengkap menu
   - Gambar menu
   - Harga dan deskripsi
   - Menu lainnya

### Halaman Admin (Setelah Login)

1. **Dashboard** (http://localhost:8000/dashboard)
   - Total Menu
   - Jumlah Kategori
   - Menu Terbaru
   - Quick Actions

2. **Data Menu** (http://localhost:8000/menus)
   - Tabel data dengan DataTables
   - Fitur Search, Sort, Pagination
   - CRUD Menu (Create, Read, Update, Delete)
   - SweetAlert konfirmasi delete

3. **Tambah Menu** (http://localhost:8000/menus/create)
   - Form input dengan validasi
   - Upload gambar (JPG, JPEG, PNG max 2MB)
   - Preview gambar

4. **Edit Menu** (http://localhost:8000/menus/{id}/edit)
   - Form edit dengan data existing
   - Update gambar optional

5. **Detail Menu** (http://localhost:8000/menus/{id})
   - Informasi lengkap menu
   - Tombol Edit dan Delete

6. **Export PDF** (http://localhost:8000/export-pdf)
   - Download laporan PDF semua menu
   - Nama file: `laporan-menu-restoran.pdf`

## Struktur Database

### Tabel: users
| Field | Type | Keterangan |
|-------|------|------------|
| id | bigint | Primary Key |
| username | varchar(255) | UNIQUE |
| password | varchar(255) | Hash |
| remember_token | varchar(100) | nullable |
| created_at | timestamp | |
| updated_at | timestamp | |

### Tabel: menus
| Field | Type | Keterangan |
|-------|------|------------|
| id | bigint | Primary Key |
| id_menu | varchar(20) | UNIQUE |
| gambar | varchar(255) | nullable |
| nama_menu | varchar(100) | |
| kategori | varchar(100) | |
| harga | decimal(12,2) | |
| deskripsi | text | |
| created_at | timestamp | |
| updated_at | timestamp | |

## Teknologi yang Digunakan

### Backend
- Laravel 12
- Eloquent ORM
- Request Validation
- Storage Laravel

### Frontend
- Bootstrap 5
- Font Awesome 6
- DataTables
- SweetAlert2
- jQuery

### Export
- barryvdh/laravel-dompdf

## Routes

```php
// Public
GET  /                    -> Home
GET  /menu/{id}           -> Detail Menu
GET  /login               -> Login Page
POST /login               -> Login Process

// Protected (Auth Required)
GET    /dashboard         -> Dashboard
GET    /menus             -> Index
GET    /menus/create      -> Create Form
POST   /menus             -> Store
GET    /menus/{id}        -> Show
GET    /menus/{id}/edit   -> Edit Form
PUT    /menus/{id}        -> Update
DELETE /menus/{id}        -> Destroy
GET    /export-pdf        -> Export PDF
POST   /logout            -> Logout
```

## Validasi

### Menu
- **id_menu**: required, unique
- **nama_menu**: required, min:3
- **kategori**: required
- **harga**: required, numeric
- **deskripsi**: required
- **gambar**: nullable, image (jpg, jpeg, png), max:2048KB

## File Penting

```
uas-restoran/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php
│   │       ├── DashboardController.php
│   │       ├── HomeController.php
│   │       ├── MenuController.php
│   │       └── PDFController.php
│   └── Models/
│       ├── Menu.php
│       └── User.php
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   └── 2026_06_29_185515_create_menus_table.php
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   ├── UserSeeder.php
│   │   └── MenuSeeder.php
│   └── factories/
│       └── MenuFactory.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php
│       │   └── admin.blade.php
│       ├── auth/
│       │   └── login.blade.php
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   └── menus/
│       │       ├── index.blade.php
│       │       ├── create.blade.php
│       │       ├── edit.blade.php
│       │       ├── show.blade.php
│       │       └── pdf.blade.php
│       ├── home.blade.php
│       └── detail.blade.php
├── routes/
│   └── web.php
└── .env
```

## Troubleshooting

### Error: Target class does not exist
```bash
composer dump-autoload
php artisan clear-compiled
php artisan config:clear
```

### Error: Connection refused (MySQL)
- Pastikan MySQL service running
- Check username & password di `.env`
- Check port MySQL (default 3306)

### Error: Storage not found
```bash
php artisan storage:link
```

### Error: Key not set
```bash
php artisan key:generate
```

### Upload gambar error
- Pastikan folder `storage/app/public/menus` writable
- Check max upload size di `php.ini`:
  - `upload_max_filesize = 10M`
  - `post_max_size = 10M`

## Testing

1. Buka browser: http://localhost:8000
2. Test halaman public (home & detail menu)
3. Login dengan akun admin
4. Test CRUD menu
5. Test upload gambar
6. Test export PDF
7. Test DataTables (search, sort, pagination)
8. Test delete dengan SweetAlert
9. Logout

## Screenshot

### Public Home Page
- Hero section dengan gradient
- Card menu dengan gambar
- Kategori badge
- Harga dan tombol detail
- Footer

### Admin Dashboard
- Sidebar menu
- Statistics cards
- Menu terbaru table
- Quick actions

### CRUD Menu
- Form dengan validasi
- Upload gambar dengan preview
- DataTables dengan search & sort
- SweetAlert konfirmasi delete

### Export PDF
- Laporan lengkap semua menu
- Header & footer professional
- Table dengan styling

## Credits

- **Developer**: [Nama Anda]
- **NIM**: [NIM Anda]
- **Mata Kuliah**: Rekayasa Web
- **Semester**: [Semester]
- **Tahun**: 2026

## License

Project ini dibuat untuk keperluan Ujian Akhir Semester.
