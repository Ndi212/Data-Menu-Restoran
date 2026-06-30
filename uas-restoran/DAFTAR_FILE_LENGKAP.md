# DAFTAR FILE LENGKAP PROJECT UAS RESTORAN

## 📁 STRUKTUR PROJECT

```
uas-restoran/
├── 📁 app/
│   ├── 📁 Http/
│   │   └── 📁 Controllers/
│   │       ├── ✅ AuthController.php
│   │       ├── ✅ DashboardController.php
│   │       ├── ✅ HomeController.php
│   │       ├── ✅ MenuController.php
│   │       └── ✅ PDFController.php
│   └── 📁 Models/
│       ├── ✅ Menu.php
│       └── ✅ User.php (modified)
├── 📁 database/
│   ├── 📁 migrations/
│   │   ├── ✅ 0001_01_01_000000_create_users_table.php (modified)
│   │   └── ✅ 2026_06_29_185515_create_menus_table.php
│   ├── 📁 seeders/
│   │   ├── ✅ DatabaseSeeder.php (modified)
│   │   ├── ✅ UserSeeder.php
│   │   └── ✅ MenuSeeder.php
│   └── 📁 factories/
│       └── ✅ MenuFactory.php
├── 📁 resources/
│   └── 📁 views/
│       ├── 📁 layouts/
│       │   ├── ✅ app.blade.php
│       │   └── ✅ admin.blade.php
│       ├── 📁 auth/
│       │   └── ✅ login.blade.php
│       ├── 📁 admin/
│       │   ├── ✅ dashboard.blade.php
│       │   └── 📁 menus/
│       │       ├── ✅ index.blade.php
│       │       ├── ✅ create.blade.php
│       │       ├── ✅ edit.blade.php
│       │       ├── ✅ show.blade.php
│       │       └── ✅ pdf.blade.php
│       ├── ✅ home.blade.php
│       └── ✅ detail.blade.php
├── 📁 routes/
│   └── ✅ web.php (modified)
├── 📁 storage/
│   └── 📁 app/
│       └── 📁 public/
│           └── 📁 menus/ (untuk upload gambar)
├── ✅ .env (configured)
├── ✅ README_INSTALASI.md
└── ✅ CARA_MENJALANKAN.txt
```

## ✅ FILE YANG SUDAH DIBUAT/DIMODIFIKASI

### 1️⃣ CONFIGURATION FILES

#### .env
- ✅ Database configured: `db_uas_restoran`
- ✅ App name: "UAS Restoran"
- ✅ Database credentials

### 2️⃣ MIGRATIONS

#### 0001_01_01_000000_create_users_table.php
```
Tabel: users
- id (bigint, PK)
- username (varchar 255, unique)
- password (varchar 255)
- remember_token
- timestamps
```

#### 2026_06_29_185515_create_menus_table.php
```
Tabel: menus
- id (bigint, PK)
- id_menu (varchar 20, unique)
- gambar (varchar 255, nullable)
- nama_menu (varchar 100)
- kategori (varchar 100)
- harga (decimal 12,2)
- deskripsi (text)
- timestamps
```

### 3️⃣ MODELS

#### app/Models/User.php
```php
- Table: users
- Fillable: username, password
- Authentication: Laravel Authenticatable
```

#### app/Models/Menu.php
```php
- Table: menus
- Fillable: id_menu, gambar, nama_menu, kategori, harga, deskripsi
- HasFactory trait
```

### 4️⃣ FACTORIES

#### database/factories/MenuFactory.php
```php
- Generates dummy menu data
- Categories: Makanan Utama, Makanan Ringan, Minuman, Dessert
- Random prices: 10,000 - 100,000
```

### 5️⃣ SEEDERS

#### database/seeders/UserSeeder.php
```php
User Admin:
- Username: admin
- Password: admin123 (hashed)
```

