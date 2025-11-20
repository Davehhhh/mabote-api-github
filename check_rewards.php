<?php
// Diagnostic script to check rewards in database
require __DIR__ . '/db.php';

header('Content-Type: application/json');

try {
    // Get ALL rewards with their status
    $query = "SELECT 
        reward_id, 
        reward_name, 
        points_required,
        quantity_available,
        is_active,
        CASE 
            WHEN is_active IS NULL THEN 'NULL'
            WHEN is_active = 0 THEN '0 (Inactive)'
            WHEN is_active = 1 THEN '1 (Active)'
            ELSE 'Unknown'
        END as active_status,
        CASE 
            WHEN quantity_available IS NULL THEN 'NULL'
            WHEN quantity_available = 0 THEN '0 (Empty)'
            WHEN quantity_available > 0 THEN CONCAT(quantity_available, ' (Available)')
            ELSE 'Unknown'
        END as quantity_status,
        CASE 
            WHEN COALESCE(is_active, 0) = 1 AND COALESCE(quantity_available, 0) > 0 THEN 'YES'
            ELSE 'NO'
        END as visible_in_app
    FROM reward
    ORDER BY reward_id";
    
    $result = $mysqli->query($query);
    $rewards = [];
    $stats = [
        'total' => 0,
        'visible' => 0,
        'hidden' => 0,
        'null_active' => 0,
        'null_quantity' => 0,
        'zero_quantity' => 0,
        'inactive' => 0
    ];
    
    while ($row = $result->fetch_assoc()) {
        $rewards[] = $row;
        $stats['total']++;
        
        if ($row['visible_in_app'] == 'YES') {
            $stats['visible']++;
        } else {
            $stats['hidden']++;
            
            if ($row['is_active'] === null) $stats['null_active']++;
            if ($row['quantity_available'] === null) $stats['null_quantity']++;
            if ($row['quantity_available'] == 0) $stats['zero_quantity']++;
            if ($row['is_active'] == 0) $stats['inactive']++;
        }
    }
    
    echo json_encode([
        'success' => true,
        'stats' => $stats,
        'rewards' => $rewards,
        'message' => 'Diagnostic complete'
    ], JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
?>

