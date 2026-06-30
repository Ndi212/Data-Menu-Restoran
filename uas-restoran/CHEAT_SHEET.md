# 🚀 LARAVEL UAS RESTORAN - CHEAT SHEET

## 📋 QUICK START COMMANDS

```bash
# 1. Start Server
php artisan serve

# 2. Reset Database + Seed
php artisan migrate:fresh --seed

# 3. Clear Cache (jika error)
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

---

## 🔑 LOGIN CREDENTIALS

```
Username: admin
Password: admin123
```

---

## 🌐 URLS PENTING

### Public URLs
```
Home Page:        http://localhost:8000
Detail Menu:      http://localhost:8000/menu/{id}
Login:            http://localhost:8000/login
```

### Admin URLs (Harus Login)
```
Dashboard:        http://localhost:8000/dashboard
Menu List:        http://localhost:8000/menus
Create Menu:      http://localhost:8000/menus/create
Edit Menu:        http://localhost:8000/menus/{id}/edit
Show Menu:        http://localhost:8000/menus/{id}
Export PDF:       http://localhost:8000/export-pdf
Logout:           POST http://localhost:8000/logout
```

---

## 🗄️ DATABASE

### Database Info
```
Name:     db_uas_restoran
Host:     127.0.0.1
Port:     3306
Username: root
Password: (kosong)
```

### Create Database (phpMyAdmin)
```
http://localhost/phpmyadmin
Create Database: db_uas_restoran
```

### Create Database (MySQL Command)
```sql
CREATE DATABASE db_uas_restoran;
USE db_uas_restoran;
```

---

## 🛠️ ARTISAN COMMANDS

### Migration
```bash
# Run migrations
php artisan migrate

# Rollback
php artisan migrate:rollback

# Reset + Migrate + Seed
php artisan migrate:fresh --seed

# Check migration status
php artisan migrate:status
```

### Seeder
```bash
# Run all seeders
php artisan db:seed

# Run specific seeder
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=MenuSeeder
```

### Make Commands (jika perlu tambahan)
```bash
# Controller
php artisan make:controller NamaController
php artisan make:controller NamaController --resource

# Model
php artisan make:model NamaModel
php artisan make:model NamaModel -m  # dengan migration

# Migration
php artisan make:migration create_nama_table

# Seeder
php artisan make:seeder NamaSeeder

# Request Validation
php artisan make:request NamaRequest
```

### Cache Commands
```bash
# Clear all cache
php artisan optimize:clear

# Clear config
php artisan config:clear

# Clear route cache
php artisan route:clear

# Clear view cache
php artisan view:clear

# Clear application cache
php artisan cache:clear

# Cache config (production)
php artisan config:cache
php artisan route:cache
```

### Storage
```bash
# Create storage link
php artisan storage:link

# Check storage link
ls -la public/storage
```

---

## 📁 FILE LOCATIONS

### Controllers
```
app/Http/Controllers/AuthController.php
app/Http/Controllers/DashboardController.php
app/Http/Controllers/HomeController.php
app/Http/Controllers/MenuController.php
app/Http/Controllers/PDFController.php
```

### Models
```
app/Models/User.php
app/Models/Menu.php
```

### Views
```
resources/views/layouts/app.blade.php
resources/views/layouts/admin.blade.php
resources/views/auth/login.blade.php
resources/views/home.blade.php
resources/views/detail.blade.php
resources/views/admin/dashboard.blade.php
resources/views/admin/menus/index.blade.php
resources/views/admin/menus/create.blade.php
resources/views/admin/menus/edit.blade.php
resources/views/admin/menus/show.blade.php
resources/views/admin/menus/pdf.blade.php
```

### Routes
```
routes/web.php
```

### Migrations
```
database/migrations/0001_01_01_000000_create_users_table.php
database/migrations/2026_06_29_185515_create_menus_table.php
```

### Seeders
```
database/seeders/DatabaseSeeder.php
database/seeders/UserSeeder.php
database/seeders/MenuSeeder.php
```

### Config
```
.env                          # Environment config
config/database.php           # Database config
config/filesystems.php        # Storage config
```

---

## 🎨 BLADE DIRECTIVES

### Layout
```php
@extends('layouts.app')
@section('title', 'Page Title')
@section('content')
    <!-- content here -->
@endsection
```

### Control Structures
```php
@if($condition)
    <!-- code -->
@elseif($condition2)
    <!-- code -->
@else
    <!-- code -->
@endif

@foreach($items as $item)
    <!-- code -->
@endforeach

@forelse($items as $item)
    <!-- code -->
@empty
    <!-- no data -->
@endforelse
```

### Forms
```php
@csrf                          <!-- CSRF token -->
@method('PUT')                 <!-- Method spoofing -->

<form action="{{ route('menus.store') }}" method="POST">
    @csrf
    <!-- form fields -->
</form>
```

### Validation Errors
```php
@error('field_name')
    <div class="invalid-feedback">{{ $message }}</div>
