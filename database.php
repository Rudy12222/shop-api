<?php
// Datenbank-Konfiguration
$host = 'localhost';
$dbname = 'shop_db';
$username = 'root';
$password = '';

// Verbindung zur Datenbank herstellen
$conn = new mysqli($host, $username, $password, $dbname);

// Prüfen ob Verbindung erfolgreich
if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(['error' => 'Datenbankverbindung fehlgeschlagen']));
}

// UTF-8 Encoding setzen
$conn->set_charset('utf8mb4');
?>
