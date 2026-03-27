<?php
require_once 'api/config.php';
header('Content-Type: text/html; charset=utf-8');

echo "<h2>🔧 Generador de Acceso Maestro - Alejandro Sibaja</h2>";

$username = 'admin';
$password = 'admin123';
$email = 'admin@paninifc.com';
$coins = 1000000;
$gems = 10000;
$level = 99;
$is_pro = 1;

$password_hash = password_hash($password, PASSWORD_BCRYPT);

try {
    // 1. Check if user exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user) {
        // Update existing admin
        $stmt = $pdo->prepare("UPDATE users SET password_hash = ?, monedas = ?, gemas = ?, nivel = ?, is_pro = ? WHERE id = ?");
        $stmt->execute([$password_hash, $coins, $gems, $level, $is_pro, $user['id']]);
        echo "<p style='color: green;'>✅ Usuario [admin] ACTUALIZADO con éxito.</p>";
    } else {
        // Create new admin
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, monedas, gemas, nivel, is_pro) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$username, $email, $password_hash, $coins, $gems, $level, $is_pro]);
        $user_id = $pdo->lastInsertId();
        
        // Create initial team for admin
        $pdo->prepare("INSERT INTO equipos_usuario (user_id, nombre_equipo, formacion) VALUES (?, 'Dream Team Admin', '4-3-3')")
            ->execute([$user_id]);
            
        echo "<p style='color: green;'>✅ Usuario [admin] CREADO con éxito.</p>";
    }

    echo "<h3>Acceso Maestro:</h3>";
    echo "<ul>
            <li><b>Usuario:</b> $username</li>
            <li><b>Contraseña:</b> $password</li>
            <li><b>Poderes:</b> $coins Monedas, PRO Activo, Nivel $level</li>
          </ul>";
    echo "<p><i>Ya puedes entrar en el Login con estos datos. ¡Disfruta de tu imperio, Sibaja!</i></p>";

} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
