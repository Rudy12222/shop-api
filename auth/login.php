<?php

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); 
    echo json_encode(['success' => false, 'message' => 'Nur POST erlaubt']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (empty($input['username']) || empty($input['password'])) {
    http_response_code(400); 
    echo json_encode(['success' => false, 'message' => 'Benutzername und Passwort erforderlich']);
    exit;
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../utils/JwtHelper.php';

$conn = getDatabaseConnection();
$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $input['username']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($user && password_verify($input['password'], $user['password'])) {
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'token' => JwtHelper::createToken($user['username']),
        'message' => 'Login erfolgreich'
    ]);
} else {
    http_response_code(401); 
    echo json_encode(['success' => false, 'message' => 'Ungültige Zugangsdaten']);
}

$stmt->close();
$conn->close();
?>