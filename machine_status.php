<?php
require __DIR__ . '/db.php';

$body = json_body();
$sessionToken = trim($body['session_token'] ?? '');

if (!$sessionToken) {
    respond(false, 'session_token required');
}

// Check session status
$stmt = $mysqli->prepare('
    SELECT 
        ds.session_id,
        ds.status,
        ds.expires_at,
        ds.created_at,
        u.first_name,
        u.last_name,
        u.user_id
    FROM deposit_session ds
    JOIN users u ON ds.user_id = u.user_id
    WHERE ds.session_token = ? AND ds.expires_at > NOW()
    LIMIT 1
');
$stmt->bind_param('s', $sessionToken);
$stmt->execute();
$session = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$session) {
    respond(false, 'Invalid or expired session', [
        'machine_status' => 'locked',
        'message' => 'Please scan your QR code to unlock the machine'
    ]);
}

$isUnlocked = $session['status'] === 'open';
$timeRemaining = strtotime($session['expires_at']) - time();

respond(true, 'Session status retrieved', [
    'machine_status' => $isUnlocked ? 'unlocked' : 'locked',
    'session_status' => $session['status'],
    'user_name' => $session['first_name'] . ' ' . $session['last_name'],
    'user_id' => $session['user_id'],
    'time_remaining' => max(0, $timeRemaining),
    'expires_at' => $session['expires_at'],
    'message' => $isUnlocked 
        ? 'Machine is unlocked. You can deposit bottles now.'
        : 'Machine is locked. Please scan your QR code.'
]);
?>
