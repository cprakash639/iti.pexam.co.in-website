<?php
require_once 'config/database.php';

echo "Applying database updates...\n";

try {
    $pdo = getDBConnection();
    
    // Read the SQL file
    $sql = file_get_contents('config/setup_v4_updates.sql');
    
    // Execute the SQL
    $pdo->exec($sql);
    
    echo "Database updates applied successfully!\n";
} catch (Exception $e) {
    echo "Error applying updates: " . $e->getMessage() . "\n";
    exit(1);
}
