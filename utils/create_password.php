<?php
// Passwort-Hash für Datenbank erstellen
$password = 'admin123'; // Hier dein gewünschtes Passwort eingeben
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Passwort: " . $password . "\n";
echo "Hash: " . $hash . "\n\n";
echo "Diesen Hash in die Datenbank eintragen!";
?>
