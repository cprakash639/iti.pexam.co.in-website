<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once 'config/database.php';

echo "<h2>Database Cleanup Tool</h2>";

try {
    $pdo = getDBConnection();

    // 1. Cleanup Schemes
    echo "<h3>Cleaning up Schemes...</h3>";
    $sql = "
        DELETE t1 FROM schemes t1
        INNER JOIN schemes t2 
        WHERE t1.id > t2.id AND t1.name = t2.name;
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    echo "Deleted " . $stmt->rowCount() . " duplicate schemes.<br>";

    // 2. Add Unique Index to Schemes if not exists
    echo "Adding UNIQUE index to schemes(name)...<br>";
    try {
        $pdo->exec("ALTER TABLE schemes ADD UNIQUE INDEX idx_name (name)");
        echo "Index added successfully.<br>";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate key') !== false) {
            echo "Index creation failed (duplicates still exist?): " . $e->getMessage() . "<br>";
        } elseif (strpos($e->getMessage(), 'Duplicate key name') !== false) {
             echo "Index already exists.<br>";
        } else {
            echo "Notice: " . $e->getMessage() . "<br>";
        }
    }

    // 3. Cleanup Homepage Sliders (Duplicate Titles?)
    echo "<h3>Cleaning up Sliders (by Title)...</h3>";
    $sql = "
        DELETE t1 FROM homepage_sliders t1
        INNER JOIN homepage_sliders t2 
        WHERE t1.id > t2.id AND t1.title = t2.title;
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    echo "Deleted " . $stmt->rowCount() . " duplicate sliders.<br>";

    echo "<h3>Cleanup Complete!</h3>";
    echo "<p>Please reload the homepage to verify.</p>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
