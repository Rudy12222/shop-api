<?php
require_once __DIR__ . '/../utils/JwtHelper.php';

class AuthMiddleware {
    
    public static function checkAuth() {
        $headers = getallheaders();
        
        if (!isset($headers['Authorization'])) return false;
        
        if (!preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) return false;
        
        return JwtHelper::validateToken($matches[1]);
    }
    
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
?>