# 🧪 PANDUAN TESTING PROJECT UAS RESTORAN

## 📋 PERSIAPAN TESTING

### 1. Pastikan Aplikasi Sudah Running
```bash
php artisan serve
```
Aplikasi berjalan di: http://localhost:8000

### 2. Data Sudah di-Seed
```bash
php artisan migrate:fresh --seed
```

---

## 🔍 TESTING CHECKLIST

### ✅ A. TESTING HALAMAN PUBLIC (Tanpa Login)

#### 1. Home Page (/)
- [ ] Akses: http://localhost:8000
- [ ] Navbar tampil dengan logo dan menu
- [ ] Hero section dengan gradient background
- [ ] Section "Tentang Kami" tampil
- [ ] Daftar menu tampil dalam card grid (4 kolom)
- [ ] Setiap card menu menampilkan:
  - [ ] Gambar menu (atau placeholder)
  - [ ] Badge kategori
  - [ ] Nama menu
  - [ ] Deskripsi (terpotong 50 karakter)
  - [ ] Harga (format Rupiah)
  - [ ] Tombol "Detail"
- [ ] Section "Mengapa Memilih Kami" (4 cards)
- [ ] Footer tampil dengan informasi restoran
- [ ] Responsive di mobile

#### 2. Detail Menu (/menu/{id})
- [ ] Klik tombol "Detail" pada salah satu menu
- [ ] URL berubah ke /menu/{id}
- [ ] Breadcrumb tampil (Home > Nama Menu)
- [ ] Gambar menu besar tampil
- [ ] Informasi menu lengkap:
  - [ ] Nama menu
  - [ ] Badge kategori
  - [ ] Harga besar
  - [ ] Deskripsi lengkap
  - [ ] Tabel informasi (ID Menu, Kategori, Harga)
- [ ] Tombol "Kembali ke Menu"
- [ ] Section "Menu Lainnya" (4 menu)
- [ ] Klik menu lainnya berpindah ke detail menu tersebut

#### 3. Navbar Navigation
- [ ] Klik "Home" kembali ke beranda
- [ ] Klik "Menu" scroll ke section menu
- [ ] Klik "Tentang" scroll ke section tentang
- [ ] Klik "Login" redirect ke halaman login

---

### ✅ B. TESTING AUTHENTICATION

#### 4. Login Page (/login)
- [ ] Akses: http://localhost:8000/login
- [ ] Form login tampil dengan:
  - [ ] Input username
  - [ ] Input password
  - [ ] Tombol Login
  - [ ] Link "Kembali ke Beranda"
- [ ] Design centered dengan gradient background

#### 5. Login dengan Data Salah
- [ ] Username: `salah`
- [ ] Password: `salah`
- [ ] Klik Login
- [ ] Error message tampil: "Username atau password salah"
- [ ] Form tetap di halaman login
- [ ] Input username tetap terisi (old input)

#### 6. Login dengan Data Benar
- [ ] Username: `admin`
- [ ] Password: `admin123`
- [ ] Klik Login
- [ ] Redirect ke Dashboard
- [ ] URL: http://localhost:8000/dashboard

#### 7. Akses Protected Route Tanpa Login
- [ ] Logout dulu
- [ ] Akses: http://localhost:8000/dashboard
- [ ] Redirect otomatis ke /login
- [ ] Akses: http://localhost:8000/menus
- [ ] Redirect otomatis ke /login

---

### ✅ C. TESTING ADMIN DASHBOARD

#### 8. Dashboard Layout
- [ ] Sidebar tampil di kiri (fixed)
- [ ] Sidebar menu:
  - [ ] Dashboard
  - [ ] Data Menu
  - [ ] Export PDF
  - [ ] Lihat Website
  - [ ] Logout
- [ ] Top navbar dengan:
  - [ ] Page title
  - [ ] User info (username & avatar)
- [ ] Active menu highlighted

#### 9. Dashboard Content
- [ ] Card statistik tampil:
  - [ ] Total Menu (angka benar)
  - [ ] Jumlah Kategori (angka benar)
  - [ ] Menu Terbaru (angka benar)
