# 🔧 FIX ERROR: MySQL Connection Refused

## ❌ ERROR MESSAGE
```
SQLSTATE[HY000] [2002] Tidak ada koneksi yang dapat dibuat karena mesin target secara aktif menolaknya
(Connection: mysql, Host: 127.0.0.1, Port: 3306, Database: db_uas_restoran)
```

## ✅ SOLUSI LENGKAP

### STEP 1: START MYSQL SERVICE

#### Jika Menggunakan LARAGON:
1. Buka aplikasi **Laragon**
2. Klik tombol **"Start All"** (atau minimal MySQL)
3. Tunggu hingga indikator MySQL berwarna hijau
4. MySQL sekarang running di port 3306

#### Jika Menggunakan XAMPP:
1. Buka **XAMPP Control Panel**
2. Klik tombol **"Start"** pada baris MySQL
3. Tunggu hingga background MySQL berwarna hijau
4. MySQL sekarang running

#### Jika Menggunakan MySQL Service (Windows):
1. Tekan `Win + R`
2. Ketik: `services.msc`
3. Cari **"MySQL"** atau **"MySQL80"**
4. Klik kanan → **Start**

---

### STEP 2: VERIFIKASI MYSQL RUNNING

Buka browser dan akses:
```
http://localhost/phpmyadmin
```

**Hasil yang Diharapkan:**
- phpMyAdmin terbuka dengan baik
- Tidak ada error koneksi

**Jika phpMyAdmin tidak bisa dibuka:**
- MySQL belum running dengan benar
- Ulangi Step 1

---

### STEP 3: BUAT DATABASE (Jika Belum Ada)

Di phpMyAdmin:
1. Klik tab **"Databases"**
2. Isi nama database: `db_uas_restoran`
3. Collation: `utf8mb4_general_ci`
4. Klik **"Create"**

---

### STEP 4: CEK FILE .env

Buka file `.env` di folder project dan pastikan konfigurasi database benar:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_uas_restoran
DB_USERNAME=root
DB_PASSWORD=
```

**Catatan Penting:**
- Jika password MySQL Anda TIDAK KOSONG, isi di `DB_PASSWORD`
- Jika username MySQL bukan `root`, ganti di `DB_USERNAME`

---

### STEP 5: CLEAR CACHE LARAVEL

Buka terminal/command prompt di folder project:

```bash
cd uas-restoran
php artisan config:clear
php artisan cache:clear
```

---

### STEP 6: JALANKAN MIGRATION & SEEDER

```bash
php artisan migrate:fresh --seed
```

**Output yang Diharapkan:**
```
Dropping all tables .................................. 36ms DONE
Migration table created successfully.
Migrating .............................................. 
[timestamp]_create_users_table ........................ 35ms DONE
[timestamp]_create_menus_table ........................ 15ms DONE

Seeding database.
Database seeder completed successfully.
```

---

### STEP 7: JALANKAN SERVER

```bash
php artisan serve
```

---

### STEP 8: BUKA BROWSER

```
http://localhost:8000
```

---

## 🐛 TROUBLESHOOTING TAMBAHAN

### Jika Error: Port 3306 Already in Use

**Solusi 1: Matikan MySQL Lain yang Running**
```bash
# Check port 3306
netstat -ano | findstr :3306

# Kill process (ganti PID dengan nomor yang muncul)
taskkill /PID [nomor_pid] /F
```

**Solusi 2: Ubah Port MySQL**
Di `.env`:
```env
DB_PORT=3307
```
(Ganti sesuai port MySQL Anda)

---

### Jika Error: Access Denied

Berarti username/password salah.

**Solusi:**
1. Cek username & password MySQL di phpMyAdmin
2. Update di file `.env`
3. Jalankan: `php artisan config:clear`

---

### Jika Error: Database Not Found

**Solusi:**
1. Buat database di phpMyAdmin: `db_uas_restoran`
2. Atau jalankan di MySQL:
```sql
CREATE DATABASE db_uas_restoran;
```

---

### Jika Error: Unknown Column 'email'

Berarti migration users belum diupdate.

**Solusi:**
1. Pastikan file migration users sudah benar (lihat README)
2. Jalankan: `php artisan migrate:fresh --seed`

---

## ✅ CHECKLIST SEBELUM JALANKAN PROJECT

- [ ] MySQL service running (cek di Laragon/XAMPP)
- [ ] phpMyAdmin bisa diakses (http://localhost/phpmyadmin)
- [ ] Database `db_uas_restoran` sudah dibuat
- [ ] File `.env` sudah dikonfigurasi dengan benar
- [ ] Username & password MySQL sudah benar
- [ ] Cache Laravel sudah di-clear
- [ ] Migration & seeder sudah dijalankan

---

## 📱 QUICK FIX COMMANDS

```bash
# 1. Clear cache
php artisan config:clear
php artisan cache:clear

# 2. Recreate database
php artisan migrate:fresh --seed

# 3. Test connection
php artisan tinker
>>> DB::connection()->getPdo();
>>> exit

# 4. Run server
php artisan serve
```

---

## 🎯 STILL NOT WORKING?

### Check MySQL Status:

**Windows (CMD):**
```cmd
sc query MySQL
```

**Check MySQL Process:**
```cmd
tasklist | findstr mysql
```

**Check Port 3306:**
```cmd
netstat -ano | findstr :3306
```

---

## 📞 COMMON ERRORS & SOLUTIONS

| Error | Solusi |
|-------|--------|
| Connection refused | Start MySQL service |
| Access denied | Check username/password di .env |
| Database not found | Create database: db_uas_restoran |
| Port in use | Kill other MySQL process atau ubah port |
| Unknown column | Run: php artisan migrate:fresh --seed |
| SQLSTATE[HY000] | Check all DB config di .env |

---

## ✅ SUCCESS INDICATOR

Jika berhasil, Anda akan melihat:

1. **Homepage Loading:**
   - Navbar muncul
   - Hero section tampil
   - Daftar menu tampil (15 items)
   - Footer tampil

2. **Login Page Working:**
   - http://localhost:8000/login
   - Form login tampil

3. **No Database Error:**
   - Tidak ada error SQLSTATE
   - Tidak ada error connection refused

---

**🚀 MySQL Sudah Running? Langsung Refresh Browser Anda!**

**Error Masih Muncul? Ikuti Step 1-8 dengan teliti.**
