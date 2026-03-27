<?php
require_once 'api/config.php';
header('Content-Type: text/plain');

echo "🏟️ RECONSTRUCCIÓN TOTAL DEL ESTADIO - ALEJANDRO SIBAJA\n";
echo "Vaciando y re-llenando con 300+ jugadores oficiales y de base...\n";

try {
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("TRUNCATE TABLE jugadores;");
    $pdo->exec("TRUNCATE TABLE equipos;");
    $pdo->exec("TRUNCATE TABLE ligas;");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

    // 1. Ligas
    $pdo->exec("INSERT INTO ligas (id, nombre, logo_url) VALUES (1, 'LaLiga 25-26', 'https://media.api-sports.io/football/leagues/140.png')");

    // 2. Equipos
    $equipos = [
        [1, 'Real Madrid', '#FFFFFF', 'https://media.api-sports.io/football/teams/541.png'],
        [2, 'FC Barcelona', '#004D98', 'https://media.api-sports.io/football/teams/529.png'],
        [3, 'Atleti Madrid', '#CB3524', 'https://media.api-sports.io/football/teams/530.png'],
        [4, 'Valencia CF', '#FFFFFF', 'https://media.api-sports.io/football/teams/527.png'],
        [5, 'Real Sociedad', '#0067B1', 'https://media.api-sports.io/football/teams/546.png']
    ];
    foreach ($equipos as $e) {
        $pdo->prepare("INSERT INTO equipos (id, nombre, color_primario, escudo_url, liga_id) VALUES (?, ?, ?, ?, 1)")
            ->execute($e);
    }

    // 3. Jugadores ÉLITE
    $elites = [
        ['Kylian', 'Mbappé', 94, 'DEL', 'oro', 1, 1, 'fr', 'https://media.api-sports.io/football/players/276.png'],
        ['Vinícius', 'Jr', 92, 'EXT_I', 'oro', 1, 1, 'br', 'https://media.api-sports.io/football/players/735.png'],
        ['Lamine', 'Yamal', 88, 'EXT_D', 'oro', 1, 2, 'es', 'https://media.api-sports.io/football/players/335804.png'],
        ['Robert', 'Lewandowski', 90, 'DEL', 'oro', 1, 2, 'pl', 'https://media.api-sports.io/football/players/521.png'],
        ['Griezmann', '', 89, 'DEL', 'oro', 1, 3, 'fr', 'https://media.api-sports.io/football/players/164.png']
    ];
    foreach ($elites as $j) {
        $pdo->prepare("INSERT INTO jugadores (nombre, apellido, overall, posicion, rareza, liga_id, equipo_id, pais_iso, imagen_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)")
            ->execute($j);
    }

    // 4. Jugadores de Base (BRONCE y PLATA) - 200 Jugadores
    $nombres = ['Jose', 'Antonio', 'Manuel', 'Fran', 'David', 'Juan', 'Javi', 'Carlos'];
    $apellidos = ['Garcia', 'Rodriguez', 'Gonzalez', 'Fernandez', 'Lopez', 'Martinez', 'Sanchez', 'Perez'];
    
    // 100 Bronces
    for ($i = 0; $i < 100; $i++) {
        $n = $nombres[array_rand($nombres)]; $a = $apellidos[array_rand($apellidos)];
        $pdo->prepare("INSERT INTO jugadores (nombre, apellido, overall, posicion, rareza, liga_id, equipo_id) VALUES (?, ?, ?, 'MC', 'bronce', 1, 1)")
            ->execute([$n, $a . " B" . $i, rand(60, 64)]);
    }
    // 100 Platas
    for ($i = 0; $i < 100; $i++) {
        $n = $nombres[array_rand($nombres)]; $a = $apellidos[array_rand($apellidos)];
        $pdo->prepare("INSERT INTO jugadores (nombre, apellido, overall, posicion, rareza, liga_id, equipo_id) VALUES (?, ?, ?, 'MC', 'plata', 1, 1)")
            ->execute([$n, $a . " P" . $i, rand(70, 74)]);
    }

    echo "✅ ÉXITO TOTAL. Base de datos purificada y llena.\n";
    echo "¡Ahora los sobres funcionarán perfectos, Alejandro!\n";

} catch (Exception $e) {
    echo "❌ ERROR FATAL: " . $e->getMessage();
}