@enderror

@if($errors->any())
    @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
    @endforeach
@endif
```

### Session Messages
```php
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
```

### Include
```php
@include('partials.header')
```

### Stack (untuk CSS/JS)
```php
<!-- Di layout -->
@stack('styles')
@stack('scripts')

<!-- Di view -->
@push('styles')
    <link rel="stylesheet" href="...">
@endpush

@push('scripts')
    <script src="..."></script>
@endpush
```

---

## 🔐 AUTH & MIDDLEWARE

### Check Auth
```php
// In Controller
if (Auth::check()) {
    // user logged in
}

$user = Auth::user();
$username = Auth::user()->username;

// In Blade
@auth
    <!-- logged in -->
@endauth

@guest
    <!-- not logged in -->
@endguest
```

### Logout
```php
Auth::logout();
$request->session()->invalidate();
$request->session()->regenerateToken();
```

### Protected Routes
```php
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
});
```

---

## 📤 FILE UPLOAD

### In Controller
```php
// Check if file exists
if ($request->hasFile('gambar')) {
    // Store file
    $path = $request->file('gambar')->store('menus', 'public');
    
    // Or with custom name
    $filename = time() . '.' . $request->file('gambar')->extension();
    $path = $request->file('gambar')->storeAs('menus', $filename, 'public');
}

// Delete old file
if ($menu->gambar) {
    Storage::disk('public')->delete($menu->gambar);
}
```

### Display Image
```blade
<!-- With storage path -->
<img src="{{ asset('storage/' . $menu->gambar) }}" alt="...">

<!-- With fallback -->
<img src="{{ asset('storage/' . $menu->gambar) }}" 
     onerror="this.src='https://via.placeholder.com/300'">
```

---

## ✅ VALIDATION RULES

### Common Rules
```php
$request->validate([
    'field' => 'required',
    'field' => 'required|min:3',
    'field' => 'required|max:100',
    'field' => 'required|unique:table,column',
    'field' => 'required|unique:table,column,' . $id,
    'field' => 'required|numeric',
    'field' => 'required|integer',
    'field' => 'required|email',
    'field' => 'nullable',
    'field' => 'image',
    'field' => 'mimes:jpg,jpeg,png',
    'field' => 'max:2048', // KB
]);
```

### Custom Messages
```php
$request->validate([
    'nama' => 'required|min:3',
], [
    'nama.required' => 'Nama wajib diisi',
    'nama.min' => 'Nama minimal 3 karakter',
]);
```

---

## 🗂️ ELOQUENT ORM

### Create
```php
Menu::create([
    'id_menu' => 'MN001',
    'nama_menu' => 'Nasi Goreng',
    // ...
]);
```

### Read
```php
$menus = Menu::all();
$menu = Menu::find($id);
$menu = Menu::findOrFail($id);
$menus = Menu::where('kategori', 'Minuman')->get();
$menu = Menu::where('id_menu', 'MN001')->first();
```

### Update
```php
$menu = Menu::find($id);
$menu->update([
    'nama_menu' => 'New Name',
    // ...
]);
```

### Delete
```php
$menu = Menu::find($id);
$menu->delete();

// Or
Menu::destroy($id);
```

### Query Builder
```php
Menu::latest()->get();                    // ORDER BY created_at DESC
Menu::orderBy('harga', 'desc')->get();
Menu::where('kategori', 'Minuman')->count();
Menu::distinct('kategori')->count('kategori');
Menu::take(5)->get();
```

---

## 🎯 ROUTING

### Basic Routes
```php
Route::get('/url', [Controller::class, 'method'])->name('route.name');
Route::post('/url', [Controller::class, 'method']);
Route::put('/url', [Controller::class, 'method']);
Route::delete('/url', [Controller::class, 'method']);
```

### Resource Route
```php
Route::resource('menus', MenuController::class);

// Generates:
// GET    /menus              -> index
// GET    /menus/create       -> create
// POST   /menus              -> store
// GET    /menus/{id}         -> show
// GET    /menus/{id}/edit    -> edit
// PUT    /menus/{id}         -> update
// DELETE /menus/{id}         -> destroy
```

### Middleware
```php
Route::middleware(['auth'])->group(function () {
    // protected routes
});

Route::get('/login')->middleware('guest');
```

### Named Routes
```php
Route::get('/dashboard', [Controller::class, 'index'])->name('dashboard');

// In blade
<a href="{{ route('dashboard') }}">Dashboard</a>
<form action="{{ route('menus.store') }}" method="POST">
return redirect()->route('menus.index');
```

---

## 📄 PDF EXPORT

### Controller
```php
use Barryvdh\DomPDF\Facade\Pdf;

public function exportPDF()
{
    $data = Menu::all();
    $pdf = Pdf::loadView('view.name', compact('data'));
    return $pdf->download('filename.pdf');
    
    // Or view in browser
    return $pdf->stream('filename.pdf');
}
```

### PDF View (Blade)
```blade
<!DOCTYPE html>
<html>
<head>
    <title>PDF Title</title>
    <style>
        /* PDF styling */
    </style>
