<?php
require_once 'api/config.php';
try {
    $stmt = $pdo->query("SELECT 1");
    echo "Connection success!\n";
    $databases = $pdo->query("SHOW DATABASES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Databases: " . implode(", ", $databases) . "\n";
} catch (Exception $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
}
?>