#### database/seeders/MenuSeeder.php
```php
15 Menu Items:
1. Nasi Goreng Spesial - Rp 25,000
2. Mie Ayam Bakso - Rp 20,000
3. Ayam Bakar Madu - Rp 30,000
4. Soto Ayam - Rp 18,000
5. Rendang Daging - Rp 35,000
6. Gado-Gado - Rp 15,000
7. Sate Ayam - Rp 22,000
8. Bakso Jumbo - Rp 23,000
9. Nasi Uduk - Rp 17,000
10. Ayam Geprek - Rp 20,000
11. Es Teh Manis - Rp 5,000
12. Jus Alpukat - Rp 12,000
13. Kopi Susu - Rp 10,000
14. Jus Jeruk - Rp 10,000
15. Es Campur - Rp 15,000
```

### 6️⃣ CONTROLLERS

#### app/Http/Controllers/AuthController.php
```php
Methods:
- showLogin() -> Display login form
- login() -> Process login with validation
- logout() -> Logout and redirect
```

#### app/Http/Controllers/DashboardController.php
```php
Methods:
- index() -> Show dashboard with statistics
  * Total Menu
  * Total Kategori
  * Menu Terbaru (5 latest)
```

#### app/Http/Controllers/HomeController.php
```php
Methods:
- index() -> Public home page with all menus
- show($id) -> Detail menu page
```

#### app/Http/Controllers/MenuController.php
```php
Resource Controller:
- index() -> List all menus
- create() -> Show create form
- store() -> Save new menu with validation
- show($id) -> Show detail menu
- edit($id) -> Show edit form
- update($id) -> Update menu with validation
- destroy($id) -> Delete menu

Validations:
- id_menu: required, unique
- nama_menu: required, min:3
- kategori: required
- harga: required, numeric
- deskripsi: required
- gambar: nullable, image, mimes:jpg,jpeg,png, max:2048KB

Features:
- Upload gambar ke storage/menus
- Delete old image on update
- Storage::disk('public')
```

#### app/Http/Controllers/PDFController.php
```php
Methods:
- exportPDF() -> Generate and download PDF
  * Filename: laporan-menu-restoran.pdf
  * Using DomPDF
```

### 7️⃣ ROUTES

#### routes/web.php
```php
Public Routes:
- GET  /                    -> Home
- GET  /menu/{id}           -> Detail Menu
- GET  /login               -> Login Page
- POST /login               -> Login Process

Protected Routes (Auth Middleware):
- GET    /dashboard         -> Dashboard
- POST   /logout            -> Logout
- GET    /export-pdf        -> Export PDF
- Resource /menus           -> CRUD Menu
  * GET    /menus           -> index
  * GET    /menus/create    -> create
  * POST   /menus           -> store
  * GET    /menus/{id}      -> show
  * GET    /menus/{id}/edit -> edit
  * PUT    /menus/{id}      -> update
  * DELETE /menus/{id}      -> destroy
```

### 8️⃣ VIEWS - LAYOUTS

#### resources/views/layouts/app.blade.php
```
Public Layout:
- Navbar dengan gradient
- Bootstrap 5
- Font Awesome icons
- Footer
- Responsive design
- Custom CSS dengan color variables
```

#### resources/views/layouts/admin.blade.php
```
Admin Layout:
- Sidebar menu (fixed left)
- Top navbar dengan user info
- Bootstrap 5
- Font Awesome icons
- DataTables CSS
- SweetAlert2 CSS
- jQuery
- Custom admin styling
```

### 9️⃣ VIEWS - AUTH

#### resources/views/auth/login.blade.php
```
Login Page:
- Centered card design
- Gradient background
- Username & password fields
- Validation error display
- Back to home link
- Modern and clean UI
```

### 🔟 VIEWS - PUBLIC

#### resources/views/home.blade.php
```
Home Page:
- Hero section dengan gradient
- Tentang restoran section
- Grid menu cards (4 columns)
- Each card:
  * Gambar menu
  * Kategori badge
  * Nama menu
  * Deskripsi (limited)
  * Harga
  * Tombol Detail
- Keunggulan section (4 cards)
- Responsive layout
```

