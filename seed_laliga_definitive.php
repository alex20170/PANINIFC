<?php
require_once 'api/config.php';

try {
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    
    $tables = ['jugadores', 'coleccion', 'mercado', 'equipos'];
    foreach ($tables as $t) {
        try {
            $pdo->exec("TRUNCATE TABLE $t;");
        } catch (Exception $e) {
            echo "Skipped Truncate $t: " . $e->getMessage() . "\n";
        }
    }
    
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

    echo "Tables truncated.\n";

    // 1. RE-INSERT TEAMS (Ensuring IDs 1, 2, 3 correspond to Madrid, Barca, Atleti)
    $pdo->exec("INSERT INTO equipos (id, nombre, liga_id, escudo_url, color_primario) VALUES 
    (1, 'Real Madrid', 1, 'https://media.api-sports.io/football/teams/541.png', '#FFFFFF'),
    (2, 'FC Barcelona', 1, 'https://media.api-sports.io/football/teams/529.png', '#004D98'),
    (3, 'Atleti Madrid', 1, 'https://media.api-sports.io/football/teams/530.png', '#CB3524')
    ON DUPLICATE KEY UPDATE nombre=VALUES(nombre), escudo_url=VALUES(escudo_url)");

    // 2. PLAYERS
    $players = [
        [1, 'Kylian', 'Mbappé', 96, 'DEL', 'icono', 1, 1, 'fr', 'https://media.api-sports.io/football/players/276.png'],
        [2, 'Lamine', 'Yamal', 93, 'EXT', 'icono', 1, 2, 'es', 'https://media.api-sports.io/football/players/335804.png'],
        [3, 'Pedri', 'González', 92, 'MC', 'icono', 1, 2, 'es', 'https://media.api-sports.io/football/players/153.png'],
        [4, 'Raphinha', '', 92, 'EXT', 'icono', 1, 2, 'br', 'https://media.api-sports.io/football/players/1141.png'],
        [5, 'Vinícius', 'Jr.', 93, 'EXT', 'icono', 1, 1, 'br', 'https://media.api-sports.io/football/players/735.png'],
        [6, 'Thibaut', 'Courtois', 91, 'POR', 'oro', 1, 1, 'be', 'https://media.api-sports.io/football/players/731.png'],
        [7, 'Jude', 'Bellingham', 91, 'MC', 'oro', 1, 1, 'en', 'https://media.api-sports.io/football/players/114.png'],
        [8, 'Jan', 'Oblak', 89, 'POR', 'oro', 1, 3, 'si', 'https://media.api-sports.io/football/players/157.png'],
        [9, 'Robert', 'Lewandowski', 89, 'DEL', 'oro', 1, 2, 'pl', 'https://media.api-sports.io/football/players/521.png']
    ];

    $stmt = $pdo->prepare("INSERT INTO jugadores (id, nombre, apellido, overall, posicion, rareza, liga_id, equipo_id, pais_iso, imagen_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($players as $p) {
        $stmt->execute($p);
        echo "Inserted: {$p[1]} {$p[2]}\n";
    }

    // 3. ASSIGN TO USER 27 (LALIGA 2026)
    $inv = $pdo->prepare("INSERT INTO coleccion (user_id, jugador_id, cantidad) VALUES (27, ?, 1)");
    for($i=1; $i<=count($players); $i++) {
        $inv->execute([$i]);
    }

    echo "Seeding complete.";

} catch (Exception $e) {
    echo "CRITICAL ERROR: " . $e->getMessage();
}
?>
