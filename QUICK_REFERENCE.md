# ⚡ QUICK REFERENCE GUIDE - School Profile System

## 🎯 Most Used Commands & Tasks

### MySQL Database Commands

#### Import Database
```bash
mysql -u root -p sekolah_profil < 01_schema.sql
```

#### Backup Database
```bash
mysqldump -u root -p sekolah_profil > backup_$(date +%Y%m%d).sql
```

#### Restore Database
```bash
mysql -u root -p sekolah_profil < backup_20240101.sql
```

#### Quick Database Check
```sql
USE sekolah_profil;
SELECT COUNT(*) FROM users;
SELECT COUNT(*) FROM berita;
SELECT COUNT(*) FROM identitas_sekolah;
```

---

### Admin Management

#### Create New Admin User
```sql
-- Via phpMyAdmin SQL tab
INSERT INTO users (username, password) VALUES 
('adminbaru', '$2y$10$YIjlrDwtqDy5pHWPj1xR/u3e6.VPZmrTKJsxBQhB9JqzM8LDhI0xi');
-- password = admin123 (sudah hashed)
```

#### Reset Admin Password
```sql
-- Menggunakan tools online untuk hash password
UPDATE users SET password = 'HASHED_PASSWORD' WHERE username = 'admin';
```

#### Delete Admin User
```sql
DELETE FROM users WHERE username = 'adminbaru';
```

---

### School Information Management

#### Update School Name
```sql
UPDATE identitas_sekolah SET 
  nama_sekolah = 'SMA Negeri 2 Kota',
  visi = 'Visi baru...',
  misi = 'Misi baru...'
WHERE id = 1;
```

#### Update Statistics
```sql
UPDATE identitas_sekolah SET 
  jml_siswa = 900,
  jml_guru = 50,
  wa_kontak = '6281234567890'
WHERE id = 1;
```

#### Get School Info
```sql
SELECT * FROM identitas_sekolah LIMIT 1;
```

---

### News (Berita) Management

#### Count All News
```sql
SELECT COUNT(*) as total FROM berita;
```

#### Count by Category
```sql
SELECT kategori, COUNT(*) as total FROM berita GROUP BY kategori;
```

#### Get Recent News
```sql
SELECT * FROM berita ORDER BY tanggal_post DESC LIMIT 5;
```

#### Get News by Category
```sql
SELECT * FROM berita WHERE kategori = 'Pengumuman' ORDER BY tanggal_post DESC;
```

#### Delete Old News (1 year+)
```sql
DELETE FROM berita WHERE DATE(tanggal_post) < DATE_SUB(NOW(), INTERVAL 1 YEAR);
```

---

### File Management

#### List Upload Files
```bash
ls -la /path/to/uploads/
du -sh /path/to/uploads/    # Check folder size
```

#### Find Orphaned Images
```bash
# Images yang tidak ada di database
# Check manually di uploads folder
```

#### Clean Old Images
```bash
# Before delete, run: SELECT gambar FROM berita; di database
# Pastikan tidak ada file yang masih digunakan

find /path/to/uploads -type f -mtime +365 -delete  # 1 year old files
```

#### Fix Folder Permissions
```bash
chmod 755 /path/to/uploads/
chmod 644 /path/to/uploads/*
```

---

## 🔍 Debugging & Troubleshooting

### Enable Debug Mode

#### 1. Add to db_connect.php
```php
// After connection
if ($this->conn->connect_error) {
    error_log("DB Error: " . $this->conn->connect_error);
    die("Debug: " . $this->conn->connect_error);
}
```

#### 2. Check PHP Error Log
```bash
# Linux
tail -f /var/log/php-fpm.log

# Windows XAMPP
C:\xampp\apache\logs\error.log
```

#### 3. Browser Console (F12)
- Check Network tab untuk failed requests
- Check Console tab untuk JavaScript errors

---

### Common Errors & Solutions

#### "Database connection failed"
```
✓ Check: db_connect.php settings
✓ Check: MySQL service running
✓ Check: Database exists
✓ Check: User/password correct
```