#### resources/views/detail.blade.php
```
Detail Menu Page:
- Breadcrumb navigation
- Large product image
- Menu information:
  * ID Menu
  * Nama Menu
  * Kategori badge
  * Harga
  * Deskripsi lengkap
- Related products (4 items)
- Back to menu button
```

### 1️⃣1️⃣ VIEWS - ADMIN

#### resources/views/admin/dashboard.blade.php
```
Dashboard:
- Statistics cards:
  * Total Menu
  * Jumlah Kategori
  * Menu Terbaru count
- Quick actions buttons
- Latest 5 menus table
- Welcome message
```

#### resources/views/admin/menus/index.blade.php
```
Menu List:
- DataTables integration
- Columns:
  * No
  * ID Menu
  * Gambar (thumbnail)
  * Nama Menu
  * Kategori (badge)
  * Harga (formatted)
  * Deskripsi (limited)
  * Actions (View, Edit, Delete)
- Add menu button
- SweetAlert delete confirmation
- Search, sort, pagination
```

#### resources/views/admin/menus/create.blade.php
```
Create Menu Form:
- ID Menu input
- Nama Menu input
- Kategori select (4 options)
- Harga input (numeric)
- Deskripsi textarea
- Gambar upload dengan preview
- Validation error display
- Save & Back buttons
```

#### resources/views/admin/menus/edit.blade.php
```
Edit Menu Form:
- Pre-filled form fields
- Current image display
- Optional new image upload
- Image preview on change
- Same validation as create
- Update & Back buttons
```

#### resources/views/admin/menus/show.blade.php
```
Menu Detail:
- Large image display
- Information table:
  * ID Menu
  * Nama Menu
  * Kategori
  * Harga (formatted)
  * Deskripsi
  * Created at
  * Updated at
- Action buttons (Edit, Delete, Back)
- SweetAlert delete confirmation
```

#### resources/views/admin/menus/pdf.blade.php
```
PDF Template:
- Professional header:
  * Restaurant name
  * Address
  * Phone
  * Print date
- Full table with all menus:
  * No
  * ID Menu
  * Nama Menu
  * Kategori (with badge styling)
  * Harga (formatted)
  * Deskripsi (limited)
- Summary section:
  * Total Menu
  * Total Kategori
- Footer
- Custom PDF styling
```

### 1️⃣2️⃣ DOCUMENTATION

#### README_INSTALASI.md
```
Complete Installation Guide:
- Requirements
- Step by step installation
- Database setup
- Environment configuration
- Migration & seeder
- Running the project
- Login credentials
- Features list
- Database structure
- Technologies used
- Routes documentation
- Validation rules
- File structure
- Troubleshooting
```

#### CARA_MENJALANKAN.txt
```
Quick Start Guide:
- Fast steps to run
- Available features
- Technologies
- Troubleshooting
- Project structure
- Seeder data
- Form validation
- PDF export
```

## 🎯 FITUR LENGKAP

### ✅ Authentication
- [x] Login dengan username & password
- [x] Password hashing dengan Hash::make()
- [x] Logout
- [x] Middleware auth untuk protect routes
- [x] Session management

### ✅ CRUD Menu
- [x] Create menu dengan validasi
- [x] Read/List menu dengan DataTables
- [x] Update menu dengan validasi
- [x] Delete menu dengan SweetAlert confirmation
- [x] Show detail menu

### ✅ Upload Gambar
- [x] Upload gambar ke storage
- [x] Validasi: jpg, jpeg, png
- [x] Max size: 2MB
- [x] Preview gambar sebelum upload
- [x] Delete old image on update
- [x] Storage link ke public

### ✅ Export PDF
- [x] Export semua menu ke PDF
- [x] Filename: laporan-menu-restoran.pdf
- [x] Professional layout
- [x] Header & footer
- [x] Summary statistics

### ✅ DataTables
- [x] Search functionality
- [x] Sorting columns
- [x] Pagination
- [x] Indonesian language
- [x] Custom page length

