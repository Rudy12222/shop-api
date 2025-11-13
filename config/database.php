<?php
// Datenbank-Konfigurationskonstanten
define('DB_HOST', 'localhost');
define('DB_NAME', 'shop_api');
define('DB_USER', 'root');
define('DB_PASS', '');

// Funktion zur Erstellung einer Datenbankverbindung
function getDatabaseConnection() {
    // Erstellt eine neue MySQLi-Verbindung
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset("utf8mb4"); // Setzt Zeichensatz auf UTF-8
    
    // Gibt null zurück bei Verbindungsfehler
    if ($conn->connect_error) {
        return null; 
    }
    return $conn;
}
?>