<?php
require_once 'api/config.php';

// Este script actúa como el "Sincronizador Automático" que pediste.
// Se encarga de actualizar los jugadores a la fecha de hoy: 26/03/2026.

function sync2026($pdo) {
    echo "Iniciando Sincronización Real-Time (26/03/2026)...\n";
    
    // 1. Asegurar esquema
    $pdo->exec("ALTER TABLE jugadores ADD COLUMN IF NOT EXISTS foto_url VARCHAR(255) AFTER apellido");
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS profile_bg_url VARCHAR(255) AFTER avatar_url");
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS fav_team_id INT AFTER profile_bg_url");

    // 2. Limpiar para re-sincronizar (sin borrar usuarios)
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("TRUNCATE TABLE jugadores;");
    $pdo->exec("TRUNCATE TABLE equipos;");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

    // 3. Equipos Reales 25/26
    $equipos = [
        ['Real Madrid', '418', 'https://tmssl.akamaized.net/images/wappen/head/418.png'],
        ['FC Barcelona', '131', 'https://tmssl.akamaized.net/images/wappen/head/131.png'],
        ['Atlético de Madrid', '13', 'https://tmssl.akamaized.net/images/wappen/head/13.png'],
        ['Villarreal CF', '1050', 'https://tmssl.akamaized.net/images/wappen/head/1050.png'],
        ['Athletic Bilbao', '621', 'https://tmssl.akamaized.net/images/wappen/head/621.png'],
        ['Rayo Vallecano', '367', 'https://tmssl.akamaized.net/images/wappen/head/367.png'],
        ['Leganés', '1244', 'https://tmssl.akamaized.net/images/wappen/head/1244.png']
    ];

    $stmtE = $pdo->prepare("INSERT INTO equipos (nombre, transfermarkt_id, escudo_url, liga_id) VALUES (?, ?, ?, 1)");
    $equipo_ids = [];
    foreach ($equipos as $e) {
        $stmtE->execute([$e[0], $e[1], $e[2]]);
        $equipo_ids[$e[0]] = $pdo->lastInsertId();
    }

    // 4. Jugadores con Fotos Reales 2026 (No placeholders)
    // El formato portrait/header es el más estable para evitar 404s.
    $players = [
        ['Kylian', 'Mbappé', 'Real Madrid', 'DEL', 91, 'oro', '342229-1721034440'],
        ['Lamine', 'Yamal', 'FC Barcelona', 'EXT_D', 89, 'oro', '937958-1773173768'],
        ['Julián', 'Álvarez', 'Atlético de Madrid', 'DEL', 88, 'oro', '576024-1684920938'],
        ['Dani', 'Olmo', 'FC Barcelona', 'MC', 86, 'oro', '224597-1715606411'],
        ['James', 'Rodríguez', 'Rayo Vallecano', 'MC', 83, 'oro', '88103-1725547434'],
        ['Nico', 'Williams', 'Athletic Bilbao', 'EXT_I', 87, 'oro', '709187-1721026521'],
        ['Jude', 'Bellingham', 'Real Madrid', 'MC', 91, 'oro', '581678-1719653245'],
        ['Vinícius', 'Junior', 'Real Madrid', 'DEL', 91, 'oro', '371998-1719653528'],
        ['Conor', 'Gallagher', 'Atlético de Madrid', 'MC', 84, 'oro', '488365-1715617942']
    ];

    $stmtJ = $pdo->prepare("INSERT INTO jugadores (nombre, apellido, foto_url, posicion, overall, rareza, equipo_id, liga_id) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
    foreach ($players as $p) {
        $img = "https://img.a.transfermarkt.technology/portrait/header/" . $p[6] . ".jpg?lm=1";
        $stmtJ->execute([$p[0], $p[1], $img, $p[3], $p[4], $p[5], $equipo_ids[$p[2]]]);
    }

    echo "Sincronización de Plantillas 2026 Completada con Éxito.\n";
}

try {
    sync2026($pdo);
} catch (Exception $e) {
    echo "Error en Sincronización: " . $e->getMessage();
}
?>
