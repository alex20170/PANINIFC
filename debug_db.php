<?php
require_once 'api/config.php';
header('Content-Type: text/plain');

try {
    $count = $pdo->query("SELECT count(*) FROM jugadores")->fetchColumn();
    echo "JUGADORES EN LA DB: $count\n\n";
    
    if ($count == 0) {
        echo "LA TABLA ESTÁ VACÍA. EJECUTANDO AUTO-SEEDING DE EMERGENCIA...\n";
        
        $sqlPath = 'sql/seed_laliga_full_v3.sql';
        if (file_exists($sqlPath)) {
            $sql = file_get_contents($sqlPath);
            // Splitting is hard for big files, but I'll try executing it
            $pdo->exec($sql);
            echo "✅ SEEDING COMPLETADO CON ÉXITO.\n";
            $newCount = $pdo->query("SELECT count(*) FROM jugadores")->fetchColumn();
            echo "NUEVO CONTEO: $newCount\n";
        } else {
            echo "❌ NO SE ENCUENTRA EL ARCHIVO $sqlPath\n";
        }
    } else {
        echo "LA TABLA NO ESTÁ VACÍA. MUESTRA DE JUGADORES:\n";
        $players = $pdo->query("SELECT nombre, apellido, rareza FROM jugadores LIMIT 5")->fetchAll();
        foreach ($players as $p) {
            echo "- {$p['nombre']} {$p['apellido']} ({$p['rareza']})\n";
        }
    }
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage();
}
