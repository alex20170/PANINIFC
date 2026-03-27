<?php
require_once 'api/config.php';

try {
    echo "Revisando tablas...\n";
    
    // Fix rate_limits table
    $pdo->exec("CREATE TABLE IF NOT EXISTS rate_limits (
        rl_key VARCHAR(100) PRIMARY KEY,
        hits INT DEFAULT 1,
        expires_at DATETIME
    )");
    echo "Tabla 'rate_limits' OK.\n";

    // Ensure users table has necessary columns
    $pdo->exec("ALTER TABLE users MODIFY COLUMN monedas INT DEFAULT 2000");
    echo "Tabla 'users' OK.\n";
    
    // Ensure coleccion table has unique constraint
    try {
        $pdo->exec("ALTER TABLE coleccion ADD UNIQUE KEY user_jugador (user_id, jugador_id)");
    } catch(Exception $e) { /* ignore if exists */ }
    echo "Tabla 'coleccion' OK.\n";

    // Create ofertas table if missing
    $pdo->exec("CREATE TABLE IF NOT EXISTS ofertas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id_vendedor INT,
        user_id_comprador INT,
        jugador_id INT,
        monedas INT,
        estado ENUM('pendiente', 'aceptada', 'rechazada') DEFAULT 'pendiente',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "Tabla 'ofertas' OK.\n";

    echo "\nBase de Datos Reparada Correctamente.";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
?>
