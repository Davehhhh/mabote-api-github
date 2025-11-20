<?php
// Clear PHP opcache to ensure latest code is loaded
header('Content-Type: application/json');

if (function_exists('opcache_reset')) {
    opcache_reset();
    echo json_encode([
        'success' => true,
        'message' => 'OPcache cleared successfully. Please try claiming a reward again.',
        'timestamp' => date('Y-m-d H:i:s')
    ], JSON_PRETTY_PRINT);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'OPcache is not enabled or function not available. Please restart Apache/PHP server manually.',
        'instructions' => 'Restart Apache in XAMPP/WAMP to clear cache'
    ], JSON_PRETTY_PRINT);
}

