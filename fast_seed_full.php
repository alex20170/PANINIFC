<?php
require_once 'api/config.php';
header('Content-Type: text/plain');

echo "🏟️ SEMILLERO DEFINITIVO v8.2 - ALEJANDRO SIBAJA\n";

try {
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("TRUNCATE TABLE jugadores;");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

    // Ligas y Equipos ya deberían estar, pero aseguramos
    $pdo->exec("INSERT IGNORE INTO ligas (id, nombre, logo_url) VALUES (1, 'LaLiga 25-26', '')");
    $pdo->exec("INSERT IGNORE INTO equipos (id, nombre, liga_id) VALUES (1, 'Real Madrid', 1), (2, 'Barcelona', 1), (3, 'Atlético', 1)");

    $stmt = $pdo->prepare("INSERT INTO jugadores (nombre, apellido, overall, posicion, rareza, liga_id, equipo_id, imagen_url) VALUES (?, ?, ?, ?, ?, 1, ?, ?)");

    // 1. OROS (Cracks con Foto)
    $stmt->execute(['Kylian', 'Mbappé', 94, 'DEL', 'oro', 1, 'https://media.api-sports.io/football/players/276.png']);
    $stmt->execute(['Vinícius', 'Jr', 92, 'EXT_I', 'oro', 1, 'https://media.api-sports.io/football/players/735.png']);
    $stmt->execute(['Lamine', 'Yamal', 88, 'EXT_D', 'oro', 2, 'https://media.api-sports.io/football/players/335804.png']);
    $stmt->execute(['Jude', 'Bellingham', 91, 'MC', 'oro', 1, 'https://media.api-sports.io/football/players/114.png']);

    // 2. PLATAS (50 jugadores)
    for($i=1; $i<=50; $i++) {
        $stmt->execute(['Player', 'Silver '.$i, rand(70, 79), 'MC', 'plata', rand(1,3), '']);
    }

    // 3. BRONCES (50 jugadores) - CRUCIAL PARA EL SOBRE BÁSICO
    for($i=1; $i<=50; $i++) {
        $stmt->execute(['Player', 'Bronze '.$i, rand(60, 69), 'DFC', 'bronce', rand(1,3), '']);
    }
    
    // 4. ICONOS
    $stmt->execute(['Zinedine', 'Zidane', 96, 'MC', 'icono', 1, 'https://media.api-sports.io/football/players/icon_zidane.png']);

    echo "✅ ÉXITO: 100+ Jugadores inyectados (Bronce, Plata, Oro, Icono).\n";
    echo "¡Ahora los sobres funcionarán perfectos!\n";
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage();
}