- [ ] Quick Actions section:
  - [ ] Tombol "Tambah Menu Baru"
  - [ ] Tombol "Lihat Semua Menu"
  - [ ] Tombol "Export PDF"
- [ ] Tabel "Menu Terbaru" (5 items):
  - [ ] ID Menu
  - [ ] Gambar thumbnail
  - [ ] Nama Menu
  - [ ] Kategori badge
  - [ ] Harga
  - [ ] Tombol View & Edit
- [ ] Welcome message dengan username

---

### ✅ D. TESTING CRUD MENU - READ (Index)

#### 10. Menu Index Page (/menus)
- [ ] Klik "Data Menu" di sidebar
- [ ] URL: http://localhost:8000/menus
- [ ] Page title: "Data Menu"
- [ ] Tombol "Tambah Menu" tampil
- [ ] DataTable tampil dengan semua menu (15 items default)

#### 11. DataTables Features
- [ ] Search box berfungsi:
  - [ ] Ketik "Nasi" → filter menu dengan kata "Nasi"
  - [ ] Ketik "Minuman" → filter menu kategori Minuman
- [ ] Sorting berfungsi:
  - [ ] Klik header "Nama Menu" → sort A-Z
  - [ ] Klik lagi → sort Z-A
  - [ ] Klik header "Harga" → sort harga
- [ ] Pagination:
  - [ ] Show entries berfungsi (10, 25, 50, 100)
  - [ ] Next/Previous buttons
  - [ ] Page numbers
- [ ] Info text: "Showing X to Y of Z entries"

#### 12. Tabel Columns
- [ ] No (auto increment)
- [ ] ID Menu
- [ ] Gambar (thumbnail 60px)
- [ ] Nama Menu
- [ ] Kategori (badge warna)
- [ ] Harga (format Rupiah)
- [ ] Deskripsi (terpotong 50 karakter)
- [ ] Actions:
  - [ ] Icon Eye (Info button) - biru
  - [ ] Icon Edit (Warning button) - kuning
  - [ ] Icon Trash (Danger button) - merah

---

### ✅ E. TESTING CRUD MENU - CREATE

#### 13. Create Form (/menus/create)
- [ ] Klik tombol "Tambah Menu"
- [ ] URL: http://localhost:8000/menus/create
- [ ] Form tampil dengan fields:
  - [ ] ID Menu (text)
  - [ ] Nama Menu (text)
  - [ ] Kategori (select dengan 4 options)
  - [ ] Harga (number)
  - [ ] Deskripsi (textarea)
  - [ ] Gambar (file input)
- [ ] Tombol "Simpan" dan "Kembali"

#### 14. Validasi Create - Field Kosong
- [ ] Kosongkan semua field
- [ ] Klik "Simpan"
- [ ] Error messages tampil untuk field wajib:
  - [ ] "ID Menu wajib diisi"
  - [ ] "Nama Menu wajib diisi"
  - [ ] "Kategori wajib diisi"
  - [ ] "Harga wajib diisi"
  - [ ] "Deskripsi wajib diisi"

#### 15. Validasi Create - ID Menu Duplicate
- [ ] ID Menu: `MN001` (sudah ada)
- [ ] Isi field lain dengan benar
- [ ] Klik "Simpan"
- [ ] Error: "ID Menu sudah digunakan"

#### 16. Validasi Create - Nama Menu < 3 Karakter
- [ ] ID Menu: `MN999`
- [ ] Nama Menu: `Ab` (2 karakter)
- [ ] Isi field lain
- [ ] Klik "Simpan"
- [ ] Error: "Nama Menu minimal 3 karakter"

#### 17. Validasi Create - Harga Bukan Angka
- [ ] ID Menu: `MN999`
- [ ] Nama Menu: `Menu Test`
- [ ] Harga: `abc` (bukan angka)
- [ ] Isi field lain
- [ ] Klik "Simpan"
- [ ] Error: "Harga harus berupa angka"

#### 18. Validasi Create - Upload Gambar > 2MB
- [ ] Siapkan file gambar > 2MB
- [ ] Upload file tersebut
- [ ] Klik "Simpan"
- [ ] Error: "Ukuran gambar maksimal 2MB"

