<?php
require_once 'api/config.php';

// Temporada 23-24 (terminando en 2024) y 24-25 (terminando en 2025)
// Transfermarkt saison_id/2025 = Temporada 2025/2026 (terminando en 2026)

$equipos = [
    ['Real Madrid', '418', 'https://tmssl.akamaized.net/images/wappen/head/418.png'],
    ['FC Barcelona', '131', 'https://tmssl.akamaized.net/images/wappen/head/131.png'],
    ['Atlético de Madrid', '13', 'https://tmssl.akamaized.net/images/wappen/head/13.png'],
    ['Villarreal CF', '1050', 'https://tmssl.akamaized.net/images/wappen/head/1050.png'],
    ['Athletic Bilbao', '621', 'https://tmssl.akamaized.net/images/wappen/head/621.png'],
    ['Real Sociedad', '681', 'https://tmssl.akamaized.net/images/wappen/head/681.png'],
    ['Real Betis', '150', 'https://tmssl.akamaized.net/images/wappen/head/150.png'],
    ['Valencia CF', '1049', 'https://tmssl.akamaized.net/images/wappen/head/1049.png'],
    ['Sevilla FC', '368', 'https://tmssl.akamaized.net/images/wappen/head/368.png'],
    ['Girona FC', '12321', 'https://tmssl.akamaized.net/images/wappen/head/12321.png'],
    ['RCD Espanyol', '714', 'https://tmssl.akamaized.net/images/wappen/head/714.png'],
    ['Rayo Vallecano', '367', 'https://tmssl.akamaized.net/images/wappen/head/367.png'],
    ['CA Osasuna', '331', 'https://tmssl.akamaized.net/images/wappen/head/331.png'],
    ['RCD Mallorca', '237', 'https://tmssl.akamaized.net/images/wappen/head/237.png'],
    ['Getafe CF', '3709', 'https://tmssl.akamaized.net/images/wappen/head/3709.png'],
    ['Leganés', '1244', 'https://tmssl.akamaized.net/images/wappen/head/1244.png'],
    ['Real Oviedo', '2497', 'https://tmssl.akamaized.net/images/wappen/head/2497.png'],
    ['Deportivo Alavés', '1108', 'https://tmssl.akamaized.net/images/wappen/head/1108.png'],
    ['Celta de Vigo', '940', 'https://tmssl.akamaized.net/images/wappen/head/940.png'],
    ['Real Valladolid', '366', 'https://tmssl.akamaized.net/images/wappen/head/366.png']
];

$jugadores_data = [
    // [EquipoName, Nombre, Apellido, Pos, Overall, Rareza, PortraitSlug]
    ['Real Madrid', 'Kylian', 'Mbappé', 'DEL', 91, 'oro', '342229-1721034440'],
    ['Real Madrid', 'Vinícius', 'Junior', 'EXT_I', 91, 'oro', '371998-1719653528'],
    ['Real Madrid', 'Jude', 'Bellingham', 'MC', 91, 'oro', '581678-1719653245'],
    ['Real Madrid', 'Fede', 'Valverde', 'MC', 89, 'oro', '369081-1731018042'],
    ['Real Madrid', 'Rodrygo', 'Goes', 'EXT_D', 88, 'oro', '412363-1719653495'],
    ['Real Madrid', 'Arda', 'Güler', 'MC', 80, 'plata', '861410-1719653372'],
    ['Real Madrid', 'Thibaut', 'Courtois', 'POR', 90, 'oro', '108390-1717280733'],
    
    ['FC Barcelona', 'Lamine', 'Yamal', 'EXT_D', 89, 'oro', '937958-1773173768'],
    ['FC Barcelona', 'Robert', 'Lewandowski', 'DEL', 90, 'oro', '38253-1760445524'],
    ['FC Barcelona', 'Dani', 'Olmo', 'MC', 86, 'oro', '224597-1715606411'],
    ['FC Barcelona', 'Pedri', 'González', 'MC', 88, 'oro', '411295-1729754479'],
    ['FC Barcelona', 'Raphinha', 'Belloli', 'EXT_I', 87, 'oro', '411237-1729771144'],
    ['FC Barcelona', 'Jules', 'Koundé', 'DFC', 86, 'oro', '411975-1702502639'],
    ['FC Barcelona', 'Pau', 'Cubarsí', 'DFC', 78, 'plata', '962110-1712779232'],
    
    ['Atlético de Madrid', 'Julián', 'Álvarez', 'DEL', 88, 'oro', '576024-1717281023'],
    ['Atlético de Madrid', 'Antoine', 'Griezmann', 'MC', 89, 'oro', '125781-1712128522'],
    ['Atlético de Madrid', 'Conor', 'Gallagher', 'MC', 84, 'oro', '488365-1715617942'],
    ['Atlético de Madrid', 'Alexander', 'Sørloth', 'DEL', 83, 'oro', '238223-1715618218'],
    ['Atlético de Madrid', 'Jan', 'Oblak', 'POR', 88, 'oro', '121106-1668183216'],
    ['Atlético de Madrid', 'Robin', 'Le Normand', 'DFC', 82, 'oro', '351079-1701294243'],
    
    ['Athletic Bilbao', 'Nico', 'Williams', 'EXT_I', 87, 'oro', '709187-1721026521'],
    ['Athletic Bilbao', 'Iñaki', 'Williams', 'DEL', 84, 'oro', '118287-1678802206'],
    
    ['Rayo Vallecano', 'James', 'Rodríguez', 'MC', 83, 'oro', '88103-1725547434'],
    ['Rayo Vallecano', 'Isi', 'Palazón', 'EXT_D', 80, 'plata', '253164-1678229871'],
    ['Rayo Vallecano', 'Dani', 'Cárdenas', 'POR', 77, 'plata', '397676-1720516584'],
    
    ['Leganés', 'Sébastien', 'Haller', 'DEL', 80, 'plata', '181375-1721034440'], // Mocking halls portrait from TM logic
    ['Leganés', 'Juan', 'Soriano', 'POR', 76, 'plata', '281861-1725287413'],
    
    ['Real Sociedad', 'Takefusa', 'Kubo', 'EXT_D', 85, 'oro', '405373-1678801968'],
    ['Real Sociedad', 'Martin', 'Zubimendi', 'MC', 86, 'oro', '312745-1712781480'],
    
    ['Real Madrid', 'Arda', 'Güler', 'MC', 80, 'plata', '861410-1719653372'],
    ['Real Madrid', 'Endrick', 'Felipe', 'DEL', 79, 'plata', '971570-1722283030'],
];

