<?php
// Script to fix rewards - set is_active=1 and quantity_available=100 for all rewards
require __DIR__ . '/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'POST method required']);
    exit;
}

$password = $_POST['password'] ?? '';
// Simple security - change this password
if ($password !== 'fix_rewards_2024') {
    echo json_encode(['success' => false, 'message' => 'Invalid password']);
    exit;
}

try {
    $mysqli->begin_transaction();
    
    // Fix all rewards: set is_active=1 and quantity_available=100 if it's 0 or NULL
    $update_query = "UPDATE reward 
                     SET is_active = 1,
                         quantity_available = CASE 
                             WHEN quantity_available IS NULL OR quantity_available = 0 THEN 100
                             ELSE quantity_available
                         END
                     WHERE is_active IS NULL 
                        OR is_active = 0 
                        OR quantity_available IS NULL 
                        OR quantity_available = 0";
    
    $result = $mysqli->query($update_query);
    $affected = $mysqli->affected_rows;
    
    $mysqli->commit();
    
    echo json_encode([
        'success' => true,
        'message' => "Fixed $affected reward(s)",
        'affected_rows' => $affected
    ]);
    
} catch (Exception $e) {
    $mysqli->rollback();
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>

