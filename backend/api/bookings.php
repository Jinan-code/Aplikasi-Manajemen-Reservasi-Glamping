<?php
require_once '../config/config_sqlite.php';

$conn = getDBConnection();

function generateBookingCode() {
    return 'BK' . time() . strtoupper(substr(uniqid(), -5));
}

function calculateRefund($booking, $daysUntilCheckIn) {
    if (!$booking['has_insurance']) {
        return ['refund_amount' => 0, 'refund_percentage' => 0];
    }
    
    $totalAmount = $booking['total_price'] + $booking['insurance_fee'];
    
    if ($daysUntilCheckIn > 3) {
        return ['refund_amount' => $totalAmount, 'refund_percentage' => 100];
    } else {
        return ['refund_amount' => $totalAmount * 0.5, 'refund_percentage' => 50];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_GET['action'])) {
    // Create booking
    $user = authenticate();
    $data = getRequestData();
    $startDateValue = DateTime::createFromFormat('Y-m-d', $data['start_date'] ?? '');
    $endDateValue = DateTime::createFromFormat('Y-m-d', $data['end_date'] ?? '');
    if (!$startDateValue || !$endDateValue || $endDateValue < $startDateValue || $startDateValue < new DateTime('today')) {
        sendJSON(['message' => 'Rentang tanggal tidak valid'], 400);
    }
    if (!isset($data['quantity']) || filter_var($data['quantity'], FILTER_VALIDATE_INT) === false || (int) $data['quantity'] < 1) {
        sendJSON(['message' => 'Jumlah unit harus minimal 1'], 400);
    }
    foreach (['contact_name', 'contact_email', 'contact_phone'] as $field) {
        if (empty(trim((string) ($data[$field] ?? '')))) sendJSON(['message' => 'Data kontak wajib diisi'], 400);
    }
    
    // Get equipment
    $stmt = $conn->prepare("SELECT * FROM equipment WHERE id = ?");
    $stmt->execute([$data['equipment_id']]);
    $equipment = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$equipment) {
        sendJSON(['message' => 'Equipment not found'], 404);
    }
    
    // Check availability
    $stmt = $conn->prepare("
        SELECT SUM(quantity) as booked
        FROM bookings
        WHERE equipment_id = ?
          AND status IN ('pending', 'confirmed')
          AND NOT (end_date < ? OR start_date > ?)
    ");
    $stmt->execute([$data['equipment_id'], $data['start_date'], $data['end_date']]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $booked = $result['booked'] ?? 0;
    $available = $equipment['stock_total'] - $booked;
    
    if ($available < $data['quantity']) {
        sendJSON(['message' => 'Stok tidak mencukupi', 'available' => $available], 400);
    }
    
    // Calculate price
    $startDate = new DateTime($data['start_date']);
    $endDate = new DateTime($data['end_date']);
    $days = $startDate->diff($endDate)->days;
    if ($days == 0) $days = 1;
    
    $totalPrice = $equipment['daily_rate'] * $data['quantity'] * $days;
    $insuranceFee = ($data['has_insurance'] ?? false) ? $totalPrice * 0.05 : 0;
    
    $bookingCode = generateBookingCode();
    
    // Insert booking
    
    // Insert booking
    $stmt = $conn->prepare("
        INSERT INTO bookings 
        (booking_code, user_id, equipment_id, start_date, end_date, quantity, total_price, has_insurance, insurance_fee, status, payment_status, contact_name, contact_email, contact_phone) 
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'pending', ?, ?, ?)
    ");
    $stmt->execute([
        $bookingCode,
        $user['id'],
        $data['equipment_id'],
        $data['start_date'],
        $data['end_date'],
        $data['quantity'],
        $totalPrice,
        $data['has_insurance'] ?? false,
        $insuranceFee,
        $data['contact_name'],
        $data['contact_email'],
        $data['contact_phone']
    ]);
    
    sendJSON([
        'message' => 'Booking berhasil',
        'booking_code' => $bookingCode,
        'booking_id' => $conn->lastInsertId(),
        'total_price' => $totalPrice,
        'insurance_fee' => $insuranceFee
    ], 201);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_GET['action'] ?? '') === 'confirm') {
    $user = authenticate();
    requireRole($user, 'staff', 'admin');
    $data = getRequestData();
    $stmt = $conn->prepare("UPDATE bookings SET status = 'confirmed', payment_status = 'pending' WHERE id = ? AND status = 'pending'");
    $stmt->execute([$data['booking_id'] ?? 0]);
    if (!$stmt->rowCount()) sendJSON(['message' => 'Booking tidak ditemukan atau sudah diproses'], 400);
    $log = $conn->prepare('INSERT INTO staff_logs (staff_id, action, details) VALUES (?, ?, ?)');
    $log->execute([$user['id'], 'CONFIRM_BOOKING', 'Confirmed booking ID: ' . $data['booking_id']]);
    sendJSON(['message' => 'Booking dikonfirmasi']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_GET['action'] ?? '') === 'condition') {
    $user = authenticate();
    requireRole($user, 'staff', 'admin');
    $data = getRequestData();
    $stmt = $conn->prepare('UPDATE bookings SET checkout_condition = ?, return_condition = ?, damage_notes = ?, replacement_fee = ? WHERE id = ?');
    $stmt->execute([$data['checkout_condition'] ?? 'baik', $data['return_condition'] ?? null, $data['damage_notes'] ?? '', $data['replacement_fee'] ?? 0, $data['booking_id'] ?? 0]);
    $log = $conn->prepare('INSERT INTO staff_logs (staff_id, action, details) VALUES (?, ?, ?)');
    $log->execute([$user['id'], 'UPDATE_EQUIPMENT_CONDITION', 'Updated condition for booking ID: ' . $data['booking_id']]);
    sendJSON(['message' => 'Kondisi alat tersimpan']);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'check') {
    // Check booking
    $bookingCode = $_GET['booking_code'] ?? '';
    $email = $_GET['email'] ?? '';
    
    $stmt = $conn->prepare("
        SELECT b.*, e.name as equipment_name, e.description as equipment_description
        FROM bookings b
        JOIN equipment e ON b.equipment_id = e.id
        WHERE b.booking_code = ? AND (b.contact_email = ? OR b.contact_phone = ?)
    ");
    $stmt->execute([$bookingCode, $email, $email]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$booking) {
        sendJSON(['message' => 'Booking tidak ditemukan'], 404);
    }
    
    sendJSON($booking);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'my-bookings') {
    // Get user bookings
    $user = authenticate();
    
    $stmt = $conn->prepare("
        SELECT b.*, e.name as equipment_name, c.status as cancellation_status, c.refund_amount
        FROM bookings b
        JOIN equipment e ON b.equipment_id = e.id
        LEFT JOIN cancellations c ON b.id = c.booking_id
        WHERE b.user_id = ?
        ORDER BY b.created_at DESC
    ");
    $stmt->execute([$user['id']]);
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    sendJSON($bookings);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'all') {
    // Get all bookings (staff/admin)
    $user = authenticate();
    requireRole($user, 'staff', 'admin');
    
    $stmt = $conn->query("
        SELECT b.*, e.name as equipment_name, u.name as user_name, u.email as user_email
        FROM bookings b
        JOIN equipment e ON b.equipment_id = e.id
        JOIN users u ON b.user_id = u.id
        ORDER BY b.created_at DESC
    ");
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    sendJSON($bookings);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'today') {
    // Get today's bookings
    $user = authenticate();
    requireRole($user, 'staff', 'admin');
    
    $today = date('Y-m-d');
    $stmt = $conn->prepare("
        SELECT b.*, e.name as equipment_name, u.name as user_name
        FROM bookings b
        JOIN equipment e ON b.equipment_id = e.id
        JOIN users u ON b.user_id = u.id
        WHERE DATE(b.created_at) = ? AND b.status IN ('pending', 'confirmed')
    ");
    $stmt->execute([$today]);
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    sendJSON($bookings);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'cancel') {
    // Request cancellation
    $user = authenticate();
    $data = getRequestData();
    
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->execute([$data['booking_id'], $user['id']]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$booking) {
        sendJSON(['message' => 'Booking not found'], 404);
    }
    
    if ($booking['status'] === 'cancelled') {
        sendJSON(['message' => 'Booking sudah dibatalkan'], 400);
    }
    
    // Check existing cancellation
    $stmt = $conn->prepare("SELECT id FROM cancellations WHERE booking_id = ?");
    $stmt->execute([$data['booking_id']]);
    if ($stmt->fetch()) {
        sendJSON(['message' => 'Permintaan pembatalan sudah ada'], 400);
    }
    
    // Calculate refund
    $startDate = new DateTime($booking['start_date']);
    $now = new DateTime();
    $daysUntil = $now->diff($startDate)->days;
    
    $refund = calculateRefund($booking, $daysUntil);
    
    // Insert cancellation
    $stmt = $conn->prepare("
        INSERT INTO cancellations (booking_id, reason, refund_amount, refund_percentage) 
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([
        $data['booking_id'],
        $data['reason'],
        $refund['refund_amount'],
        $refund['refund_percentage']
    ]);
    
    sendJSON([
        'message' => 'Permintaan pembatalan dikirim',
        'refund_amount' => $refund['refund_amount'],
        'refund_percentage' => $refund['refund_percentage']
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'pending-cancellations') {
    // Get pending cancellations
    $user = authenticate();
    requireRole($user, 'staff', 'admin');
    
    $stmt = $conn->query("
        SELECT c.*, b.booking_code, b.start_date, b.end_date, b.total_price,
               e.name as equipment_name, u.name as user_name
        FROM cancellations c
        JOIN bookings b ON c.booking_id = b.id
        JOIN equipment e ON b.equipment_id = e.id
        JOIN users u ON b.user_id = u.id
        WHERE c.status = 'pending'
        ORDER BY c.requested_at DESC
    ");
    $cancellations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    sendJSON($cancellations);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'process-cancellation') {
    // Process cancellation
    $user = authenticate();
    requireRole($user, 'staff', 'admin');
    
    $data = getRequestData();
    
    $stmt = $conn->prepare("SELECT * FROM cancellations WHERE id = ?");
    $stmt->execute([$data['cancellation_id']]);
    $cancellation = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$cancellation) {
        sendJSON(['message' => 'Cancellation not found'], 404);
    }
    
    // Update cancellation
    $stmt = $conn->prepare("
        UPDATE cancellations 
         SET status = ?, admin_notes = ?, processed_at = CURRENT_TIMESTAMP, processed_by = ? 
        WHERE id = ?
    ");
    $stmt->execute([
        $data['status'],
        $data['admin_notes'] ?? '',
        $user['id'],
        $data['cancellation_id']
    ]);
    
    // Update booking if approved
    if (!in_array($data['status'] ?? '', ['approved', 'rejected'], true)) {
        sendJSON(['message' => 'Status pembatalan tidak valid'], 400);
    }
    if ($data['status'] === 'approved') {
        $stmt = $conn->prepare("UPDATE bookings SET status = 'cancelled', payment_status = 'refunded' WHERE id = ?");
        $stmt->execute([$cancellation['booking_id']]);
    }
    
    // Notify user
    $stmt = $conn->prepare("SELECT user_id, booking_code, contact_email FROM bookings WHERE id = ?");
    $stmt->execute([$cancellation['booking_id']]);
    $b = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($b) {
        $msg = $data['status'] === 'approved' 
            ? "Pembatalan booking {$b['booking_code']} disetujui" 
            : "Pembatalan booking {$b['booking_code']} ditolak";
        notifyUser($conn, $b['user_id'], $cancellation['booking_id'], 'CANCELLATION_' . strtoupper($data['status']), $msg, $b['contact_email']);
    }
    
    // Log action
    $stmt = $conn->prepare("INSERT INTO staff_logs (staff_id, action, details) VALUES (?, ?, ?)");
    $stmt->execute([
        $user['id'],
        'PROCESS_CANCELLATION',
        $data['status'] . " cancellation ID: " . $data['cancellation_id']
    ]);
    
    sendJSON(['message' => 'Cancellation processed']);
}

// --- NEW FEATURES ---

function notifyUser($conn, $userId, $bookingId, $type, $message, $email = null) {
    try {
        $stmt = $conn->prepare("INSERT INTO notifications (user_id, booking_id, type, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $bookingId, $type, $message]);
    } catch (Exception $e) {}
    if ($email) {
        @mail($email, "Glamping Paradise - " . $type, $message, "From: noreply@glampingparadise.local\r\nContent-Type: text/plain; charset=UTF-8");
    }
}

// Reschedule booking (user)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_GET['action'] ?? '') === 'reschedule') {
    $user = authenticate();
    $data = getRequestData();
    $bookingId = (int)($data['booking_id'] ?? 0);
    $startDateValue = DateTime::createFromFormat('Y-m-d', $data['start_date'] ?? '');
    $endDateValue = DateTime::createFromFormat('Y-m-d', $data['end_date'] ?? '');
    if (!$startDateValue || !$endDateValue || $endDateValue < $startDateValue || $startDateValue < new DateTime('today')) {
        sendJSON(['message' => 'Rentang tanggal tidak valid'], 400);
    }
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->execute([$bookingId, $user['id']]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$booking) sendJSON(['message' => 'Booking tidak ditemukan'], 404);
    if (!in_array($booking['status'], ['pending', 'confirmed'], true)) sendJSON(['message' => 'Booking tidak dapat dijadwal ulang'], 400);

    $stmt = $conn->prepare("SELECT stock_total FROM equipment WHERE id = ?");
    $stmt->execute([$booking['equipment_id']]);
    $equipment = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$equipment) sendJSON(['message' => 'Equipment not found'], 404);

    $stmt = $conn->prepare("
        SELECT SUM(quantity) as booked FROM bookings
        WHERE equipment_id = ? AND status IN ('pending','confirmed') AND id <> ?
          AND NOT (end_date < ? OR start_date > ?)
    ");
    $stmt->execute([$booking['equipment_id'], $bookingId, $data['start_date'], $data['end_date']]);
    $booked = (int)($stmt->fetch(PDO::FETCH_ASSOC)['booked'] ?? 0);
    $available = (int)$equipment['stock_total'] - $booked;
    if ($available < (int)$booking['quantity']) sendJSON(['message' => 'Stok tidak mencukupi', 'available' => $available], 400);

    $start = new DateTime($data['start_date']);
    $end = new DateTime($data['end_date']);
    $days = $start->diff($end)->days; if ($days == 0) $days = 1;
    $totalPrice = $booking['daily_rate'] ? $booking['daily_rate'] * $booking['quantity'] * $days : $booking['total_price'];
    // use equipment daily_rate
    $stmt = $conn->prepare("SELECT daily_rate FROM equipment WHERE id = ?");
    $stmt->execute([$booking['equipment_id']]);
    $rate = (float)$stmt->fetchColumn();
    $totalPrice = $rate * (int)$booking['quantity'] * $days;
    $insuranceFee = $booking['has_insurance'] ? $totalPrice * 0.05 : 0;

    $stmt = $conn->prepare("UPDATE bookings SET start_date = ?, end_date = ?, total_price = ?, insurance_fee = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
    $stmt->execute([$data['start_date'], $data['end_date'], $totalPrice, $insuranceFee, $bookingId]);

    notifyUser($conn, $user['id'], $bookingId, 'RESCHEDULE', "Booking {$booking['booking_code']} dijadwal ulang ke {$data['start_date']} - {$data['end_date']}", $booking['contact_email']);
    sendJSON(['message' => 'Booking berhasil dijadwal ulang', 'total_price' => $totalPrice, 'insurance_fee' => $insuranceFee]);
}

// Upload payment proof (user)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_GET['action'] ?? '') === 'payment-proof') {
    $user = authenticate();
    $bookingId = (int)($_POST['booking_id'] ?? $_GET['booking_id'] ?? 0);
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->execute([$bookingId, $user['id']]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$booking) sendJSON(['message' => 'Booking tidak ditemukan'], 404);

    if (!isset($_FILES['proof']) || $_FILES['proof']['error'] !== UPLOAD_ERR_OK) {
        sendJSON(['message' => 'File bukti pembayaran wajib diupload'], 400);
    }
    $file = $_FILES['proof'];
    if ($file['size'] > 5 * 1024 * 1024) sendJSON(['message' => 'Ukuran file maksimal 5MB'], 400);
    $allowed = ['image/jpeg','image/png','image/webp','application/pdf'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, $allowed, true)) sendJSON(['message' => 'Format file tidak didukung'], 400);

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    if (!$ext) { $ext = ($mime === 'application/pdf') ? 'pdf' : 'jpg'; }
    $filename = 'payment_' . $bookingId . '_' . time() . '.' . $ext;
    $target = __DIR__ . '/../uploads/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $target)) sendJSON(['message' => 'Gagal menyimpan file'], 500);

    $stmt = $conn->prepare("UPDATE bookings SET payment_proof = ?, payment_status = 'pending', updated_at = CURRENT_TIMESTAMP WHERE id = ?");
    $stmt->execute([$filename, $bookingId]);

    notifyUser($conn, $user['id'], $bookingId, 'PAYMENT_PROOF', "Bukti pembayaran untuk booking {$booking['booking_code']} telah diupload", $booking['contact_email']);
    sendJSON(['message' => 'Bukti pembayaran berhasil diupload', 'file' => $filename]);
}

// Mark payment paid (staff/admin)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_GET['action'] ?? '') === 'mark-paid') {
    $user = authenticate();
    requireRole($user, 'staff', 'admin');
    $data = getRequestData();
    $bookingId = (int)($data['booking_id'] ?? 0);
    $stmt = $conn->prepare("UPDATE bookings SET payment_status = 'paid', updated_at = CURRENT_TIMESTAMP WHERE id = ?");
    $stmt->execute([$bookingId]);
    if (!$stmt->rowCount()) sendJSON(['message' => 'Booking tidak ditemukan'], 404);
    $stmt = $conn->prepare("SELECT user_id, booking_code, contact_email FROM bookings WHERE id = ?");
    $stmt->execute([$bookingId]);
    $b = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($b) notifyUser($conn, $b['user_id'], $bookingId, 'PAYMENT_CONFIRMED', "Pembayaran booking {$b['booking_code']} telah dikonfirmasi", $b['contact_email']);
    $log = $conn->prepare('INSERT INTO staff_logs (staff_id, action, details) VALUES (?, ?, ?)');
    $log->execute([$user['id'], 'MARK_PAID', 'Marked paid booking ID: ' . $bookingId]);
    sendJSON(['message' => 'Pembayaran dikonfirmasi']);
}

// Get notifications (user)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'notifications') {
    $user = authenticate();
    $stmt = $conn->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY sent_at DESC LIMIT 50");
    $stmt->execute([$user['id']]);
    sendJSON($stmt->fetchAll(PDO::FETCH_ASSOC));
}

// Ticket detail (already via check, but ensure equipment_image)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'ticket') {
    $code = $_GET['booking_code'] ?? '';
    $email = $_GET['email'] ?? '';
    $stmt = $conn->prepare("SELECT b.*, e.name as equipment_name, e.image_url as equipment_image, e.description as equipment_description FROM bookings b JOIN equipment e ON b.equipment_id = e.id WHERE b.booking_code = ? AND (b.contact_email = ? OR b.contact_phone = ?)");
    $stmt->execute([$code, $email, $email]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$booking) sendJSON(['message' => 'Booking tidak ditemukan'], 404);
    sendJSON($booking);
}

?>
