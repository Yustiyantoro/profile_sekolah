# 🚀 Panduan Implementasi - School Profile System

## Fase 1: Persiapan & Setup Database

### ✅ Step 1: Install & Setup Server
- [ ] Install XAMPP/WAMP/LAMP
- [ ] Pastikan PHP versi 7.4+
- [ ] MySQL/MariaDB aktif
- [ ] Buka phpMyAdmin (http://localhost/phpmyadmin)

### ✅ Step 2: Create Database
```bash
# Method 1: Via MySQL CLI
mysql -u root -p < 01_schema.sql

# Method 2: Via phpMyAdmin
# Buat database baru → Import 01_schema.sql
```

### ✅ Step 3: Verify Database
```sql
-- Di phpMyAdmin atau MySQL CLI
USE sekolah_profil;
SHOW TABLES;
-- Output harus menampilkan: users, identitas_sekolah, berita
```

---

## Fase 2: Setup Project Files

### ✅ Step 1: Buat Folder Project
```bash
# Windows
mkdir C:\xampp\htdocs\profil-sekolah
cd C:\xampp\htdocs\profil-sekolah

# Linux/Mac
mkdir /var/www/html/profil-sekolah
cd /var/www/html/profil-sekolah
```

### ✅ Step 2: Create Folder Structure
```bash
mkdir -p admin assets/css uploads

# Permission untuk folder uploads
chmod 755 uploads
```

### ✅ Step 3: Copy Files
Copy semua file .php ke root folder:
```
profil-sekolah/
├── index.php
├── berita.php
├── profil.php
├── kontak.php
├── login.php
├── logout.php
├── db_connect.php
├── header.php
├── footer.php
├── admin/
│   ├── dashboard.php
│   └── admin_proses.php
├── assets/css/
│   └── style.css
└── uploads/ (empty folder)
```

### ✅ Step 4: Configure Database Connection
Edit `db_connect.php`:
```php
define('DB_USER', 'root');           // Username MySQL Anda
define('DB_PASS', 'your_password');  // Password MySQL Anda
define('DB_NAME', 'sekolah_profil');
```

---

## Fase 3: Testing & Verification

### ✅ Step 1: Test Frontend
- [ ] Buka http://localhost/profil-sekolah/
- [ ] Pastikan halaman muncul tanpa error
- [ ] Test dark mode (klik tombol di navbar)
- [ ] Refresh halaman → Dark mode tetap aktif (tidak flicker)

### ✅ Step 2: Test Navigation
- [ ] Klik menu Beranda, Berita, Profil, Kontak
- [ ] Pastikan semua halaman responsif di mobile
- [ ] Test hamburger menu di mobile view

### ✅ Step 3: Test Admin Login
- [ ] Buka http://localhost/profil-sekolah/login.php
- [ ] Username: `admin`
- [ ] Password: `admin123`
- [ ] Pastikan login berhasil → redirect ke dashboard

### ✅ Step 4: Test Admin Functions
```
Di Dashboard:
- [ ] Lihat statistik berita
- [ ] Klik "Tambah Berita" → form muncul
- [ ] Isi form → upload gambar → Simpan
- [ ] Cek di database (phpMyAdmin) → data tersimpan
- [ ] Klik edit → form ter-populate
- [ ] Update konten → Simpan
- [ ] Klik delete → confirm → data terhapus
```

### ✅ Step 5: Test File Upload
```
Upload Test Checklist:
- [ ] Upload gambar JPG (< 5MB) → berhasil
- [ ] Upload gambar PNG (< 5MB) → berhasil
- [ ] Upload file > 5MB → error message
- [ ] Upload file non-image → error message
- [ ] Check folder /uploads/ → file tersimpan dengan nama unik
```

### ✅ Step 6: Test Database Security
```php
// Test SQL Injection Prevention
// Di form berita, coba isi:
// Judul: '); DROP TABLE berita;--

// Expected: Tidak ada yang terjadi (protected by prepared statements)
```

### ✅ Step 7: Test WhatsApp Integration
- [ ] Klik tombol WhatsApp di halaman index
- [ ] Pastikan link terbuka dengan format: https://wa.me/62...
- [ ] Adjust nomor WhatsApp di database identitas_sekolah

---

## Fase 4: Customization

### ✅ Edit Informasi Sekolah
Buka phpMyAdmin → sekolah_profil → identitas_sekolah
```
Kolom yang bisa diedit:
- nama_sekolah
- visi
- misi
- jml_siswa
- jml_guru
- wa_kontak (format: 62812345678)
- link_maps (ambil embed URL dari Google Maps)
- link_sosmed (JSON format)
```

### ✅ Update Google Maps Embed
```
1. Buka Google Maps
2. Cari lokasi sekolah
3. Klik "Bagikan" → "Sematkan Peta"
4. Copy iframe src URL
5. Paste ke database (identitas_sekolah.link_maps)
```

### ✅ Customize CSS Colors
Edit `style.css` (semua CSS Variables di `:root`):
```css
:root {
    --accent-primary: #007bff;      /* Warna utama (biru) */
    --accent-secondary: #6c63ff;    /* Warna sekunder (ungu) */
    --bg-primary: #ffffff;          /* Background (putih) */
    --text-primary: #1a1a1a;        /* Text (hitam) */
}
```

### ✅ Change Admin Password
```php
// Di database, update user admin:
$hash = password_hash('new_password', PASSWORD_BCRYPT);
// UPDATE users SET password = '$hash' WHERE id = 1;
```

---

## Fase 5: Maintenance & Optimization

### ✅ Regular Tasks
- [ ] Backup database setiap minggu
- [ ] Monitor folder /uploads/ size
- [ ] Hapus images yang sudah deleted (sudah otomatis)
- [ ] Check error logs di browser console (F12)
- [ ] Update konten berita secara regular

### ✅ Database Backup
```bash
# Windows
mysqldump -u root -p sekolah_profil > backup.sql

# Linux/Mac
mysqldump -u root -p sekolah_profil > backup.sql
```

### ✅ Restore Database
```bash
mysql -u root -p sekolah_profil < backup.sql
```

---

## Fase 6: Deployment (Optional)

### ✅ Siap untuk Production?
- [ ] Test semua fungsi di localhost
- [ ] Backup database
- [ ] Change admin password
- [ ] Test responsivitas di berbagai device
- [ ] Check error logs

### ✅ Upload ke Hosting
```
FTP Upload ke server:
- Semua file .php
- Folder assets/css/
- Folder uploads/ (chmod 755)
- Update db_connect.php (database hosting)
```

---

## 🐛 Troubleshooting

### Problem: Database Connection Error
```
Error: Connection Failed: ...

✓ Solution:
1. Check DB_HOST, DB_USER, DB_PASS di db_connect.php
2. Verify MySQL/MariaDB service running
3. Check database name di phpMyAdmin
```

### Problem: Login Gagal
```
Error: Username atau password salah

✓ Solution:
1. Verify user di phpMyAdmin → users table
2. Reset password:
   UPDATE users SET password = SHA2('admin123', 256) WHERE id = 1;
3. Atau create user baru via phpMyAdmin
```

### Problem: Upload Gambar Error
```
Error: Gagal mengunggah file

✓ Solution:
1. Check folder /uploads/ permissions (755)
2. Check file size (< 5MB)
3. Check file type (JPG, PNG, WebP)
4. Check disk space di server
```

### Problem: Dark Mode Flicker
```
Expected: Tidak ada flicker saat refresh

✓ Solution:
1. Check theme script di header.php (bagian <head>)
2. Script harus SEBELUM CSS loading
3. Clear browser cache (Ctrl+Shift+Delete)
```

### Problem: Images tidak tampil
```
Error: 404 Not Found di image

✓ Solution:
1. Check file di folder /uploads/
2. Check file path di database
3. Rename/reupload image
4. Verify folder permissions
```

### Problem: Responsive Design tidak work
```
Expected: Single column di mobile

✓ Solution:
1. Check meta viewport di header.php
2. Test dengan browser dev tools (F12)
3. Test di actual mobile device
4. Check CSS media queries di style.css
```

---

## 📋 Pre-Production Checklist

Sebelum live, pastikan:

### Security Checklist
- [ ] No hardcoded passwords
- [ ] All queries use prepared statements
- [ ] File upload validations active
- [ ] Session security configured
- [ ] Admin panel protected

### Performance Checklist
- [ ] Images compressed
- [ ] CSS/JS minified (optional)
- [ ] Database indexes created
- [ ] Lazy loading implemented
- [ ] Caching enabled

### Functionality Checklist
- [ ] All CRUD functions working
- [ ] Dark mode toggle works
- [ ] Responsivities tested (mobile/tablet/desktop)
- [ ] Links & navigation working
- [ ] Contact form working
- [ ] Maps loading correctly

### Content Checklist
- [ ] School name updated
- [ ] Visi/Misi correct
- [ ] Contact info accurate
- [ ] Links & maps configured
- [ ] News/Berita populated
- [ ] Teacher list updated

### Browser Compatibility
- [ ] Chrome/Edge latest
- [ ] Firefox latest
- [ ] Safari (Mac/iOS)
- [ ] Mobile browsers

---

## 📞 Support Files Included

Files untuk reference:
- ✅ `01_schema.sql` - Database structure
- ✅ `02_db_connect.php` - Database class wrapper
- ✅ `03_header.php` - Reusable header component
- ✅ `04_footer.php` - Reusable footer component
- ✅ `05_style.css` - Global styling & dark mode
- ✅ `06_index.php` - Homepage dengan hero & stats
- ✅ `07_login.php` - Admin login form
- ✅ `08_logout.php` - Logout handler
- ✅ `09_admin_proses.php` - Backend logic CRUD & upload
- ✅ `10_admin_dashboard.php` - Admin panel dashboard
- ✅ `11_berita.php` - News listing page
- ✅ `12_profil.php` - Profile page
- ✅ `13_kontak.php` - Contact page
- ✅ `README.md` - Full documentation

---

## 🎓 Learning Resources

Untuk improve lebih lanjut:
1. **PHP Security**: https://www.php.net/manual/en/security.php
2. **CSS Variables**: https://developer.mozilla.org/en-US/docs/Web/CSS/var()
3. **Responsive Design**: https://developer.mozilla.org/en-US/docs/Learn/CSS/CSS_layout/Responsive_Design
4. **MySQL Prepared Statements**: https://www.php.net/manual/en/mysqli.quickstart.prepared-statements.php
5. **LocalStorage API**: https://developer.mozilla.org/en-US/docs/Web/API/Window/localStorage

---

**Status: Production Ready** ✅
**Last Updated: 2024**
**Version: 1.0**