### ✅ SweetAlert2
- [x] Delete confirmation
- [x] Custom styling
- [x] Icons and buttons
- [x] Async handling

### ✅ Bootstrap 5
- [x] Responsive grid
- [x] Cards component
- [x] Forms styling
- [x] Buttons
- [x] Badges
- [x] Tables
- [x] Navbar & Footer
- [x] Alerts

### ✅ Frontend Design
- [x] Modern gradient colors
- [x] Custom CSS variables
- [x] Hover effects
- [x] Responsive layout
- [x] Card animations
- [x] Font Awesome icons
- [x] Professional UI/UX

### ✅ Validasi
- [x] Server-side validation
- [x] Custom error messages (Indonesian)
- [x] Display validation errors
- [x] Input sanitization
- [x] Unique constraint

### ✅ Dashboard
- [x] Statistics cards
- [x] Latest menu table
- [x] Quick actions
- [x] Welcome message
- [x] User info display

### ✅ Public Pages
- [x] Home dengan menu list
- [x] Detail menu
- [x] Hero section
- [x] About section
- [x] Features section
- [x] Responsive navbar
- [x] Footer with info

## 🔧 PACKAGES TERINSTALL

```json
"require": {
    "php": "^8.3",
    "laravel/framework": "^12.0",
    "barryvdh/laravel-dompdf": "^3.1"
},
"require-dev": {
    "laravel/pint": "^1.0",
    "laravel/sail": "^1.26",
    "mockery/mockery": "^1.6",
    "nunomaduro/collision": "^8.0",
    "phpunit/phpunit": "^11.0"
}
```

## 📊 DATABASE

### Tabel Users
- id (PK)
- username (unique)
- password (hashed)
- remember_token
- timestamps

### Tabel Menus
- id (PK)
- id_menu (unique, varchar 20)
- gambar (nullable, varchar 255)
- nama_menu (varchar 100)
- kategori (varchar 100)
- harga (decimal 12,2)
- deskripsi (text)
- timestamps

## 🎨 COLOR SCHEME

```css
--primary-color: #FF6B35 (Orange)
--secondary-color: #F7931E (Yellow-Orange)
--dark-color: #2C3E50 (Dark Blue)
--light-color: #ECF0F1 (Light Gray)
```

## ✅ CHECKLIST UAS

- [x] Database MySQL: db_uas_restoran
- [x] Tabel menus dengan struktur sesuai
- [x] Tabel users untuk authentication
- [x] Login manual Laravel
- [x] Password dengan Hash::make()
- [x] Middleware auth
- [x] Bootstrap 5
- [x] Halaman public (Home, Detail)
- [x] Dashboard admin dengan sidebar
- [x] CRUD lengkap (Index, Create, Store, Edit, Update, Delete, Show)
- [x] DataTables
- [x] Upload gambar (jpg, jpeg, png, max 2MB)
- [x] Validasi lengkap
- [x] Storage Laravel
- [x] Export PDF dengan barryvdh/laravel-dompdf
- [x] MenuController dengan Eloquent
- [x] Route::resource
- [x] 15 data seeder
- [x] Font Awesome
- [x] SweetAlert2
- [x] Responsive design
- [x] Modern UI/UX

## 🚀 CARA MENJALANKAN

1. **Start MySQL** (Laragon/XAMPP)
2. **Buat Database**: `db_uas_restoran`
3. **Install**: `composer install`
4. **Migrate**: `php artisan migrate:fresh --seed`
5. **Serve**: `php artisan serve`
6. **Browser**: http://localhost:8000
7. **Login**: admin / admin123

## 📝 NOTES

- Semua file sudah dibuat lengkap dan siap digunakan
- Kode sudah compatible dengan Laravel 12 dan PHP 8.3
- UI/UX modern dan responsive
- Validasi lengkap dengan pesan Bahasa Indonesia
- Documentation lengkap untuk instalasi dan penggunaan
- Ready for UAS submission!

## ✅ STATUS: COMPLETE

**Project ini 100% lengkap dan siap untuk dijalankan!**
