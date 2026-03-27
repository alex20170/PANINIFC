<?php
header('Content-Type: application/json');
$hosts = ['127.0.0.1', 'localhost', '[::1]'];
$results = [];
foreach ($hosts as $host) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=paninifc", "root", "");
        $results[$host] = "Success!";
    } catch (Exception $e) {
        $results[$host] = "Fail: " . $e->getMessage();
    }
}
echo json_encode($results);
?>
