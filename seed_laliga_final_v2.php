<?php
require_once 'api/config.php';

try {
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("TRUNCATE TABLE jugadores;");
    $pdo->exec("TRUNCATE TABLE coleccion;"); // FIXED NAME
    $pdo->exec("TRUNCATE TABLE alineaciones;");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

    echo "Tables truncated.\n";

    // ICONOS (Overall 92+)
    $iconos = [
        ['Kylian', 'Mbappé', 96, 'DEL', 'icono', 1, 1, 'fr', 'https://media.api-sports.io/football/players/276.png'],
        ['Lamine', 'Yamal', 93, 'EXT', 'icono', 1, 2, 'es', 'https://media.api-sports.io/football/players/335804.png'],
        ['Pedri', 'González', 92, 'MC', 'icono', 1, 2, 'es', 'https://media.api-sports.io/football/players/153.png'],
        ['Raphinha', '', 92, 'EXT', 'icono', 1, 2, 'br', 'https://media.api-sports.io/football/players/1141.png'],
        ['Vinícius', 'Jr.', 93, 'EXT', 'icono', 1, 1, 'br', 'https://media.api-sports.io/football/players/735.png']
    ];

    // ORO (85-91)
    $oros = [
        ['Thibaut', 'Courtois', 91, 'POR', 'oro', 1, 1, 'be', 'https://media.api-sports.io/football/players/731.png'],
        ['Jude', 'Bellingham', 91, 'MC', 'oro', 1, 1, 'en', 'https://media.api-sports.io/football/players/114.png'],
        ['Federico', 'Valverde', 88, 'MC', 'oro', 1, 1, 'uy', 'https://media.api-sports.io/football/players/732.png'],
        ['Antonio', 'Rüdiger', 87, 'DFC', 'oro', 1, 1, 'de', 'https://media.api-sports.io/football/players/2327.png'],
        ['Éder', 'Militão', 87, 'DFC', 'oro', 1, 1, 'br', 'https://media.api-sports.io/football/players/734.png'],
        ['Wojciech', 'Szczęsny', 87, 'POR', 'oro', 1, 2, 'pl', 'https://media.api-sports.io/football/players/541.png'],
        ['Jules', 'Koundé', 88, 'LTD', 'oro', 1, 2, 'fr', 'https://media.api-sports.io/football/players/142.png'],
        ['Jan', 'Oblak', 89, 'POR', 'oro', 1, 3, 'si', 'https://media.api-sports.io/football/players/157.png'],
        ['Antoine', 'Griezmann', 87, 'DEL', 'oro', 1, 3, 'fr', 'https://media.api-sports.io/football/players/164.png']
    ];

    $all = array_merge($iconos, $oros);

    $stmt = $pdo->prepare("INSERT INTO jugadores (id, nombre, apellido, overall, posicion, rareza, liga_id, equipo_id, pais_iso, imagen_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $id = 1;
    foreach ($all as $p) {
        array_unshift($p, $id++);
        $stmt->execute($p);
        echo "Inserted: {$p[1]} {$p[2]}\n";
    }

    // Give Alex (User 1) some cards
    $inv = $pdo->prepare("INSERT INTO coleccion (user_id, jugador_id, cantidad) VALUES (1, ?, 1)");
    for($i=1; $i<10; $i++) {
        $inv->execute([$i]);
    }

    echo "Finished seeding " . count($all) . " players.";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
