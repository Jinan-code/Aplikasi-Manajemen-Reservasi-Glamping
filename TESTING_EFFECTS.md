# ✨ PANDUAN UJI EFEK VISUAL

## 🎬 Testing Checklist

### 1. **Loading Screen** (Langsung terlihat saat buka halaman)
- ✅ Spinner berputar smooth
- ✅ Teks "Glamping Paradise" muncul
- ✅ Fade out setelah 1 detik
- ✅ Background gradient hijau emerald

**Test:** Refresh halaman (F5 atau Ctrl+R)

---

### 2. **Scroll Progress Bar** (Top screen)
- ✅ Bar hijau di paling atas
- ✅ Bertambah saat scroll ke bawah
- ✅ Gradient animation smooth
- ✅ 100% saat sampai footer

**Test:** Scroll halaman dari atas ke bawah

---

### 3. **Particle Background** (Floating dots)
- ✅ Partikel hijau kecil melayang
- ✅ 30 partikel random position
- ✅ Animasi naik perlahan
- ✅ Opacity 0.3 (subtle)

**Test:** Lihat background, partikel bergerak naik

---

### 4. **Dark Mode Toggle** (Tombol 🌙 di kanan tengah)
- ✅ Klik untuk toggle dark/light mode
- ✅ Icon berubah 🌙 ↔️ ☀️
- ✅ Rotate 180° animation saat hover
- ✅ Warna berubah smooth (background, cards, text)
- ✅ Setting tersimpan di localStorage

**Test:** 
1. Klik tombol 🌙
2. Hover untuk lihat rotate effect
3. Refresh halaman - mode masih tersimpan

---

### 5. **Back to Top Button** (Tombol ↑ kanan bawah)
- ✅ Muncul setelah scroll >300px
- ✅ Bounce animation terus-menerus
- ✅ Hover: naik & scale 1.1x
- ✅ Klik: smooth scroll ke atas
- ✅ Shadow glow effect

**Test:**
1. Scroll ke bawah
2. Tombol ↑ muncul dengan bounce
3. Hover untuk lihat lift effect
4. Klik untuk scroll ke atas

---

### 6. **Tooltip Effects** (Hover floating buttons)
- ✅ Hover button dark mode → muncul "Toggle Dark Mode"
- ✅ Hover button back to top → muncul "Back to Top"
- ✅ Tooltip slide up animation
- ✅ Background gelap dengan shadow

**Test:** Hover cursor di atas tombol 🌙 dan ↑

---

### 7. **Navbar Effects**
- ✅ Glassmorphism (backdrop blur)
- ✅ Sticky position saat scroll
- ✅ Link hover: underline animation dari kiri
- ✅ Brand title: gradient text

**Test:** 
1. Scroll - navbar tetap di atas
2. Hover menu links

---

### 8. **Hero Section**
- ✅ Gradient background hijau emerald
- ✅ Wave pattern SVG overlay
- ✅ Text fade in up animation
- ✅ Button gradient dengan shine effect

**Test:** 
1. Reload halaman untuk lihat fade in
2. Hover button "Mulai Reservasi"

---

### 9. **Feature Cards** (Section "Kenapa Memilih Kami")
- ✅ Fade in up animation saat scroll
- ✅ Hover: naik 10px + shadow besar
- ✅ Top border gradient muncul saat hover
- ✅ Icon dengan drop shadow

**Test:**
1. Scroll ke section Features
2. Hover setiap card
3. Lihat animasi naik + border gradient

---

### 10. **Step Cards** (Section "Cara Reservasi")
- ✅ Number bulat dengan gradient
- ✅ Hover card: naik + border glow
- ✅ Number rotate 5° + scale 1.1x saat hover
- ✅ Shine effect sweep dari kiri

**Test:** Hover setiap step card (1-4)

---

### 11. **Equipment Cards** (Halaman Equipment)
- ✅ Image zoom 1.05x saat hover
- ✅ Card naik 8px saat hover
- ✅ Border glow hijau
- ✅ Shadow XL effect

**Test:**
1. Buka: http://localhost/pemweb/UAS/frontend/equipment.html
2. Hover setiap card peralatan

---