#### 19. Validasi Create - Upload File Bukan Gambar
- [ ] Upload file .pdf atau .txt
- [ ] Klik "Simpan"
- [ ] Error: "Gambar harus berformat jpg, jpeg, atau png"

#### 20. Create Menu - Success (Tanpa Gambar)
- [ ] ID Menu: `MN999`
- [ ] Nama Menu: `Menu Testing`
- [ ] Kategori: `Makanan Utama`
- [ ] Harga: `25000`
- [ ] Deskripsi: `Ini adalah menu untuk testing aplikasi`
- [ ] Gambar: (kosongkan)
- [ ] Klik "Simpan"
- [ ] Redirect ke /menus
- [ ] Alert success: "Menu berhasil ditambahkan!"
- [ ] Menu baru muncul di tabel

#### 21. Create Menu - Success (Dengan Gambar)
- [ ] ID Menu: `MN998`
- [ ] Nama Menu: `Menu Testing Gambar`
- [ ] Kategori: `Minuman`
- [ ] Harga: `15000`
- [ ] Deskripsi: `Menu testing dengan gambar`
- [ ] Gambar: Upload gambar valid (jpg/png < 2MB)
- [ ] Preview gambar muncul setelah pilih file
- [ ] Klik "Simpan"
- [ ] Redirect ke /menus
- [ ] Alert success
- [ ] Menu baru tampil dengan gambar thumbnail

---

### ✅ F. TESTING CRUD MENU - READ (Show)

#### 22. Show Menu Detail (/menus/{id})
- [ ] Di tabel, klik icon Eye (info) pada salah satu menu
- [ ] URL: http://localhost:8000/menus/{id}
- [ ] Page title: "Detail Menu"
- [ ] Gambar besar tampil
- [ ] Tabel informasi lengkap:
  - [ ] ID Menu
  - [ ] Nama Menu (bold)
  - [ ] Kategori (badge)
  - [ ] Harga (format Rupiah, warna primary)
  - [ ] Deskripsi
  - [ ] Dibuat Pada (formatted date)
  - [ ] Terakhir Diupdate (formatted date)
- [ ] Tombol actions:
  - [ ] Edit (warning)
  - [ ] Hapus (danger)
  - [ ] Kembali (secondary)

---

### ✅ G. TESTING CRUD MENU - UPDATE

#### 23. Edit Form (/menus/{id}/edit)
- [ ] Di tabel atau detail, klik tombol "Edit"
- [ ] URL: http://localhost:8000/menus/{id}/edit
- [ ] Form tampil dengan data existing:
  - [ ] ID Menu terisi
  - [ ] Nama Menu terisi
  - [ ] Kategori ter-select
  - [ ] Harga terisi
  - [ ] Deskripsi terisi
- [ ] Gambar saat ini tampil (jika ada)
- [ ] Input gambar baru (optional)
- [ ] Tombol "Update" dan "Kembali"

#### 24. Validasi Update - Same as Create
- [ ] Test validasi kosong
- [ ] Test validasi duplicate ID (kecuali ID sendiri)
- [ ] Test validasi nama < 3 karakter
- [ ] Test validasi harga bukan angka
- [ ] Test validasi gambar > 2MB
- [ ] Test validasi file bukan gambar

#### 25. Update Menu - Tanpa Ganti Gambar
- [ ] Edit menu "MN999"
- [ ] Ubah Nama Menu: `Menu Testing Updated`
- [ ] Ubah Harga: `30000`
- [ ] Jangan upload gambar baru
- [ ] Klik "Update"
- [ ] Redirect ke /menus
- [ ] Alert success: "Menu berhasil diupdate!"
- [ ] Data ter-update di tabel
- [ ] Gambar lama tetap ada (jika ada)

#### 26. Update Menu - Ganti Gambar
- [ ] Edit menu "MN998"
- [ ] Upload gambar baru
- [ ] Preview gambar baru muncul
- [ ] Klik "Update"
- [ ] Alert success
- [ ] Gambar lama terhapus dari storage
- [ ] Gambar baru tersimpan dan tampil

