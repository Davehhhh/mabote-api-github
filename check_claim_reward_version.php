<?php
// Check which version of claim_reward.php is actually being executed
header('Content-Type: application/json');

$filePath = __DIR__ . '/claim_reward.php';
$fileExists = file_exists($filePath);
$fileContent = $fileExists ? file_get_contents($filePath) : null;

// Check for the INSERT statement
$hasOldCode = false;
$hasNewCode = false;
$insertLine = null;

if ($fileContent) {
    // Check for old code (redemption_code in INSERT)
    if (preg_match("/INSERT INTO redemption.*redemption_code/i", $fileContent)) {
        $hasOldCode = true;
    }
    
    // Check for new code (only user_id, reward_id, points_used, status)
    if (preg_match("/INSERT INTO redemption\s*\([^)]*user_id[^)]*reward_id[^)]*points_used[^)]*status[^)]*\)/i", $fileContent)) {
        $hasNewCode = true;
    }
    
    // Find the INSERT line
    $lines = explode("\n", $fileContent);
    foreach ($lines as $num => $line) {
        if (preg_match("/INSERT INTO redemption/i", $line)) {
            $insertLine = [
                'line_number' => $num + 1,
                'content' => trim($line)
            ];
            break;
        }
    }
    
    // Check version comment
    $versionMatch = preg_match("/Version:\s*([^\n]+)/i", $fileContent, $matches);
    $version = $versionMatch ? trim($matches[1]) : 'Not found';
}

echo json_encode([
    'file_path' => $filePath,
    'file_exists' => $fileExists,
    'file_size' => $fileExists ? filesize($filePath) : 0,
    'last_modified' => $fileExists ? date('Y-m-d H:i:s', filemtime($filePath)) : null,
    'version_comment' => $version ?? 'Not found',
    'has_old_code' => $hasOldCode,
    'has_new_code' => $hasNewCode,
    'insert_statement' => $insertLine,
    'recommendation' => $hasOldCode ? 'File still contains old code with redemption_code. Please update the file.' : ($hasNewCode ? 'File appears to be updated correctly.' : 'Could not determine code version.')
], JSON_PRETTY_PRINT);

