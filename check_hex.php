<?php
require_once 'api/config.php';

$stmt = $pdo->prepare("SELECT id, apellido, HEX(apellido) as h FROM jugadores WHERE apellido LIKE 'Cubars%' OR apellido LIKE 'Garc%' OR apellido LIKE 'Milit%'");
$stmt->execute();
$data = $stmt->fetchAll();

header('Content-Type: text/plain; charset=utf-8');
foreach ($data as $r) {
    echo "ID: {$r['id']} - Name: {$r['apellido']} - Hex: {$r['h']}\n";
}
?>
