<?php
// Erlaubt Cross-Origin-Requests von allen Domains (CORS)
header("Access-Control-Allow-Origin: *");
// Erlaubt diese HTTP-Methoden für CORS
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
// Erlaubt diese Headers in CORS-Anfragen
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Beendet OPTIONS-Requests sofort (CORS-Preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; } 

// Setzt Antwortformat auf JSON
header('Content-Type: application/json');

// Liest HTTP-Methode und Request-Pfad aus
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// Entfernt Basis-Pfad '/shop-api' aus der Route
$route = str_replace('/shop-api', '', $path);
// Leitet Login-Anfragen an Login-Handler weiter
if ($route === '/auth/login') {
    require_once __DIR__ . '/auth/login.php';
    exit;
}

// Lädt Authentifizierungs-Middleware
require_once __DIR__ . '/middleware/AuthMiddleware.php';
// Prüft ob Benutzer authentifiziert ist (ausser beim Login)
if (!AuthMiddleware::checkAuth()) {
    // Sendet 401 Fehler bei fehlender Authentifizierung
    AuthMiddleware::sendUnauthorized();
}


?>