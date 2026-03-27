<?php
require_once 'api/config.php';

try {
    // 1. Convert database and tables to utf8mb4
    $pdo->exec("ALTER DATABASE paninifc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("ALTER TABLE jugadores CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("ALTER TABLE users CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("ALTER TABLE equipos_usuario CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    echo "Collation updated to utf8mb4.\n";

    // 2. Fix names
    $updates = [
        ['Pau', 'Cubarsí', 11],
        ['Dani', 'Olmo', 8],
        ['Julián', 'Alvarez', 10],
        ['Kylian', 'Mbappé', 7],
        ['Lamine', 'Yamal', 13],
        ['Aurélien', 'Tchouaméni', 6],
        ['Luka', 'Modrić', 1],
        ['Ilkay', 'Gündogan', 15],
        ['Éder', 'Militão', 4],
        ['Iñaki', 'Williams', null, 'Inaki'],
        ['Íñigo', 'Martínez', 14]
    ];

    foreach ($updates as $u) {
        if ($u[2]) {
            $stmt = $pdo->prepare("UPDATE jugadores SET nombre = ?, apellido = ? WHERE id = ?");
            $stmt->execute([$u[0], $u[1], $u[2]]);
        } else {
            $stmt = $pdo->prepare("UPDATE jugadores SET nombre = ?, apellido = ? WHERE nombre = ?");
            $stmt->execute([$u[0], $u[1], $u[3]]);
        }
        echo "Updated: {$u[0]} {$u[1]}\n";
    }

    echo "Finished fixing names.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