### 12. **Button Effects** (Semua tombol)
- ✅ Gradient background
- ✅ Shine effect sweep saat hover
- ✅ Lift up 2px + shadow besar
- ✅ Smooth transition cubic-bezier

**Test:** Hover semua button (Login, Daftar, Booking, dll)

---

### 13. **Form Inputs** (Login/Register page)
- ✅ Focus: border hijau + glow shadow
- ✅ Hover: border hijau muda
- ✅ Transform: naik 1px saat focus
- ✅ Smooth transition

**Test:**
1. Buka: http://localhost/pemweb/UAS/frontend/login.html
2. Klik input email/password
3. Lihat glow effect

---

### 14. **Tables** (Dashboard/Booking)
- ✅ Header gradient hijau
- ✅ Row hover: gradient hijau subtle + scale 1.01x
- ✅ Fade in up animation saat load
- ✅ Uppercase header dengan letter spacing

**Test:**
1. Login sebagai admin
2. Buka dashboard/booking page
3. Hover rows di table

---

### 15. **Badges** (Status booking)
- ✅ Gradient background per status
- ✅ Uppercase text + letter spacing
- ✅ Shadow subtle
- ✅ Rounded corners

**Test:** Lihat badge status di profil atau booking list

---

### 16. **Alerts** (Success/Error messages)
- ✅ Slide in from left animation
- ✅ Gradient background
- ✅ Left border colored
- ✅ Shadow effect

**Test:** 
1. Coba login dengan kredensial salah
2. Atau coba register

---

### 17. **Footer Effects**
- ✅ Gradient dark background
- ✅ Top border gradient bar
- ✅ Link hover: arrow muncul + padding left
- ✅ Text color transition

**Test:** Scroll ke footer, hover links

---

### 18. **CTA Section**
- ✅ Dark gradient background
- ✅ Radial gradient overlay dengan pulse animation
- ✅ Large bold text
- ✅ Button glow effect

**Test:** Scroll ke section "Siap Memulai Petualangan?"

---

### 19. **Spinner Loading** (Data loading)
- ✅ Gradient border top
- ✅ Smooth rotation
- ✅ Glow shadow hijau
- ✅ Center positioned

**Test:** Buka halaman equipment/artikel (lihat spinner sebelum data load)

---

### 20. **Scroll-triggered Animations**
- ✅ Cards fade in + slide up saat muncul di viewport
- ✅ Intersection Observer API
- ✅ Opacity 0 → 1
- ✅ TranslateY 30px → 0

**Test:** Scroll halaman dari atas ke bawah perlahan

---

## 🎯 Quick Test Sequence

1. **Buka halaman:** http://localhost/pemweb/UAS/frontend/index.html
2. **Lihat loading screen** (1 detik)
3. **Lihat particles** melayang di background
4. **Klik dark mode** (tombol 🌙 kanan tengah)
5. **Scroll ke bawah** - lihat progress bar bertambah
6. **Hover cards** di Features section
7. **Scroll terus** - tombol ↑ muncul
8. **Hover tombol** untuk lihat tooltip
9. **Klik back to top** - smooth scroll ke atas
10. **Buka equipment page** - hover cards peralatan
11. **Buka login page** - klik input untuk lihat glow
12. **Login as admin** - lihat table hover effects

---

## 🌙 Dark Mode Test

1. Klik tombol 🌙
2. Perhatikan:
   - Background jadi gelap
   - Cards jadi dark gray
   - Text jadi putih
   - Navbar dark
   - Form inputs dark
3. Refresh halaman - mode tersimpan
4. Klik ☀️ untuk kembali light mode

---

## 📱 Responsive Test

Resize browser window atau buka DevTools (F12):
- Mobile: 375px
- Tablet: 768px
- Desktop: 1200px+

Semua animasi tetap jalan di semua ukuran!

---

## ⚡ Performance Notes

- Semua animasi pakai `transform` dan `opacity` (GPU accelerated)
- Transition dengan `cubic-bezier` untuk smooth natural motion
- Particles limited 30 buah untuk performa
- Loading screen auto hide setelah 1 detik
- Scroll observer dengan throttle

**Enjoy the smooth experience!** ✨
