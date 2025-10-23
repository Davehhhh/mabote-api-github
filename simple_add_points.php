<?php
// Simple test to add points directly
echo "<h2>Simple Add Points Test</h2>";

// Database connection
$host = '127.0.0.1';
$port = 3306;
$username = 'root';
$password = '';
$database = 'mabote_db';

$mysqli = new mysqli($host, $username, $password, $database, $port);

if ($mysqli->connect_error) {
    echo "<p style='color: red;'>❌ Database connection failed: " . $mysqli->connect_error . "</p>";
    exit;
}

echo "<p style='color: green;'>✅ Database connected</p>";

// Find user
$email = 'stefanchan32@gmail.com';
$stmt = $mysqli->prepare('SELECT user_id, first_name, last_name FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    echo "<p style='color: red;'>❌ User not found</p>";
    exit;
}

echo "<p>✅ User found: {$user['first_name']} {$user['last_name']} (ID: {$user['user_id']})</p>";

// Add points
$pointsToAdd = 50;
$userId = $user['user_id'];

try {
    $mysqli->begin_transaction();
    
    // Add to wallet
    $stmt = $mysqli->prepare('UPDATE wallet SET current_balance = current_balance + ? WHERE user_id = ?');
    $stmt->bind_param('ii', $pointsToAdd, $userId);
    if (!$stmt->execute()) throw new Exception('Failed to update wallet');
    $stmt->close();
    
    // Create transaction
    $transactionCode = 'TEST-' . strtoupper(bin2hex(random_bytes(4)));
    $stmt = $mysqli->prepare('INSERT INTO transactions (user_id, transaction_code, bottle_deposited, points_earned, transaction_date, qr_code_scanned, transaction_status) VALUES (?, ?, 0, ?, NOW(), ?, \'completed\')');
    $qrCode = 'TEST-' . $userId . '-' . time(); // Add timestamp to make it unique
    $stmt->bind_param('isis', $userId, $transactionCode, $pointsToAdd, $qrCode);
    if (!$stmt->execute()) throw new Exception('Failed to create transaction');
    $stmt->close();
    
    // Create notification
    $stmt = $mysqli->prepare('INSERT INTO notification (user_id, notification_type, title, message, sent_at, is_read, priority) VALUES (?, \'points\', ?, ?, NOW(), 0, \'high\')');
    $title = '💰 Points Added!';
    $message = "You received $pointsToAdd points. Reason: Test";
    $stmt->bind_param('iss', $userId, $title, $message);
    $stmt->execute();
    $stmt->close();
    
    $mysqli->commit();
    
    echo "<p style='color: green;'>✅ Successfully added $pointsToAdd points!</p>";
    echo "<p><strong>Transaction Code:</strong> $transactionCode</p>";
    
} catch (Exception $e) {
    $mysqli->rollback();
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

$mysqli->close();
?>
