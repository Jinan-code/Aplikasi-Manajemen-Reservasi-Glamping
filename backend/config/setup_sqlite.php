<?php
// SQLite Database Setup Script
$dbPath = __DIR__ . '/glamping.db';

// Remove old database if exists
if (file_exists($dbPath)) {
    unlink($dbPath);
}

// Create new database
$db = new PDO('sqlite:' . $dbPath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Enable foreign keys
$db->exec('PRAGMA foreign_keys = ON');

// Create tables
$db->exec("
CREATE TABLE users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  email TEXT UNIQUE NOT NULL,
  password TEXT NOT NULL,
  name TEXT NOT NULL,
  phone TEXT,
  role TEXT DEFAULT 'user' CHECK(role IN ('user', 'staff', 'admin')),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE equipment (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  category_id INTEGER,
  description TEXT,
  stock_total INTEGER NOT NULL,
  daily_rate REAL NOT NULL,
  image_url TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE bookings (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  booking_code TEXT UNIQUE NOT NULL,
  user_id INTEGER NOT NULL,
  equipment_id INTEGER NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  quantity INTEGER NOT NULL,
  total_price REAL NOT NULL,
  has_insurance INTEGER DEFAULT 0,
  insurance_fee REAL DEFAULT 0,
  status TEXT DEFAULT 'pending' CHECK(status IN ('pending', 'confirmed', 'cancelled', 'completed')),
  payment_status TEXT DEFAULT 'pending' CHECK(payment_status IN ('pending', 'paid', 'refunded')),
  contact_name TEXT,
  contact_email TEXT,
  contact_phone TEXT,
  checkout_condition TEXT DEFAULT 'baik',
  return_condition TEXT,
  damage_notes TEXT,
  replacement_fee REAL DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (equipment_id) REFERENCES equipment(id) ON DELETE CASCADE
);

CREATE TABLE cancellations (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  booking_id INTEGER NOT NULL,
  reason TEXT,
  status TEXT DEFAULT 'pending' CHECK(status IN ('pending', 'approved', 'rejected')),
  refund_amount REAL DEFAULT 0,
  refund_percentage INTEGER DEFAULT 0,
  admin_notes TEXT,
  requested_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  processed_at DATETIME,
  processed_by INTEGER,
  FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
  FOREIGN KEY (processed_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE articles (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  title TEXT NOT NULL,
  slug TEXT UNIQUE NOT NULL,
  content TEXT NOT NULL,
  author_id INTEGER,
  image_url TEXT,
  published INTEGER DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE staff_logs (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  staff_id INTEGER NOT NULL,
  action TEXT NOT NULL,
  details TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (staff_id) REFERENCES users(id) ON DELETE CASCADE
);
");

// Insert demo users with the documented passwords.
$adminPassword = password_hash('Admin#2026', PASSWORD_BCRYPT);
$staffPassword = password_hash('Staff#2026', PASSWORD_BCRYPT);
$userPassword = password_hash('User#2026', PASSWORD_BCRYPT);
$db->exec("INSERT INTO users (email, password, name, role) VALUES
('admin@demo.test', '$adminPassword', 'Admin User', 'admin'),
('staff@demo.test', '$staffPassword', 'Staff User', 'staff'),
('user@demo.test', '$userPassword', 'Regular User', 'user')");

// Insert categories
$db->exec("INSERT INTO categories (name, description) VALUES
('Tenda', 'Berbagai jenis tenda untuk camping'),
('Peralatan Memasak', 'Peralatan memasak dan perlengkapan dapur'),
('Paket Glamping', 'Paket lengkap untuk glamping'),
('Kenyamanan Outdoor', 'Perlengkapan santai dan kenyamanan di alam'),
('Aksesori Camping', 'Aksesori tambahan untuk camping')");

// Insert equipment
$db->exec("INSERT INTO equipment (name, category_id, description, stock_total, daily_rate, image_url) VALUES
('Tenda Dome 4 Orang', 1, 'Tenda dome kapasitas 4 orang dengan flysheet waterproof', 10, 150000, 'assets/images/tenda-dome-4-orang.webp'),
('Tenda Tunnel 6 Orang', 1, 'Tenda tunnel kapasitas 6 orang untuk keluarga', 5, 250000, 'assets/images/tenda-tunnel-6-orang.webp'),
('Sleeping Bag Premium', 1, 'Sleeping bag premium untuk suhu dingin', 20, 50000, 'assets/images/sleeping-bag-premium.webp'),
('Kompor Portable', 2, 'Kompor portable dengan gas', 15, 35000, 'assets/images/kompor-portable.jpeg'),
('Cooking Set Camping', 2, 'Set lengkap alat masak camping', 12, 45000, 'assets/images/cooking-set-camping.jpeg'),
('Paket Glamping Deluxe', 3, 'Paket lengkap: tenda, kasur, sleeping bag, lampu, furniture', 8, 500000, 'assets/images/paket-glamping-deluxe.webp'),
('Hammock Relax', 4, 'Hammock nyaman untuk bersantai di antara pepohonan', 10, 75000, 'assets/images/hammock-relax.jpeg'),
('Matras Inflatable', 4, 'Matras angin empuk dan ringkas untuk tidur lebih nyaman', 15, 65000, 'assets/images/matras-inflatable.jpeg'),
('Lampu Lentera LED', 5, 'Lentera LED rechargeable untuk suasana malam yang hangat', 20, 30000, 'assets/images/lampu-lentera-led.jpeg'),
('Meja Kursi Lipat', 5, 'Satu set meja dan kursi lipat untuk makan di alam', 8, 85000, 'assets/images/meja-kursi-lipat.jpg'),
('Cooler Box Portable', 5, 'Cooler box untuk menjaga minuman dan makanan tetap segar', 7, 55000, 'assets/images/cooler-box-portable.webp')");

// Insert articles
$db->exec("INSERT INTO articles (title, slug, content, author_id, image_url, published) VALUES
('Tips Memilih Tenda untuk Pemula', 'tips-memilih-tenda-untuk-pemula', 
 'Memilih tenda yang tepat adalah langkah penting untuk pengalaman camping yang menyenangkan. Berikut beberapa tips untuk pemula:\n\n1. Tentukan Kapasitas - Pilih tenda dengan kapasitas lebih dari jumlah orang yang akan menginap untuk kenyamanan ekstra.\n\n2. Perhatikan Musim - Tenda 3 season cocok untuk sebagian besar kondisi, sementara 4 season untuk kondisi ekstrem.\n\n3. Berat dan Ukuran - Pertimbangkan portabilitas jika harus dibawa hiking jauh.\n\n4. Material Berkualitas - Pastikan flysheet waterproof dan jahitan kuat.\n\n5. Kemudahan Pemasangan - Pilih tenda yang mudah dipasang untuk menghemat waktu dan tenaga.', 
  1, 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1200&q=85', 1),
('Checklist Alat Camping Lengkap', 'checklist-alat-camping-lengkap',
 'Jangan sampai ada yang tertinggal! Berikut checklist alat camping yang perlu disiapkan:\n\n**Tempat Tinggal:**\n- Tenda dengan flysheet\n- Groundsheet/alas tenda\n- Sleeping bag\n- Matras/kasur angin\n\n**Penerangan:**\n- Senter/headlamp\n- Lampu camping\n- Baterai cadangan\n\n**Memasak:**\n- Kompor portable\n- Gas/bahan bakar\n- Alat masak (panci, wajan)\n- Alat makan\n- Korek api/lighter\n\n**Pakaian:**\n- Jaket tebal\n- Pakaian ganti\n- Jas hujan\n- Sepatu hiking\n\n**Lain-lain:**\n- P3K\n- Obat pribadi\n- Toiletries\n- Kantong sampah',
  1, 'https://images.unsplash.com/photo-1475483768296-6163e08872a1?auto=format&fit=crop&w=1200&q=85', 1),
('Glamping Minimalis: Camping Nyaman dengan Budget Terbatas', 'glamping-minimalis-budget',
 'Glamping tidak harus mahal! Berikut cara menikmati glamping minimalis dengan budget terbatas:\n\n**1. Sewa Peralatan**\nDaripada membeli, sewa peralatan camping berkualitas. Lebih hemat untuk pemula.\n\n**2. Pilih Lokasi Strategis**\nCari lokasi dekat fasilitas umum untuk mengurangi kebutuhan membawa peralatan banyak.\n\n**3. Fokus pada Kenyamanan Dasar**\nPrioritaskan: kasur nyaman, sleeping bag hangat, dan penerangan cukup.\n\n**4. Makanan Simple**\nMasak makanan sederhana atau bawa makanan siap saji untuk menghemat peralatan memasak.\n\n**5. Sharing dengan Teman**\nBagi biaya sewa dengan teman untuk lebih hemat.\n\n**6. Manfaatkan Paket**\nCari paket glamping yang sudah termasuk peralatan lengkap, biasanya lebih murah daripada sewa satuan.',
  1, 'https://images.unsplash.com/photo-1520984032042-162d526883e0?auto=format&fit=crop&w=1200&q=85', 1)");

echo "✅ SQLite Database created successfully!\n";
echo "📁 Location: " . $dbPath . "\n";
echo "📊 Tables: users, categories, equipment, bookings, cancellations, articles, staff_logs\n";
echo "👥 Demo users created with password: Admin#2026, Staff#2026, User#2026\n";
?>
