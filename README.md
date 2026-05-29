# 📚 Sistem Profil Sekolah - Dokumentasi Lengkap

## 🎯 Ringkasan Proyek

Sistem Website Profil Sekolah yang dilengkapi dengan:
- **Frontend Modern**: Dark Mode, Responsive Design, Interactive UI
- **Backend Robust**: PHP Native, MySQL, Prepared Statements (SQL Injection Prevention)
- **Admin Dashboard**: CRUD Berita dengan Upload Gambar
- **Security**: Session-based Authentication, File Validation, Password Hashing

---

## 📂 Struktur Folder Proyek

```
profil-sekolah/
│
├── index.php                      # Halaman utama dengan statistik
├── berita.php                     # Halaman daftar berita dengan filter
├── profil.php                     # Halaman profil sekolah (tambahan)
├── kontak.php                     # Halaman kontak (tambahan)
├── login.php                      # Form login admin
├── logout.php                     # Script logout
├── db_connect.php                 # Database connection class
├── header.php                     # Template header dengan navbar
├── footer.php                     # Template footer
│
├── admin/
│   ├── dashboard.php              # Dashboard admin utama
│   └── admin_proses.php           # CRUD & Upload logic
│
├── assets/
│   └── css/
│       └── style.css              # CSS global dengan dark mode
│
├── uploads/
│   └── (folder untuk menyimpan gambar berita)
│
└── 01_schema.sql                  # Database schema
```

---

## 🚀 Instalasi & Setup

### 1. **Buat Database**
```bash
# Import file SQL ke MySQL
mysql -u root -p < 01_schema.sql

# Atau copy-paste query ke phpMyAdmin
```

### 2. **Konfigurasi Koneksi Database**
Edit `db_connect.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');  // Ubah sesuai password MySQL Anda
define('DB_NAME', 'sekolah_profil');
```

### 3. **Buat Folder Uploads**
```bash
mkdir uploads
chmod 755 uploads
```

### 4. **Test Aplikasi**
- **Frontend**: http://localhost/profil-sekolah/
- **Admin Login**: http://localhost/profil-sekolah/login.php
  - Username: `admin`
  - Password: `admin123`

---

## 🎨 Fitur Dark Mode

### Cara Kerja:
1. **CSS Variables** (`--bg-primary`, `--text-primary`, dll)
2. **HTML Attribute**: `data-theme="light"` atau `data-theme="dark"`
3. **LocalStorage**: Simpan preferensi user

### No Flicker Guarantee:
Script theme detection berjalan **sebelum DOM rendering**:
```html
<html data-theme="light">
<head>
    <script>
        // Berjalan SEBELUM CSS loaded
        const theme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', theme);
    </script>
</head>
```

---

## 🔐 Sistem Keamanan

### 1. **SQL Injection Prevention**
✅ Menggunakan **Prepared Statements** di semua query:
```php
$user = $db->fetchOne(
    "SELECT * FROM users WHERE username = ?",
    "s",
    [$username]
);
```

### 2. **Password Hashing**
✅ Menggunakan **bcrypt** (`password_hash()` & `password_verify()`)

### 3. **File Upload Validation**
✅ Validasi tipe file, ukuran, dan nama unik:
```php
- Hanya JPG, PNG, WebP
- Maksimal 5MB
- Nama file: uniqid(time()) + extension
```

### 4. **Session-based Authentication**
✅ Check `isset($_SESSION['user_id'])` di setiap halaman admin

### 5. **HTML Escaping**
✅ Gunakan `htmlspecialchars()` di output untuk XSS prevention

---

## 📊 Database Schema

### Tabel `users`
```
id (INT) - Primary Key
username (VARCHAR 100) - Unique
password (VARCHAR 255) - Hashed
created_at (TIMESTAMP)
```

### Tabel `identitas_sekolah`
```
id (INT) - Primary Key
nama_sekolah (VARCHAR 255)
visi (TEXT)
misi (TEXT)
jml_siswa (INT)
jml_guru (INT)
wa_kontak (VARCHAR 20)
link_maps (VARCHAR 500)
link_sosmed (JSON)
updated_at (TIMESTAMP)
```

### Tabel `berita`
```
id (INT) - Primary Key
judul (VARCHAR 255)
kategori (ENUM: 'Pengumuman', 'Kegiatan', 'Prestasi')
konten (LONGTEXT)
gambar (VARCHAR 255)
tanggal_post (TIMESTAMP)
updated_at (TIMESTAMP)
```

