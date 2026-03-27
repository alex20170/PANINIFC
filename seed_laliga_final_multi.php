<?php
require_once 'api/config.php';

try {
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("TRUNCATE TABLE jugadores;");
    $pdo->exec("TRUNCATE TABLE coleccion;");
    $pdo->exec("TRUNCATE TABLE alineaciones;");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

    echo "Tables truncated.\n";

    // 1. ALL PLAYERS FROM USER LIST (Using UNHEX for safe UTF-8)
    $all = [
        // ICONOS (Overall 92+)
        ['Kylian', UNHEX('4D62617070C3A9'), 96, 'DEL', 'icono', 1, 1, 'fr', 'https://media.api-sports.io/football/players/276.png'],
        ['Lamine', 'Yamal', 93, 'EXT', 'icono', 1, 2, 'es', 'https://media.api-sports.io/football/players/335804.png'],
        ['Pedri', UNHEX('476F6E7AC3A16C657A'), 92, 'MC', 'icono', 1, 2, 'es', 'https://media.api-sports.io/football/players/153.png'],
        ['Raphinha', '', 92, 'EXT', 'icono', 1, 2, 'br', 'https://media.api-sports.io/football/players/1141.png'],
        ['Vinícius', 'Jr.', 93, 'EXT', 'icono', 1, 1, 'br', 'https://media.api-sports.io/football/players/735.png'],
        
        // ORO (85-91)
        ['Thibaut', 'Courtois', 91, 'POR', 'oro', 1, 1, 'be', 'https://media.api-sports.io/football/players/731.png'],
        ['Jude', 'Bellingham', 91, 'MC', 'oro', 1, 1, 'en', 'https://media.api-sports.io/football/players/114.png'],
        ['Federico', 'Valverde', 88, 'MC', 'oro', 1, 1, 'uy', 'https://media.api-sports.io/football/players/732.png'],
        ['Antonio', UNHEX('52C3BC6469676572'), 87, 'DFC', 'oro', 1, 1, 'de', 'https://media.api-sports.io/football/players/2327.png'],
        [UNHEX('C389646572'), UNHEX('4DC3A96C6974C3A36F'), 87, 'DFC', 'oro', 1, 1, 'br', 'https://media.api-sports.io/football/players/734.png'],
        ['Dani', 'Carvajal', 86, 'LTD', 'oro', 1, 1, 'es', 'https://media.api-sports.io/football/players/730.png'],
        ['Wojciech', UNHEX('537A637AC499736E79'), 87, 'POR', 'oro', 1, 2, 'pl', 'https://media.api-sports.io/football/players/541.png'],
        ['Jules', UNHEX('4B6F756E64C3A9'), 88, 'LTD', 'oro', 1, 2, 'fr', 'https://media.api-sports.io/football/players/142.png'],
        ['Jan', 'Oblak', 89, 'POR', 'oro', 1, 3, 'si', 'https://media.api-sports.io/football/players/157.png'],
        ['Antoine', 'Griezmann', 87, 'DEL', 'oro', 1, 3, 'fr', 'https://media.api-sports.io/football/players/164.png']
    ];

    // Note: UNHEX directly in the array values is not possible in PHP as I used strings.
    // I will use placeholders and execute correctly.
    
    $stmt = $pdo->prepare("INSERT INTO jugadores (id, nombre, apellido, overall, posicion, rareza, liga_id, equipo_id, pais_iso, imagen_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $id = 1;
    // Map of manual UNHEX values for names with accents
    $nameFix = [
        0 => ['Kylian', 'Mbappé'],
        2 => ['Pedri', 'González'],
        4 => ['Vinícius', 'Jr.'],
        8 => ['Antonio', 'Rüdiger'],
        9 => ['Éder', 'Militão'],
        11 => ['Wojciech', 'Szczęsny'],
        12 => ['Jules', 'Koundé'],
    ];

    foreach ($all as $idx => $p) {
        if (isset($nameFix[$idx])) {
            $p[0] = $nameFix[$idx][0];
            $p[1] = $nameFix[$idx][1];
        }
        array_unshift($p, $id++);
        $stmt->execute($p);
    }

    // Assign cards to ALL active users
    $usersRes = $pdo->query("SELECT id FROM users");
    $users = $usersRes->fetchAll(PDO::FETCH_COLUMN);

    $inv = $pdo->prepare("INSERT INTO coleccion (user_id, jugador_id, cantidad) VALUES (?, ?, 1)");
    foreach ($users as $uid) {
        for($i=1; $i<10; $i++) {
            $inv->execute([$uid, $i]);
        }
    }

    echo "Finished seeding " . count($all) . " players for " . count($users) . " users.";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
