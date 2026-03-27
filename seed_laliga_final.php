<?php
require_once 'api/config.php';

try {
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("TRUNCATE TABLE jugadores;");
    $pdo->exec("TRUNCATE TABLE inventario_jugadores;");
    $pdo->exec("TRUNCATE TABLE alineaciones;");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

    echo "Tables truncated.\n";

    // 1. ICONOS (Overall 92+)
    $iconos = [
        ['Kylian', 'Mbappé', 96, 'DEL', 'icono', 1, 1, 'fr', 'https://media.api-sports.io/football/players/276.png'],
        ['Lamine', 'Yamal', 93, 'EXT', 'icono', 1, 2, 'es', 'https://media.api-sports.io/football/players/335804.png'],
        ['Pedri', 'González', 92, 'MC', 'icono', 1, 2, 'es', 'https://media.api-sports.io/football/players/153.png'],
        ['Raphinha', '', 92, 'EXT', 'icono', 1, 2, 'br', 'https://media.api-sports.io/football/players/1141.png'],
        ['Vinicius', 'Jr.', 93, 'EXT', 'icono', 1, 1, 'br', 'https://media.api-sports.io/football/players/735.png']
    ];

    // 2. ORO (85-91)
    $oros = [
        // Madrid
        ['Thibaut', 'Courtois', 91, 'POR', 'oro', 1, 1, 'be', 'https://media.api-sports.io/football/players/731.png'],
        ['Jude', 'Bellingham', 91, 'MC', 'oro', 1, 1, 'en', 'https://media.api-sports.io/football/players/114.png'],
        ['Federico', 'Valverde', 88, 'MC', 'oro', 1, 1, 'uy', 'https://media.api-sports.io/football/players/732.png'],
        ['Antonio', 'Rüdiger', 87, 'DFC', 'oro', 1, 1, 'de', 'https://media.api-sports.io/football/players/2327.png'],
        ['Éder', 'Militão', 87, 'DFC', 'oro', 1, 1, 'br', 'https://media.api-sports.io/football/players/734.png'],
        ['Dani', 'Carvajal', 86, 'LTD', 'oro', 1, 1, 'es', 'https://media.api-sports.io/football/players/730.png'],
        ['Ferland', 'Mendy', 85, 'LTI', 'oro', 1, 1, 'fr', 'https://media.api-sports.io/football/players/733.png'],
        // Barça
        ['Wojciech', 'Szczęsny', 87, 'POR', 'oro', 1, 2, 'pl', 'https://media.api-sports.io/football/players/541.png'],
        ['Jules', 'Koundé', 88, 'LTD', 'oro', 1, 2, 'fr', 'https://media.api-sports.io/football/players/142.png'],
        ['Ronald', 'Araújo', 87, 'DFC', 'oro', 1, 2, 'uy', 'https://media.api-sports.io/football/players/139.png'],
        ['Alejandro', 'Balde', 86, 'LTI', 'oro', 1, 2, 'es', 'https://media.api-sports.io/football/players/244.png'],
        ['Frenkie', 'de Jong', 87, 'MC', 'oro', 1, 2, 'nl', 'https://media.api-sports.io/football/players/127.png'],
        ['Gavi', '', 86, 'MC', 'oro', 1, 2, 'es', 'https://media.api-sports.io/football/players/244.png'],
        ['Robert', 'Lewandowski', 89, 'DEL', 'oro', 1, 2, 'pl', 'https://media.api-sports.io/football/players/521.png'],
        ['Fermín', 'López', 85, 'MC', 'oro', 1, 2, 'es', 'https://media.api-sports.io/football/players/358045.png'],
        // Atleti
        ['Jan', 'Oblak', 89, 'POR', 'oro', 1, 3, 'si', 'https://media.api-sports.io/football/players/157.png'],
        ['José María', 'Giménez', 86, 'DFC', 'oro', 1, 3, 'uy', 'https://media.api-sports.io/football/players/160.png'],
        ['Marcos', 'Llorente', 85, 'MC', 'oro', 1, 3, 'es', 'https://media.api-sports.io/football/players/168.png'],
        ['Julián', 'Álvarez', 88, 'DEL', 'oro', 1, 3, 'ar', 'https://media.api-sports.io/football/players/103.png'],
        ['Antoine', 'Griezmann', 87, 'DEL', 'oro', 1, 3, 'fr', 'https://media.api-sports.io/football/players/164.png'],
        ['Alexander', 'Sørloth', 85, 'DEL', 'oro', 1, 3, 'no', 'https://media.api-sports.io/football/players/181.png']
    ];

    // 3. PLATA (78-84)
    $platas = [
        ['Unai', 'Simón', 84, 'POR', 'plata', 1, 5, 'es', ''],
        ['Dani', 'Vivian', 82, 'DFC', 'plata', 1, 5, 'es', ''],
        ['Nico', 'Williams', 84, 'EXT', 'plata', 1, 5, 'es', ''],
        ['Gorka', 'Guruzeta', 81, 'DEL', 'plata', 1, 5, 'es', ''],
        ['Oihan', 'Sancet', 83, 'MC', 'plata', 1, 5, 'es', ''],
        ['Álex', 'Remiro', 84, 'POR', 'plata', 1, 6, 'es', ''],
        ['Brais', 'Méndez', 83, 'MC', 'plata', 1, 6, 'es', ''],
        ['Luka', 'Sucic', 79, 'MC', 'plata', 1, 6, 'at', ''],
        ['Mikel', 'Oyarzabal', 84, 'DEL', 'plata', 1, 6, 'es', ''],
        ['Takefusa', 'Kubo', 84, 'EXT', 'plata', 1, 6, 'jp', ''],
        ['Yeremy', 'Pino', 81, 'EXT', 'plata', 1, 8, 'es', ''],
        ['Ayoze', 'Pérez', 82, 'DEL', 'plata', 1, 8, 'es', ''],
        ['Pepe', 'Reina', 78, 'POR', 'plata', 1, 8, 'es', ''],
        ['Álex', 'Baena', 83, 'EXT', 'plata', 1, 8, 'es', ''],
        ['Isco', 'Alarcón', 84, 'MC', 'plata', 1, 7, 'es', ''],
        ['Giovani', 'Lo Celso', 83, 'MC', 'plata', 1, 7, 'ar', ''],
        ['Antony', '', 79, 'EXT', 'plata', 1, 7, 'br', ''],
        ['Marc', 'Roca', 80, 'MC', 'plata', 1, 7, 'es', ''],
        ['Iago', 'Aspas', 84, 'DEL', 'plata', 1, 13, 'es', ''],
        ['Jesús', 'Navas', 80, 'LTD', 'plata', 1, 14, 'es', ''],
        ['Hugo', 'Duro', 81, 'DEL', 'plata', 1, 9, 'es', '']
    ];

    $all = array_merge($iconos, $oros, $platas);

    $stmt = $pdo->prepare("INSERT INTO jugadores (nombre, apellido, overall, posicion, rareza, liga_id, equipo_id, pais_iso, imagen_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    foreach ($all as $p) {
        $stmt->execute($p);
        echo "Inserted: {$p[0]} {$p[1]}\n";
    }

    echo "Finished seeding " . count($all) . " players.";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
