<?php
// Setzt Antwortformat auf JSON
header('Content-Type: application/json');

// Erlaubt nur POST-Requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['success' => false, 'message' => 'Nur POST erlaubt']);
    exit;
}

// Liest den JSON-Body der Anfrage
$input = json_decode(file_get_contents('php://input'), true);

// Validiert dass Benutzername und Passwort vorhanden sind
if (empty($input['username']) || empty($input['password'])) {
    http_response_code(400); // Bad Request
    echo json_encode(['success' => false, 'message' => 'Benutzername und Passwort erforderlich']);
    exit;
}

// Lädt Datenbank und JWT-Hilfsklasse
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../utils/JwtHelper.php';

// Stellt Datenbankverbindung her und sucht Benutzer
$conn = getDatabaseConnection();
$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $input['username']); 
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Prüft Benutzername und Passwort-Hash
if ($user && password_verify($input['password'], $user['password'])) {
    // Erfolgreicher Login: Gibt JWT-Token zurück
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'token' => JwtHelper::createToken($user['username']),
        'message' => 'Login erfolgreich'
    ]);
} else {
    // Fehlgeschlagener Login
    http_response_code(401); // Unauthorized
    echo json_encode(['success' => false, 'message' => 'Ungültige Zugangsdaten']);
}

// Schliesst Statement und Verbindung
$stmt->close();
$conn->close();
?>