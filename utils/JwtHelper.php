<?php
// Definiert das geheime JWT-Signierungs-Secret
define('JWT_SECRET', 'dein_sehr_starkes_geheimes_secret_fuer_schule');

class JwtHelper {
    
    // Erstellt einen neuen JWT-Token für einen Benutzer
    public static function createToken($username) {
        // JWT-Header mit Typ und Algorithmus
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        // JWT-Payload mit Benutzername, Ausstellungs- und Ablaufzeit
        $payload = json_encode([
            'username' => $username,
            'iat' => time(), // Ausstellungszeit
            'exp' => time() + (24 * 60 * 60) // 24 Stunden gültig
        ]);
        
        // Kodieren von Header und Payload in Base64URL
        $base64Header = self::base64UrlEncode($header);
        $base64Payload = self::base64UrlEncode($payload);
        
        // Erstellt Signatur mit HMAC-SHA256
        $signature = hash_hmac('sha256', $base64Header . "." . $base64Payload, JWT_SECRET, true);
        $base64Signature = self::base64UrlEncode($signature);
        
        // Kombiniert alle drei Teile zum finalen Token
        return $base64Header . "." . $base64Payload . "." . $base64Signature;
    }
    
    // Validiert und dekodiert einen JWT-Token
    public static function validateToken($token) {
        // Teilt Token in seine drei Bestandteile
        $parts = explode('.', $token);
        if (count($parts) !== 3) return false; // Muss genau 3 Teile haben
        
        list($base64Header, $base64Payload, $base64Signature) = $parts;
        
        // Prüft die Signatur für Integrität
        $signature = hash_hmac('sha256', $base64Header . "." . $base64Payload, JWT_SECRET, true);
        if (self::base64UrlEncode($signature) !== $base64Signature) return false;
        
        // Prüft ob das Token abgelaufen ist
        $payload = json_decode(self::base64UrlDecode($base64Payload), true);
        if ($payload['exp'] < time()) return false; 
        
        // Gibt Payload-Daten zurück bei Erfolg
        return $payload; 
    }
    
    // Hilfsfunktion: Base64URL-Encoding
    private static function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
    // Hilfsfunktion: Base64URL-Decoding
    private static function base64UrlDecode($data) {
        return base64_decode(strtr($data, '-_', '+/'));
    }
}
?>