#### "Upload failed"
```
✓ Check: File size < 5MB
✓ Check: File type (JPG/PNG/WebP)
✓ Check: /uploads/ folder exists & writable
✓ Check: Disk space available
```

#### "Dark mode flicker"
```
✓ Check: Theme script di header.php <head>
✓ Check: Browser cache cleared
✓ Check: No CSS loading delays
```

#### "Images not showing"
```
✓ Check: File exists di /uploads/
✓ Check: Path correct di database
✓ Check: File permissions (644)
```

#### "Login not working"
```
✓ Check: User exists di database
✓ Check: Password correct
✓ Check: Session enabled di PHP
✓ Check: Cookies allowed di browser
```

---

## 📊 Database Queries Cheatsheet

### Users Table
```sql
-- All users
SELECT * FROM users;

-- Check admin exists
SELECT * FROM users WHERE username = 'admin';

-- Count total users
SELECT COUNT(*) FROM users;
```

### Berita Table
```sql
-- All news with counts
SELECT kategori, COUNT(*) FROM berita GROUP BY kategori;

-- Latest 5 news
SELECT * FROM berita ORDER BY tanggal_post DESC LIMIT 5;

-- News published in 2024
SELECT * FROM berita WHERE YEAR(tanggal_post) = 2024;

-- Search news
SELECT * FROM berita WHERE judul LIKE '%keyword%' OR konten LIKE '%keyword%';
```

### Identitas Sekolah Table
```sql
-- Get school info
SELECT * FROM identitas_sekolah;

-- Parse JSON sosial media
SELECT JSON_EXTRACT(link_sosmed, '$.instagram') FROM identitas_sekolah;
```

---

## 🛡️ Security Checklist

### Before Going Live
- [ ] Change default admin password
- [ ] Update school information
- [ ] Configure Google Maps embed
- [ ] Update WhatsApp contact
- [ ] Test all upload validations
- [ ] Review .htaccess security rules
- [ ] Check PHP configuration
- [ ] Enable HTTPS if possible
- [ ] Backup database
- [ ] Test on actual mobile device

### Regular Security Maintenance
- [ ] Monitor error logs
- [ ] Check file permissions
- [ ] Verify database backups
- [ ] Update PHP version if needed
- [ ] Review admin access logs (if available)
- [ ] Clean up old/orphaned files

---

## 📱 Testing on Different Devices

### Desktop Testing
```
Resolution: 1920x1080, 1366x768, 1024x768
Browsers: Chrome, Firefox, Safari, Edge
```

### Tablet Testing
```
iPad: 768x1024 (portrait), 1024x768 (landscape)
Android: 600x1024, 1024x600
Test: Navigation, forms, images
```

### Mobile Testing
```
iPhone: 375x667, 414x896
Android: 360x720, 412x915
Test: Hamburger menu, touch targets (44px minimum)
```

### Online Tools
- https://responsivedesignchecker.com/
- Chrome DevTools (F12 → Device Toolbar)
- Mobile browser simulators

---

## 🔐 Password Management

### Hash Password (PHP Script)
```php
<?php
// Create hash_password.php file
$password = $_GET['pass'] ?? '';
$hash = password_hash($password, PASSWORD_BCRYPT);
echo "Password: " . $password . "<br>";
echo "Hash: " . $hash;
?>
```

### Verify Password (Testing)
```php
<?php
$password = 'test123';
$hash = '$2y$10$YIjlrDwtqDy5pHWPj1xR/u3e6.VPZmrTKJsxBQhB9JqzM8LDhI0xi';

if (password_verify($password, $hash)) {
    echo "Password matches!";
} else {
    echo "Password does not match";
}
?>
```

---

## 📈 Performance Optimization

### Image Optimization
```bash
# Optimize JPG
jpegoptim --max=80 image.jpg

# Optimize PNG
optipng -o2 image.png

# Convert to WebP
cwebp image.jpg -o image.webp
```

