<?php
require_once 'api/config.php';
try {
    $pass = 'BOT_ACCOUNT';
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, monedas, is_pro) VALUES (?, ?, ?, 0, 0)");
    $stmt->execute(['BOT_MERCADO', 'bot@paninifc.com', $pass]);
    echo "Bot account created.";
} catch (Exception $e) {
    echo "Bot already exists or error: " . $e->getMessage();
}
?>
