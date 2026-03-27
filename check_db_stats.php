<?php
require_once 'api/config.php';
try {
    $players = $pdo->query("SELECT COUNT(*) FROM jugadores")->fetchColumn();
    $teams = $pdo->query("SELECT COUNT(*) FROM equipos")->fetchColumn();
    $ligas = $pdo->query("SELECT COUNT(*) FROM ligas")->fetchColumn();
    echo "Players: $players\n";
    echo "Teams: $teams\n";
    echo "Ligas: $ligas\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
