<?php
header('Content-Type: application/json');
require_once 'api/config.php';
echo json_encode([
    'DB_HOST' => DB_HOST,
    'DB_USER' => DB_USER,
    'DB_NAME' => DB_NAME,
    '_ENV' => $_ENV,
    '_SERVER_DB' => array_filter($_SERVER, function($k) { return strpos($k, 'DB_') !== false; }, ARRAY_FILTER_USE_KEY)
]);
?>