try {
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("TRUNCATE TABLE mercado;");
    $pdo->exec("TRUNCATE TABLE coleccion;");
    $pdo->exec("TRUNCATE TABLE equipos_usuario;");
    $pdo->exec("TRUNCATE TABLE jugadores;");
    $pdo->exec("TRUNCATE TABLE equipos;");
    $pdo->exec("TRUNCATE TABLE ligas;");
    $pdo->exec("TRUNCATE TABLE users;");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

    $pdo->beginTransaction();

    // Insertar Liga 2026/2027
    $pdo->prepare("INSERT INTO ligas (id, nombre, logo_url) VALUES (1, 'LaLiga EA Sports 25/26', 'https://tmssl.akamaized.net/images/logo/head/es1.png')")->execute();

    $stmtE = $pdo->prepare("INSERT INTO equipos (nombre, transfermarkt_id, escudo_url, liga_id) VALUES (?, ?, ?, 1)");
    $equipo_map = [];
    foreach ($equipos as $e) {
        $stmtE->execute([$e[0], $e[1], $e[2]]);
        $equipo_map[$e[0]] = $pdo->lastInsertId();
    }

    $stmtJ = $pdo->prepare("INSERT INTO jugadores (nombre, apellido, foto_url, posicion, overall, rareza, equipo_id, liga_id) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
    
    foreach ($jugadores_data as $j) {
        $img = "https://img.a.transfermarkt.technology/portrait/medium/" . $j[6] . ".jpg?lm=1";
        $stmtJ->execute([$j[1], $j[2], $img, $j[3], $j[4], $j[5], $equipo_map[$j[0]]]);
    }

    // Insertar el resto de jugadores genéricos para completar las plantillas
    foreach ($equipo_map as $name => $id) {
        $posiciones = ['POR', 'DFC', 'MC', 'DEL', 'LI', 'LD', 'EXT_I', 'EXT_D'];
        foreach ($posiciones as $p) {
            $stmtJ->execute(['Suplente', $name, 'https://ui-avatars.com/api/?name=' . $name . '&background=random', $p, mt_rand(65, 75), 'bronce', $id]);
        }
    }

    // Usuario Alex
    $pass = password_hash('admin123', PASSWORD_BCRYPT);
    $pdo->prepare("INSERT INTO users (username, email, password_hash, monedas, gemas, is_pro) VALUES ('Alex', 'alex@paninifc.com', ?, 50000, 100, 1)")
        ->execute([$pass]);
    $alex_id = $pdo->lastInsertId();

    // Starter pack real
    $starter_players = $pdo->query("SELECT id FROM jugadores WHERE rareza IN ('bronce', 'plata') ORDER BY RAND() LIMIT 22")->fetchAll(PDO::FETCH_COLUMN);
    $stmtC = $pdo->prepare("INSERT INTO coleccion (user_id, jugador_id, cantidad) VALUES (?, ?, 1)");
    foreach ($starter_players as $pid) { $stmtC->execute([$alex_id, $pid]); }

    $pdo->commit();
    echo "¡Base de Datos 25/26 (2026) Poblada con Fotos Reales! LISTO PARA ENSEÑAR.";

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    echo "Error: " . $e->getMessage();
}
?>
