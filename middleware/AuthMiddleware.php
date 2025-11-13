<?php
// Lädt die JWT-Hilfsklasse
require_once __DIR__ . '/../utils/JwtHelper.php';

class AuthMiddleware {
    
    // Prüft ob die Anfrage eine gültige Authentifizierung hat
    public static function checkAuth() {
        // Liest alle HTTP-Header
        $headers = getallheaders();
        
        // Prüft ob Authorization-Header vorhanden ist
        if (!isset($headers['Authorization'])) return false;
        
        // Extrahiert das JWT-Token aus dem "Bearer <token>" Format
        if (!preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) return false;
        
        // Validiert das JWT-Token
        return JwtHelper::validateToken($matches[1]);
    }
    
    // Sendet eine 401 Unauthorized Antwort
    public static function sendUnauthorized() {
        http_response_code(401); 
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Authentifizierung erforderlich! Bitte zuerst bei /auth/login einloggen.'
        ]);
        exit; 
    }
}
?>s