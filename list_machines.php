<?php
// Suppress any HTML output
ob_start();
require __DIR__ . '/db.php';
ob_end_clean();

header('Content-Type: application/json');

try {
    // Get all machines with their status
    // Only show active machines (or all if you want to show maintenance/offline too)
    $stmt = $mysqli->prepare('
        SELECT 
            machine_id,
            location,
            status,
            COALESCE(fill_level, 0) as fill_level,
            COALESCE(battery_level, 100) as battery_level,
            created_at
        FROM machines
        WHERE status IN (\'active\', \'maintenance\', \'offline\')
        ORDER BY 
            CASE status
                WHEN \'active\' THEN 1
                WHEN \'maintenance\' THEN 2
                WHEN \'offline\' THEN 3
            END,
            location ASC
    ');
    
    if (!$stmt) {
        throw new Exception('Failed to prepare statement: ' . $mysqli->error);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $machines = [];
    while ($row = $result->fetch_assoc()) {
        // Map database status to app-friendly format
        $status = $row['status'];
        $machines[] = [
            'machine_id' => $row['machine_id'],
            'name' => $row['location'], // Use location as name
            'address' => $row['location'], // Can be enhanced with separate address field
            'status' => $status === 'active' ? 'online' : ($status === 'maintenance' ? 'maintenance' : 'offline'),
            'capacity' => (int)$row['fill_level'], // Use fill_level as capacity percentage
            'battery_level' => (int)$row['battery_level'],
            'lat' => null, // Can be added if you have coordinates in database
            'lng' => null, // Can be added if you have coordinates in database
        ];
    }
    $stmt->close();
    
    $response = [
        'success' => true,
        'message' => 'OK',
        'machines' => $machines,
        'count' => count($machines)
    ];
    
    echo json_encode($response, JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage(),
        'machines' => [],
        'count' => 0
    ], JSON_PRETTY_PRINT);
}
?>


