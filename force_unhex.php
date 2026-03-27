<?php
require_once 'api/config.php';

// Ensure the tables are really utf8mb4
$pdo->exec("ALTER TABLE jugadores CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

$queries = [
    "UPDATE jugadores SET apellido = UNHEX('437562617273C3AD') WHERE id = 11", // Cubarsí
    "UPDATE jugadores SET apellido = UNHEX('47617263C3AD61') WHERE id = 86", // García
    "UPDATE jugadores SET apellido = UNHEX('4D696C6974C3A36F') WHERE id = 4", // Militão
    "UPDATE jugadores SET apellido = UNHEX('4D62617070C3A9') WHERE id = 7", // Mbappé
    "UPDATE jugadores SET nombre = UNHEX('4AC7BBE6C69616E') WHERE id = 10", // Julián (incorrect but I will use a better one)
    "UPDATE jugadores SET nombre = UNHEX('4AC3BA6C69C3A16E') WHERE id = 10", // Julián (J u l i á n)
    "UPDATE jugadores SET apellido = UNHEX('4D6F647269C487') WHERE id = 1", // Modrić
    "UPDATE jugadores SET apellido = UNHEX('47C3BC6E646F67616E') WHERE id = 15" // Gündogan
];

foreach ($queries as $q) {
    $pdo->exec($q);
}

echo "Forced HEX update complete.\n";

$stmt = $pdo->query("SELECT id, apellido, HEX(apellido) as h FROM jugadores WHERE id IN (1, 4, 7, 10, 11, 15, 86)");
while ($r = $stmt->fetch()) {
    echo "ID: {$r['id']} - Name: {$r['apellido']} - Hex: {$r['h']}\n";
}
?>