---

### ✅ H. TESTING CRUD MENU - DELETE

#### 27. Delete Confirmation dengan SweetAlert
- [ ] Di tabel, klik tombol Delete (icon trash)
- [ ] SweetAlert popup muncul:
  - [ ] Title: "Apakah Anda yakin?"
  - [ ] Text: "Data menu akan dihapus permanen!"
  - [ ] Icon: warning
  - [ ] Tombol "Ya, Hapus!" (red)
  - [ ] Tombol "Batal" (blue)

#### 28. Delete - Cancel
- [ ] Klik tombol Delete
- [ ] Di SweetAlert, klik "Batal"
- [ ] Popup tertutup
- [ ] Data tidak terhapus
- [ ] Tetap di halaman yang sama

#### 29. Delete - Confirm
- [ ] Klik tombol Delete pada menu "MN999"
- [ ] Di SweetAlert, klik "Ya, Hapus!"
- [ ] Redirect ke /menus
- [ ] Alert success: "Menu berhasil dihapus!"
- [ ] Menu hilang dari tabel
- [ ] Gambar terhapus dari storage (jika ada)

#### 30. Delete dari Detail Page
- [ ] Buka detail menu
- [ ] Klik tombol "Hapus"
- [ ] SweetAlert muncul
- [ ] Klik "Ya, Hapus!"
- [ ] Redirect ke /menus
- [ ] Alert success
- [ ] Menu terhapus

---

### ✅ I. TESTING EXPORT PDF

#### 31. Export PDF dari Dashboard
- [ ] Di Dashboard, klik tombol "Export PDF"
- [ ] File PDF ter-download
- [ ] Filename: `laporan-menu-restoran.pdf`

#### 32. Export PDF dari Sidebar
- [ ] Di Sidebar, klik "Export PDF"
- [ ] File PDF ter-download
- [ ] Filename sama

#### 33. Export PDF - Direct URL
- [ ] Akses: http://localhost:8000/export-pdf
- [ ] File PDF ter-download

#### 34. Cek Isi PDF
- [ ] Buka file PDF yang di-download
- [ ] Header tampil:
  - [ ] Logo/Title restoran
  - [ ] Alamat
  - [ ] Telp
  - [ ] Tanggal cetak
- [ ] Tabel menu tampil:
  - [ ] All columns (No, ID Menu, Nama, Kategori, Harga, Deskripsi)
  - [ ] All data (semua menu)
  - [ ] Formatting (Rupiah, badge kategori)
- [ ] Summary:
  - [ ] Total Menu
  - [ ] Total Kategori
- [ ] Footer:
  - [ ] Copyright text

---

### ✅ J. TESTING LOGOUT

#### 35. Logout dari Sidebar
- [ ] Klik menu "Logout" di sidebar
- [ ] Redirect ke /login
- [ ] Session terminated

#### 36. Logout - Cannot Access Protected Routes
- [ ] Setelah logout, coba akses:
  - [ ] http://localhost:8000/dashboard → redirect /login
  - [ ] http://localhost:8000/menus → redirect /login
  - [ ] http://localhost:8000/export-pdf → redirect /login

---

### ✅ K. TESTING RESPONSIVE DESIGN

#### 37. Mobile View (< 768px)
- [ ] Buka DevTools (F12)
- [ ] Toggle device toolbar (Ctrl+Shift+M)
- [ ] Pilih device: iPhone 12 Pro

**Public Pages:**
- [ ] Navbar hamburger menu tampil
- [ ] Hero section readable
- [ ] Menu cards stack vertically (1 column)
- [ ] Footer stack vertically
- [ ] All clickable elements accessible

**Admin Pages:**
- [ ] Sidebar behavior (collapsed/toggle)
- [ ] Tabel scroll horizontal
- [ ] Forms readable
- [ ] Buttons accessible

#### 38. Tablet View (768px - 1024px)
- [ ] Pilih device: iPad
- [ ] Menu cards 2 columns
- [ ] Layout tetap rapi
- [ ] Sidebar full visible

