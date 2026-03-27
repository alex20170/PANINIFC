<?php
require_once 'api/config.php';
header('Content-Type: text/plain');

echo "🛠️ SEMILLERO DE CALIDAD - ALEJANDRO SIBAJA\n";
echo "Añadiendo jugadores Bronce y Plata para que los sobres funcionen...\n";

$equipos = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20];
$nombres = ['Jose', 'Antonio', 'Manuel', 'Francisco', 'David', 'Juan', 'Jose Luis', 'Javier', 'Jesus', 'Carlos'];
$apellidos = ['Garcia', 'Rodriguez', 'Gonzalez', 'Fernandez', 'Lopez', 'Martinez', 'Sanchez', 'Perez', 'Gomez', 'Martin'];
$posiciones = ['POR', 'LD', 'DFC', 'LI', 'MC', 'EXT_D', 'DEL', 'EXT_I'];

try {
    $pdo->beginTransaction();
    
    // Add 50 Bronze
    for ($i = 0; $i < 60; $i++) {
        $n = $nombres[array_rand($nombres)];
        $a = $apellidos[array_rand($apellidos)];
        $pos = $posiciones[array_rand($posiciones)];
        $eq = $equipos[array_rand($equipos)];
        $ovr = rand(60, 64);
        
        $pdo->prepare("INSERT INTO jugadores (nombre, apellido, overall, posicion, rareza, liga_id, equipo_id) VALUES (?, ?, ?, ?, 'bronce', 1, ?)")
            ->execute([$n, $a, $ovr, $pos, $eq]);
    }
    
    // Add 40 Silver
    for ($i = 0; $i < 50; $i++) {
        $n = $nombres[array_rand($nombres)];
        $a = $apellidos[array_rand($apellidos)];
        $pos = $posiciones[array_rand($posiciones)];
        $eq = $equipos[array_rand($equipos)];
        $ovr = rand(70, 74);
        
        $pdo->prepare("INSERT INTO jugadores (nombre, apellido, overall, posicion, rareza, liga_id, equipo_id) VALUES (?, ?, ?, ?, 'plata', 1, ?)")
            ->execute([$n, $a, $ovr, $pos, $eq]);
    }

    $pdo->commit();
    echo "✅ ÉXITO: Se han añadido 110 jugadores de base.\n";
    $count = $pdo->query("SELECT count(*) FROM jugadores")->fetchColumn();
    echo "TOTAL JUGADORES ACTUALMENTE: $count\n";

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    echo "❌ ERROR: " . $e->getMessage();
}
