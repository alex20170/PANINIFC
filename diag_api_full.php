<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['Authorization'] = 'Bearer ' .  'DEBUG_TOKEN'; // We'll bypass auth for diag

require_once 'api/config.php';

// Mocking requireAuth to return User 1
if (!function_exists('requireAuth_mock')) {
    function requireAuth_mock() {
        return ['user_id' => 1, 'username' => 'Alex'];
    }
}

// Intercept coleccion.php output
ob_start();
try {
    // Modify coleccion.php to use the mock if needed, or just run it
    // For this diag, I'll just copy the logic here to see what fails
    $user = ['user_id' => 1];
    $where = ["c.user_id = ?"];
    $params = [$user['user_id']];
    $whereClause = implode(" AND ", $where);
    $sort = "c.obtenido_at DESC";
    
    $query = "SELECT c.id as coleccion_id, c.cantidad, c.obtenido_at, j.*, e.escudo_url, l.logo_url as liga_logo 
              FROM coleccion c
              JOIN jugadores j ON c.jugador_id = j.id
              LEFT JOIN equipos e ON j.equipo_id = e.id 
              LEFT JOIN ligas l ON j.liga_id = l.id 
              WHERE $whereClause 
              ORDER BY $sort";
              
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $coleccion = $stmt->fetchAll();
    
    echo json_encode($coleccion);
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
$output = ob_get_clean();
echo $output;
?>
