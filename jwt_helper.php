<?php
// JWT Secret Key - In Produktion als Umgebungsvariable speichern!
define('JWT_SECRET', 'dein_sehr_starkes_geheimes_secret_fuer_schule');

// JWT Token erstellen
function createJWT($username) {
    $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
    $payload = json_encode([
        'username' => $username,
        'exp' => time() + (60 * 60 * 24) // 24 Stunden gültig
    ]);
    
    $base64UrlHeader = base64UrlEncode($header);
    $base64UrlPayload = base64UrlEncode($payload);
    
    $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, JWT_SECRET, true);
    $base64UrlSignature = base64UrlEncode($signature);
    
    return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
}

// JWT Token validieren
function validateJWT($token) {
    if (!$token) {
        return false;
    }
    
    $tokenParts = explode('.', $token);
    if (count($tokenParts) !== 3) {
        return false;
    }
    
    list($header, $payload, $signature) = $tokenParts;
    
    // Signatur prüfen
    $validSignature = base64UrlEncode(
        hash_hmac('sha256', $header . "." . $payload, JWT_SECRET, true)
    );
    
    if ($signature !== $validSignature) {
        return false;
    }
    
    // Payload dekodieren und Ablaufzeit prüfen
    $payloadData = json_decode(base64UrlDecode($payload), true);
    
    if (isset($payloadData['exp']) && $payloadData['exp'] < time()) {
        return false; // Token abgelaufen
    }
    
    return $payloadData;
}

// Hilfsfunktion: Base64 URL-sicher encodieren
function base64UrlEncode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

// Hilfsfunktion: Base64 URL-sicher decodieren
function base64UrlDecode($data) {
    return base64_decode(strtr($data, '-_', '+/'));
}
?>
