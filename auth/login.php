<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../jwt_helper.php';

// Nur POST erlauben
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Nur POST erlaubt']);
    exit;
}

// JSON-Daten einlesen
$input = json_decode(file_get_contents('php://input'), true);
$username = isset($input['username']) ? $input['username'] : '';
$password = isset($input['password']) ? $input['password'] : '';

// Validierung
if (empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode(['error' => 'Username und Passwort erforderlich']);
    exit;
}

// Benutzer aus Datenbank laden
$stmt = $conn->prepare("SELECT id, username, password FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(401);
    echo json_encode(['error' => 'Ungültige Anmeldedaten']);
    exit;
}

$user = $result->fetch_assoc();

// Passwort prüfen
if (!password_verify($password, $user['password'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Ungültige Anmeldedaten']);
    exit;
}

// JWT Token erstellen
$token = createJWT($user['username']);

http_response_code(200);
echo json_encode([
    'success' => true,
    'token' => $token,
    'username' => $user['username']
]);

$stmt->close();
$conn->close();
?>
