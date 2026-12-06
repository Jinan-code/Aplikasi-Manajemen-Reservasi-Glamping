CREATE DATABASE IF NOT EXISTS glamping_db;
USE glamping_db;

CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  email VARCHAR(255) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  role ENUM('user', 'staff', 'admin') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE categories (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE equipment (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  category_id INT,
  description TEXT,
  stock_total INT NOT NULL,
  daily_rate DECIMAL(10, 2) NOT NULL,
  image_url VARCHAR(500),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE bookings (
  id INT PRIMARY KEY AUTO_INCREMENT,
  booking_code VARCHAR(20) UNIQUE NOT NULL,
  user_id INT NOT NULL,
  equipment_id INT NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  quantity INT NOT NULL,
  total_price DECIMAL(10, 2) NOT NULL,
  has_insurance BOOLEAN DEFAULT FALSE,
  insurance_fee DECIMAL(10, 2) DEFAULT 0,
  status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
  payment_status ENUM('pending', 'paid', 'refunded') DEFAULT 'pending',
  contact_name VARCHAR(255),
  contact_email VARCHAR(255),
  contact_phone VARCHAR(20),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (equipment_id) REFERENCES equipment(id) ON DELETE CASCADE
);

CREATE TABLE cancellations (
  id INT PRIMARY KEY AUTO_INCREMENT,
  booking_id INT NOT NULL,
  reason TEXT,
  status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
  refund_amount DECIMAL(10, 2) DEFAULT 0,
  refund_percentage INT DEFAULT 0,
  admin_notes TEXT,
  requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  processed_at TIMESTAMP NULL,
  processed_by INT,
  FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
  FOREIGN KEY (processed_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE articles (
  id INT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) UNIQUE NOT NULL,
  content TEXT NOT NULL,
  author_id INT,
  image_url VARCHAR(500),
  published BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE staff_logs (
  id INT PRIMARY KEY AUTO_INCREMENT,
  staff_id INT NOT NULL,
  action VARCHAR(255) NOT NULL,
  details TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (staff_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO users (email, password, name, role) VALUES
('admin@demo.test', '$2a$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa', 'Admin User', 'admin'),
('staff@demo.test', '$2a$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa', 'Staff User', 'staff'),
('user@demo.test', '$2a$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa', 'Regular User', 'user');

INSERT INTO categories (name, description) VALUES
('Tenda', 'Berbagai jenis tenda untuk camping'),
('Peralatan Memasak', 'Peralatan memasak dan perlengkapan dapur'),
('Paket Glamping', 'Paket lengkap untuk glamping'),
('Kenyamanan Outdoor', 'Perlengkapan santai dan kenyamanan di alam'),
('Aksesori Camping', 'Aksesori tambahan untuk camping');

INSERT INTO equipment (name, category_id, description, stock_total, daily_rate, image_url) VALUES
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
('Cooler Box Portable', 5, 'Cooler box untuk menjaga minuman dan makanan tetap segar', 7, 55000, 'assets/images/cooler-box-portable.webp');

INSERT INTO articles (title, slug, content, author_id, image_url, published) VALUES
('Tips Memilih Tenda untuk Pemula', 'tips-memilih-tenda-untuk-pemula', 
 'Memilih tenda yang tepat adalah langkah penting untuk pengalaman camping yang menyenangkan. Berikut beberapa tips untuk pemula:\n\n1. Tentukan Kapasitas - Pilih tenda dengan kapasitas lebih dari jumlah orang yang akan menginap untuk kenyamanan ekstra.\n\n2. Perhatikan Musim - Tenda 3 season cocok untuk sebagian besar kondisi, sementara 4 season untuk kondisi ekstrem.\n\n3. Berat dan Ukuran - Pertimbangkan portabilitas jika harus dibawa hiking jauh.\n\n4. Material Berkualitas - Pastikan flysheet waterproof dan jahitan kuat.\n\n5. Kemudahan Pemasangan - Pilih tenda yang mudah dipasang untuk menghemat waktu dan tenaga.', 
  1, 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1200&q=85', TRUE),
('Checklist Alat Camping Lengkap', 'checklist-alat-camping-lengkap',
 'Jangan sampai ada yang tertinggal! Berikut checklist alat camping yang perlu disiapkan:\n\n**Tempat Tinggal:**\n- Tenda dengan flysheet\n- Groundsheet/alas tenda\n- Sleeping bag\n- Matras/kasur angin\n\n**Penerangan:**\n- Senter/headlamp\n- Lampu camping\n- Baterai cadangan\n\n**Memasak:**\n- Kompor portable\n- Gas/bahan bakar\n- Alat masak (panci, wajan)\n- Alat makan\n- Korek api/lighter\n\n**Pakaian:**\n- Jaket tebal\n- Pakaian ganti\n- Jas hujan\n- Sepatu hiking\n\n**Lain-lain:**\n- P3K\n- Obat pribadi\n- Toiletries\n- Kantong sampah',
  1, 'https://images.unsplash.com/photo-1475483768296-6163e08872a1?auto=format&fit=crop&w=1200&q=85', TRUE),
('Glamping Minimalis: Camping Nyaman dengan Budget Terbatas', 'glamping-minimalis-budget',
 'Glamping tidak harus mahal! Berikut cara menikmati glamping minimalis dengan budget terbatas:\n\n**1. Sewa Peralatan**\nDaripada membeli, sewa peralatan camping berkualitas. Lebih hemat untuk pemula.\n\n**2. Pilih Lokasi Strategis**\nCari lokasi dekat fasilitas umum untuk mengurangi kebutuhan membawa peralatan banyak.\n\n**3. Fokus pada Kenyamanan Dasar**\nPrioritaskan: kasur nyaman, sleeping bag hangat, dan penerangan cukup.\n\n**4. Makanan Simple**\nMasak makanan sederhana atau bawa makanan siap saji untuk menghemat peralatan memasak.\n\n**5. Sharing dengan Teman**\nBagi biaya sewa dengan teman untuk lebih hemat.\n\n**6. Manfaatkan Paket**\nCari paket glamping yang sudah termasuk peralatan lengkap, biasanya lebih murah daripada sewa satuan.',
  1, 'https://images.unsplash.com/photo-1520984032042-162d526883e0?auto=format&fit=crop&w=1200&q=85', TRUE);