</head>
<body>
    <h1>Report</h1>
    <table>
        @foreach($data as $item)
            <tr>
                <td>{{ $item->field }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>
```

---

## 🎨 BOOTSTRAP 5 QUICK REFERENCE

### Grid
```html
<div class="container">
    <div class="row">
        <div class="col-md-6">Column 1</div>
        <div class="col-md-6">Column 2</div>
    </div>
</div>
```

### Card
```html
<div class="card">
    <div class="card-header">Header</div>
    <div class="card-body">
        <h5 class="card-title">Title</h5>
        <p class="card-text">Content</p>
    </div>
</div>
```

### Buttons
```html
<button class="btn btn-primary">Primary</button>
<button class="btn btn-success">Success</button>
<button class="btn btn-danger">Danger</button>
<button class="btn btn-warning">Warning</button>
<button class="btn btn-info">Info</button>
<button class="btn btn-secondary">Secondary</button>
```

### Badge
```html
<span class="badge bg-primary">Primary</span>
<span class="badge bg-success">Success</span>
```

### Alert
```html
<div class="alert alert-success">Success message</div>
<div class="alert alert-danger">Error message</div>
```

### Table
```html
<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>Header</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Data</td>
        </tr>
    </tbody>
</table>
```

---

## 📊 DATATABLES

### Initialize
```javascript
$(document).ready(function() {
    $('#tableid').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json"
        },
        "pageLength": 10,
        "order": [[0, 'asc']]
    });
});
```

---

## 🍬 SWEETALERT2

### Confirmation
```javascript
Swal.fire({
    title: 'Are you sure?',
    text: "You won't be able to revert this!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Yes, delete it!',
    cancelButtonText: 'Cancel'
}).then((result) => {
    if (result.isConfirmed) {
        // confirmed action
        document.getElementById('form-id').submit();
    }
});
```

---

## 🐛 COMMON ERRORS & SOLUTIONS

### Error: Connection Refused (MySQL)
```bash
# Solution: Start MySQL service
# Laragon: Start button
# XAMPP: Start MySQL
```

### Error: Key not set
```bash
php artisan key:generate
```

### Error: Storage link not found
```bash
php artisan storage:link
```

### Error: Class not found
```bash
composer dump-autoload
php artisan clear-compiled
php artisan config:clear
```

### Error: 419 Page Expired (CSRF)
```blade
<!-- Add @csrf in form -->
<form method="POST">
    @csrf
    <!-- fields -->
</form>
```

### Error: Route not found
```bash
php artisan route:clear
php artisan route:list  # check routes
```

### Error: View not found
```bash
php artisan view:clear
# Check file path and blade syntax
```

---

## 💡 PRO TIPS

1. **Always use named routes**
   ```php
   return redirect()->route('menus.index');
   // instead of
   return redirect('/menus');
   ```

2. **Use old() for form input**
   ```blade
   <input value="{{ old('field_name') }}">
   ```

3. **Format currency in Blade**
   ```blade
   Rp {{ number_format($harga, 0, ',', '.') }}
   ```

4. **Limit text with Str helper**
   ```blade
   {{ Str::limit($text, 50) }}
   ```

5. **Check if variable exists**
   ```blade
   {{ $variable ?? 'Default Value' }}
   ```

---

## 📱 RESPONSIVE DESIGN

### Bootstrap Breakpoints
```
xs: <576px   (extra small)
sm: ≥576px   (small)
md: ≥768px   (medium)
lg: ≥992px   (large)
xl: ≥1200px  (extra large)
xxl: ≥1400px (extra extra large)
```

### Responsive Classes
```html
<div class="col-12 col-md-6 col-lg-4">
    <!-- Full width on mobile, half on tablet, 1/3 on desktop -->
</div>
```

---

## ✅ PRODUCTION CHECKLIST

- [ ] `APP_ENV=production` in .env
- [ ] `APP_DEBUG=false` in .env
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Run `php artisan view:cache`
- [ ] Set secure `APP_KEY`
- [ ] Secure database credentials
- [ ] Remove test/debug code
- [ ] Test all features
- [ ] Backup database

---

## 📞 QUICK HELP

```bash
# Get Laravel version
php artisan --version

# List all routes
php artisan route:list

# List all commands
php artisan list

# Help for specific command
php artisan help migrate

# Tinker (Laravel REPL)
php artisan tinker
```

---

## 🎓 USEFUL LINKS

- Laravel Docs: https://laravel.com/docs
- Bootstrap 5: https://getbootstrap.com/docs/5.3
- DataTables: https://datatables.net
- SweetAlert2: https://sweetalert2.github.io
- Font Awesome: https://fontawesome.com/icons

---

**🚀 Happy Coding! Semoga UAS Sukses!**