---

## 🛠️ API Endpoints Admin

### GET `/admin_proses.php?action=get&id=ID`
Ambil detail berita
```json
{
  "success": true,
  "data": { ... }
}
```

### GET `/admin_proses.php?action=list&limit=10&offset=0`
Ambil list berita dengan pagination

### POST `/admin_proses.php?action=add`
Tambah berita baru
```
form-data:
  - judul (text)
  - kategori (text)
  - konten (text)
  - gambar (file)
```

### POST `/admin_proses.php?action=update`
Update berita existing
```
form-data:
  - id (text)
  - judul (text)
  - kategori (text)
  - konten (text)
  - gambar (file, optional)
```

### POST `/admin_proses.php?action=delete`
Hapus berita
```
form-data:
  - id (text)
```

---

## 🎯 CSS Variables untuk Theming

### Light Mode (Default)
```css
:root {
    --bg-primary: #ffffff;
    --text-primary: #1a1a1a;
    --accent-primary: #007bff;
    --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.12);
}
```

### Dark Mode
```css
html[data-theme="dark"] {
    --bg-primary: #1a1a1a;
    --text-primary: #ffffff;
    --accent-primary: #4a9eff;
    --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.5);
}
```

---

## 📱 Responsive Design

- **Desktop**: Grid 3 kolom
- **Tablet**: Grid 2 kolom  
- **Mobile**: Single column
- Navigation toggle hamburger pada layar kecil

---

## 🔄 Workflow CRUD Berita

### Tambah Berita:
1. Klik "Tambah Berita" di Dashboard
2. Isi form (judul, kategori, konten, gambar)
3. Submit → `admin_proses.php?action=add`
4. Gambar di-upload ke folder `/uploads/`
5. Data disimpan ke database

### Edit Berita:
1. Klik ✏️ pada berita di tabel
2. Form ter-populate dengan data existing
3. Update konten & gambar
4. Submit → `admin_proses.php?action=update`
5. Gambar lama dihapus, gambar baru disimpan

### Hapus Berita:
1. Klik 🗑️ pada berita
2. Confirm dialog
3. Berita & gambar dihapus dari database & server

---

## 🚨 Error Handling

### Database Error
```php
try {
    $berita = $db->fetchAll($sql);
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
```

### File Upload Error
```php
if (!in_array($file['type'], $allowed_types)) {
    throw new Exception('Tipe file tidak diizinkan');
}
```

---

## 📈 Optimasi Performa

✅ **Images Lazy Loading**
```html
<img src="..." loading="lazy">
```

✅ **Database Indexing**
```sql
INDEX idx_kategori (kategori)
INDEX idx_tanggal (tanggal_post)
```

✅ **CSS Classes Reusable**
- `.container`, `.btn`, `.card`, `.grid` untuk component sharing

✅ **Caching**
- LocalStorage untuk theme preference

---

## 🐛 Troubleshooting

| Masalah | Solusi |
|---------|--------|
| Database connection error | Cek setting di `db_connect.php` |
| Login gagal | Username/password salah (default: admin/admin123) |
| Gambar tidak upload | Cek folder permissions (`chmod 755 uploads`) |
| Dark mode flicker | Script theme sudah di header.php `<head>` |
| CSS Variables tidak jalan | Gunakan browser modern (Chrome, Firefox, Safari) |

---

## 📝 Maintenance Checklist

- [ ] Backup database regularly
- [ ] Monitor folder `/uploads/` size
- [ ] Update password admin secara berkala
- [ ] Clear old images yang sudah dihapus
- [ ] Test responsivitas di berbagai device
- [ ] Check SQL queries di database logs

---

## 🎓 Pembelajaran Kunci

1. **Database Class Wrapper** → Reusable untuk semua query
2. **Prepared Statements** → Aman dari SQL injection
3. **File Upload Validation** → Type checking & size limit
4. **Dark Mode** → CSS Variables + localStorage
5. **Session Management** → Authentication & authorization
6. **Responsive CSS** → Mobile-first dengan Media Queries
7. **Modal Management** → Dynamic form handling
8. **Error Handling** → Try-catch untuk error recovery

---

## 📞 Support & Kontribusi

Untuk pertanyaan atau improvement:
1. Check dokumentasi di atas
2. Review kode di `admin_proses.php` untuk logika CRUD
3. Modify `style.css` untuk custom theming

---

**Dikembangkan dengan ❤️ untuk Sistem Profil Sekolah Modern**
