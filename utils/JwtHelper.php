<?php
define('JWT_SECRET', 'dein_sehr_starkes_geheimes_secret_fuer_schule');

class JwtHelper {
    
    public static function createToken($username) {
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        $payload = json_encode([
            'username' => $username,
            'iat' => time(), 
            'exp' => time() + (24 * 60 * 60) 
        ]);
        
        $base64Header = self::base64UrlEncode($header);
        $base64Payload = self::base64UrlEncode($payload);
        

        $signature = hash_hmac('sha256', $base64Header . "." . $base64Payload, JWT_SECRET, true);
        $base64Signature = self::base64UrlEncode($signature);
        
        return $base64Header . "." . $base64Payload . "." . $base64Signature;
    }
    
    public static function validateToken($token) {
        $parts = explode('.', $token);
        if (count($parts) !== 3) return false; 
        
        list($base64Header, $base64Payload, $base64Signature) = $parts;
        
        
        $signature = hash_hmac('sha256', $base64Header . "." . $base64Payload, JWT_SECRET, true);
        if (self::base64UrlEncode($signature) !== $base64Signature) return false;
        
        
        $payload = json_decode(self::base64UrlDecode($base64Payload), true);
        if ($payload['exp'] < time()) return false; 
        
        return $payload; 
    }
    
    private static function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
    private static function base64UrlDecode($data) {
        return base64_decode(strtr($data, '-_', '+/'));
    }
}
?>