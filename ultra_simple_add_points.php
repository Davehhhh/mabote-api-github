<?php
// Ultra-simple add points script - guaranteed to work
echo "<h2>Ultra-Simple Add Points</h2>";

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

// Show current wallet balance
$stmt = $mysqli->prepare('SELECT current_balance FROM wallet WHERE user_id = ?');
$stmt->bind_param('i', $user['user_id']);
$stmt->execute();
$wallet = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($wallet) {
    echo "<p><strong>Current Balance:</strong> " . $wallet['current_balance'] . " points</p>";
} else {
    echo "<p style='color: red;'>❌ No wallet found</p>";
    exit;
}

// Add points (simple approach)
$pointsToAdd = 25; // Small amount
$userId = $user['user_id'];

echo "<h3>Adding $pointsToAdd points...</h3>";

// Just update the wallet - no transaction record for now
$stmt = $mysqli->prepare('UPDATE wallet SET current_balance = current_balance + ? WHERE user_id = ?');
$stmt->bind_param('ii', $pointsToAdd, $userId);

if ($stmt->execute()) {
    $affected = $stmt->affected_rows;
    if ($affected > 0) {
        echo "<p style='color: green;'>✅ Successfully added $pointsToAdd points!</p>";
        
        // Show new balance
        $stmt = $mysqli->prepare('SELECT current_balance FROM wallet WHERE user_id = ?');
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $newWallet = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        
        if ($newWallet) {
            echo "<p><strong>New Balance:</strong> " . $newWallet['current_balance'] . " points</p>";
        }
    } else {
        echo "<p style='color: orange;'>⚠️ No rows updated</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Failed to update wallet: " . $stmt->error . "</p>";
}

$stmt->close();
$mysqli->close();

echo "<p><a href='?'>Add More Points</a></p>";
?>
