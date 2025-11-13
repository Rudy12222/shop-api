<?php
// Diese Datei wird in geschützten Endpoints eingebunden
require_once __DIR__ . '/jwt_helper.php';

// CORS-Headers setzen
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

// OPTIONS-Request für CORS direkt beantworten
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Authorization Header auslesen
$headers = getallheaders();
$authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : '';

// Token extrahieren (Format: "Bearer TOKEN")
$token = '';
if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
    $token = $matches[1];
}

// Token validieren
$userData = validateJWT($token);
if (!$userData) {
    http_response_code(401);
    echo json_encode(['error' => 'Nicht authentifiziert oder Token ungültig']);
    exit;
}

// Wenn wir hier ankommen, ist der Benutzer authentifiziert
// $userData enthält die Daten aus dem Token (z.B. username)
?>
