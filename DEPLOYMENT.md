# PANDUAN DEPLOYMENT

## 🚀 Deployment Lokal (XAMPP)

### Step-by-Step

1. **Start XAMPP**
   - Buka XAMPP Control Panel
   - Klik "Start" untuk Apache
   - Klik "Start" untuk MySQL
   - Pastikan keduanya berwarna hijau

2. **Import Database**
   - Buka browser: http://localhost/phpmyadmin
   - Klik "New" di sidebar kiri
   - Nama database: `glamping_db`
   - Klik "Create"
   - Klik database "glamping_db"
   - Klik tab "Import"
   - Pilih file: `C:\xampp\htdocs\pemweb\UAS\backend\config\database.sql`
   - Klik "Go"
   - Tunggu sampai selesai

3. **Test API**
   Buka browser dan test endpoint:
   ```
   http://localhost/pemweb/UAS/backend/api/equipment.php
   ```
   Harus return JSON data peralatan

4. **Akses Aplikasi**
   ```
   http://localhost/pemweb/UAS/frontend/index.html
   ```

5. **Login Admin**
   ```
   Email: admin@demo.test
   Password: Admin#2026
   ```

## 🌐 Deployment Online (Hosting)

### Persiapan
- Domain & Hosting dengan PHP 7.4+ dan MySQL
- FTP Access atau cPanel

### Upload Files

1. **Upload Backend**
   - Upload folder `backend/` ke `public_html/backend/`
   
2. **Upload Frontend**
   - Upload folder `frontend/` ke `public_html/`

3. **Edit Config API URL**
   File: `frontend/assets/js/app.js`
   ```javascript
   // Ubah dari:
   const API_URL = 'http://localhost/pemweb/UAS/backend/api';
   
   // Menjadi:
   const API_URL = 'https://yourdomain.com/backend/api';
   ```

4. **Setup Database**
   - Login cPanel
   - MySQL Databases
   - Create database (contoh: `username_glamping`)
   - Create user & password
   - Assign user ke database
   - phpMyAdmin → Import `database.sql`

5. **Edit Config Database**
   File: `backend/config/config.php`
   ```php
   define('DB_HOST', 'localhost'); // atau sesuai hosting
   define('DB_USER', 'username_dbuser');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'username_glamping');
   define('JWT_SECRET', 'generate_random_secure_string_here');
   ```

6. **Set Permissions**
   ```
   chmod 755 backend/api/
   chmod 644 backend/config/config.php
   ```

7. **Test**
   ```
   https://yourdomain.com/index.html
   https://yourdomain.com/backend/api/equipment.php
   ```

## 🔒 Security Checklist (Production)

- [ ] Ganti `JWT_SECRET` dengan string random yang kuat
- [ ] Ganti password akun demo
- [ ] Enable HTTPS (SSL Certificate)
- [ ] Set proper file permissions
- [ ] Disable error display di PHP (production mode)
- [ ] Backup database secara berkala
- [ ] Monitoring error logs

## 📦 Alternative: Deploy ke Heroku (Free)

### Backend (Heroku)
1. Install Heroku CLI
2. Create `composer.json`:
   ```json
   {
     "require": {
       "php": "^7.4"
     }
   }
   ```
3. Deploy:
   ```bash
   heroku create glamping-api
   heroku addons:create cleardb:ignite
   git push heroku main
   ```

### Frontend (Netlify/Vercel)
1. Push frontend ke GitHub
2. Connect ke Netlify/Vercel
3. Auto deploy dari GitHub
4. Update API_URL ke Heroku URL

## 🧪 Testing Checklist

- [ ] Register user baru
- [ ] Login dengan berbagai role
- [ ] Booking peralatan
- [ ] Cek booking
- [ ] Request cancellation
- [ ] Staff approve/reject cancellation
- [ ] Admin CRUD users
- [ ] Admin view logs
- [ ] CRUD equipment
- [ ] CRUD articles
- [ ] View dashboard statistics
- [ ] Test responsive di mobile

## 📊 Monitoring & Maintenance

### Database Backup
```bash
mysqldump -u root glamping_db > backup_$(date +%Y%m%d).sql
```

### Clear Old Logs (Manual)
```sql
DELETE FROM staff_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 6 MONTH);
```

### Check Disk Space
Pastikan server punya cukup space untuk database yang berkembang

---

**Ready untuk Demo!** 🎉