### CSS Minification (Online)
- https://cssminifier.com/
- Result: 12.5 KB → ~8 KB

### Database Optimization
```sql
-- Analyze tables
ANALYZE TABLE users, berita, identitas_sekolah;

-- Optimize tables
OPTIMIZE TABLE users, berita, identitas_sekolah;

-- Check index
SHOW INDEX FROM berita;
```

---

## 🚀 Deployment Process

### Step 1: Final Testing
```bash
✓ Test all pages locally
✓ Test admin CRUD functions
✓ Test file uploads
✓ Test dark mode
✓ Test responsivity
```

### Step 2: Prepare Server
```bash
✓ Create folders: admin/, assets/css/, uploads/
✓ Upload all .php files
✓ Upload CSS file
✓ Set permissions: chmod 755 uploads/
```

### Step 3: Database Setup
```bash
✓ Create database
✓ Import 01_schema.sql
✓ Verify data import
✓ Update db_connect.php
```

### Step 4: Configuration
```bash
✓ Update admin password
✓ Update school information
✓ Configure Maps embed
✓ Update WhatsApp contact
```

### Step 5: Verification
```bash
✓ Test homepage load
✓ Test login page
✓ Test admin panel
✓ Test news listing
✓ Test contact form
```

---

## 📞 Quick Contact Info Reference

### Update Contact in Database
```sql
UPDATE identitas_sekolah SET 
  wa_kontak = '6281234567890',
  link_maps = 'https://www.google.com/maps/embed?pb=...',
  link_sosmed = JSON_OBJECT(
    'instagram', 'https://instagram.com/sekolah',
    'facebook', 'https://facebook.com/sekolah',
    'youtube', 'https://youtube.com/sekolah'
  )
WHERE id = 1;
```

### WhatsApp Format
```
Format: 62 + nomor tanpa 0
Contoh: 0812345678 → 62812345678

Full URL: https://wa.me/62812345678
```

---

## ⏰ Maintenance Schedule

### Daily
- Monitor admin login attempts
- Check error logs

### Weekly
- Backup database
- Clean temporary files
- Monitor disk usage

### Monthly
- Database optimization
- Update school content
- Review statistics

### Quarterly
- Full system backup
- Security audit
- Update news archive
- Remove old temporary uploads

### Yearly
- Complete backup
- Version update planning
- Performance review
- Security assessment

---

## 📚 Quick Links & Resources

### Official Documentation
- PHP: https://www.php.net/manual/
- MySQL: https://dev.mysql.com/doc/
- CSS: https://developer.mozilla.org/docs/Web/CSS/

### Tools
- phpMyAdmin: http://localhost/phpmyadmin
- VS Code: https://code.visualstudio.com/
- FileZilla (FTP): https://filezilla-project.org/
- DevTools: F12 di browser

### Online Utilities
- Color picker: https://coolors.co/
- Icons: https://icons.emojicdn.com/
- Image compression: https://tinypng.com/

---

## 🎓 Best Practices

### Code Quality
```
✓ Use prepared statements (no SQL injection)
✓ Escape HTML output (no XSS)
✓ Validate file uploads
✓ Use meaningful variable names
✓ Add comments for complex logic
✓ Keep functions small & focused
```

### Security
```
✓ Hash passwords with bcrypt
✓ Use HTTPS in production
✓ Regular database backups
✓ Monitor access logs
✓ Update dependencies
✓ Test file upload validations
```

### Performance
```
✓ Lazy load images
✓ Minify CSS & JS
✓ Use database indexes
✓ Cache static assets
✓ Optimize images
✓ Monitor page load time
```

---

## 📝 Notes Section

### Custom Modifications Log
```
Date: ___________
Changed: ___________
Reason: ___________
```

### Future Ideas
```
- [ ] Add email notifications
- [ ] Implement gallery module
- [ ] Add event calendar
- [ ] Create mobile app
- [ ] Add multi-language support
- [ ] Implement CMS dashboard
```

---

**Last Updated**: 2024  
**Version**: 1.0  
**Status**: Production Ready ✅