#### 39. Desktop View (> 1024px)
- [ ] Responsive to window
- [ ] Menu cards 4 columns
- [ ] Sidebar fixed
- [ ] All features work

---

### ✅ L. TESTING BROWSER COMPATIBILITY

#### 40. Test Multiple Browsers
- [ ] Chrome (latest)
- [ ] Firefox (latest)
- [ ] Edge (latest)
- [ ] Safari (if Mac)

**Check:**
- [ ] Layouts sama
- [ ] CSS styling benar
- [ ] JavaScript work (DataTables, SweetAlert)
- [ ] Forms submit
- [ ] File upload work

---

### ✅ M. TESTING EDGE CASES

#### 41. Very Long Text
- [ ] Buat menu dengan deskripsi 1000 karakter
- [ ] Check card di home (terpotong 50 char)
- [ ] Check tabel admin (terpotong 50 char)
- [ ] Check detail (tampil full)
- [ ] Check PDF (terpotong 80 char)

#### 42. Special Characters
- [ ] Nama Menu: `Menu "Test" & Special <Characters>`
- [ ] Check escape characters
- [ ] Check display di semua halaman
- [ ] Check PDF rendering

#### 43. Very Large Image
- [ ] Upload gambar 5000x5000px (but < 2MB)
- [ ] Check thumbnail generation
- [ ] Check detail page
- [ ] Check PDF (exclude image or small)

#### 44. No Data State
- [ ] Hapus semua menu (keep 1 for testing delete)
- [ ] Check home page: "Belum ada menu tersedia"
- [ ] Check admin index: Empty table
- [ ] Check dashboard: 0 total menu
- [ ] Check PDF: Empty table

#### 45. Multiple Simultaneous Users
- [ ] Buka 2 browser (Chrome & Firefox)
- [ ] Login di kedua browser
- [ ] Edit menu yang sama
- [ ] Check conflict handling
- [ ] Check data integrity

---

## 📊 TESTING RESULT TEMPLATE

```
================================
TESTING REPORT
================================

Date: ______________
Tester: ______________

Total Tests: 45
Passed: ___
Failed: ___

Failed Test Numbers: ______________

Critical Issues:
1. ________________________________
2. ________________________________

Minor Issues:
1. ________________________________
2. ________________________________

Recommendations:
1. ________________________________
2. ________________________________

Overall Status: [ ] PASS  [ ] FAIL

Tester Signature: ______________
```

---

## 🐛 BUG REPORT TEMPLATE

```
Bug ID: _______
Date: ______________
Tester: ______________

Title: ________________________________

Severity: [ ] Critical  [ ] High  [ ] Medium  [ ] Low

Steps to Reproduce:
1. ________________________________
2. ________________________________
3. ________________________________

Expected Result:
________________________________

Actual Result:
________________________________

Screenshot/Evidence:
[ ] Attached

Environment:
- Browser: ______________
- OS: ______________
- Screen Size: ______________

Status: [ ] Open  [ ] In Progress  [ ] Fixed  [ ] Closed
```

---

## ✅ AUTOMATED TESTING (Optional)

Jika waktu tersedia, bisa tambahkan:

```bash
# Feature Test
php artisan make:test MenuTest

# Test Cases:
- testCanViewMenuList()
- testCanCreateMenu()
- testCanUpdateMenu()
- testCanDeleteMenu()
- testValidationWorks()
- testAuthenticationRequired()
- testPDFExport()
```

---

## 🎯 TESTING CHECKLIST SUMMARY

- [ ] Semua 45 test cases passed
- [ ] No critical bugs
- [ ] Responsive di semua device
- [ ] Compatible di major browsers
- [ ] Performance acceptable
- [ ] UI/UX smooth
- [ ] Data integrity maintained
- [ ] Security (auth) working
- [ ] Validation working properly
- [ ] PDF export working
- [ ] Upload image working
- [ ] DataTables working
- [ ] SweetAlert working

---

## ✅ READY FOR SUBMISSION!

Jika semua test passed, project siap untuk:
- ✅ UAS Submission
- ✅ Production Deployment
- ✅ Demo Presentation

**Good luck! 🚀**
