<?php
// Simple script to add points to stefanchan32@gmail.com
require __DIR__ . '/db.php';

$email = 'stefanchan32@gmail.com';
$pointsToAdd = 100; // Change this number as needed
$reason = 'Test points addition';

echo "<h2>Adding Points to $email</h2>";

try {
    // Find user by email
    $stmt = $mysqli->prepare('SELECT user_id, first_name, last_name FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$user) {
        echo "<p style='color: red;'>❌ User not found with email: $email</p>";
        exit;
    }

    echo "<p>✅ User found: {$user['first_name']} {$user['last_name']} (ID: {$user['user_id']})</p>";

    $mysqli->begin_transaction();

    // Add points to wallet
    $stmt = $mysqli->prepare('UPDATE wallet SET current_balance = current_balance + ? WHERE user_id = ?');
    $stmt->bind_param('ii', $pointsToAdd, $user['user_id']);
    if (!$stmt->execute()) throw new Exception('Failed to update wallet');
    $stmt->close();

    // Update user total points
    $stmt = $mysqli->prepare('UPDATE users SET total_points = total_points + ? WHERE user_id = ?');
    $stmt->bind_param('ii', $pointsToAdd, $user['user_id']);
    if (!$stmt->execute()) throw new Exception('Failed to update user points');
    $stmt->close();

    // Create transaction record
    $transactionCode = 'MAN-' . strtoupper(bin2hex(random_bytes(4)));
    $stmt = $mysqli->prepare('INSERT INTO transactions (user_id, transaction_code, bottle_deposited, points_earned, transaction_date, qr_code_scanned, transaction_status) VALUES (?, ?, 0, ?, NOW(), ?, \'completed\')');
    $qrCode = 'MANUAL-' . $user['user_id'];
    $stmt->bind_param('isis', $user['user_id'], $transactionCode, $pointsToAdd, $qrCode);
    if (!$stmt->execute()) throw new Exception('Failed to create transaction');
    $stmt->close();

    // Create notification
    $notificationTitle = '💰 Points Added!';
    $notificationMessage = "You received $pointsToAdd points. Reason: $reason";
    
    $stmt = $mysqli->prepare('
        INSERT INTO notification (user_id, notification_type, title, message, sent_at, is_read, priority)
        VALUES (?, \'points\', ?, ?, NOW(), 0, \'high\')
    ');
    $stmt->bind_param('iss', $user['user_id'], $notificationTitle, $notificationMessage);
    $stmt->execute();
    $stmt->close();

    $mysqli->commit();

    echo "<p style='color: green;'>✅ Successfully added $pointsToAdd points!</p>";
    echo "<p><strong>Transaction Code:</strong> $transactionCode</p>";
    echo "<p><strong>Reason:</strong> $reason</p>";
    echo "<p><strong>Notification:</strong> High priority notification created</p>";

} catch (Exception $e) {
    $mysqli->rollback();
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

$mysqli->close();
?>
