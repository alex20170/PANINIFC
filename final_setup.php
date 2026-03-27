<?php
require_once 'api/config.php';
try {
    echo "Running migrations...\n";
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS referrer_id INT NULL");
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS last_ad_reward TIMESTAMP NULL");
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS ad_rewards_today INT DEFAULT 0");
    try {
        $pdo->exec("ALTER TABLE users ADD CONSTRAINT fk_user_referrer FOREIGN KEY (referrer_id) REFERENCES users(id) ON DELETE SET NULL");
    } catch(Exception $e) { echo "Constraint might exist: " . $e->getMessage() . "\n"; }
    
    echo "Adding seed players for onboarding...\n";
    $players = [
        ['POR', 'Bronze POR', 60],
        ['DFC', 'Bronze DFC 1', 61],
        ['DFC', 'Bronze DFC 2', 61],
        ['LD', 'Bronze LD', 60],
        ['LI', 'Bronze LI', 60],
        ['MC', 'Bronze MC 1', 62],
        ['MC', 'Bronze MC 2', 62],
        ['MC', 'Bronze MC 3', 62],
        ['EXT_D', 'Bronze EXT_D', 63],
        ['EXT_I', 'Bronze EXT_I', 63],
        ['DEL', 'Bronze DEL', 64],
    ];
    foreach ($players as $p) {
        $pdo->prepare("INSERT IGNORE INTO jugadores (nombre, apellido, overall, posicion, rareza, liga_id, equipo_id, precio_monedas) VALUES (?, '', ?, ?, 'bronce', 1, 1, 200)")->execute([$p[1], $p[2], $p[0]]);
    }
    echo "Success!\n";
} catch (Exception $e) { echo "Error: " . $e->getMessage() . "\n"; }
?>
