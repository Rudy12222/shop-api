<?php
// Erstellt einen sicheren Hash aus dem Passwort "admin123"
$password = "admin123";
// Generiert einen bcrypt-Hash mit dem Standard-Algorithmus
$hash = password_hash($password, PASSWORD_DEFAULT);
// Zeigt das Original-Passwort an (nur für Entwicklung!)
echo "Password: $password\n";
// Zeigt den generierten Hash an
echo "Hash: $hash\n";
?>