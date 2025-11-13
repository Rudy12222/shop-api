<?php
// Setzt Ausgabeformat auf Text für bessere Lesbarkeit
header('Content-Type: text/plain');
echo "=== DEBUG MODUS ===\n\n";

// Lädt Datenbank-Konfiguration und stellt Verbindung her
require_once 'config/database.php';
$conn = getDatabaseConnection();
if (!$conn) {
    // Fehlermeldung bei fehlgeschlagener Verbindung
    die(" DB-VERBINDUNG FEHLGESCHLAGEN! config/database.php prüfen!");
}
echo "✅ DB-Verbindung OK\n";

// Prüft ob die 'users'-Tabelle existiert
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result->num_rows === 0) {
    // Abbruch wenn Tabelle fehlt
    die("❌ Tabelle 'users' existiert NICHT! SQL-Befehle erneut ausführen!");
}
echo "Tabelle 'users' existiert\n";

// Lädt den Admin-Benutzer aus der Datenbank
$result = $conn->query("SELECT * FROM users WHERE username='admin'");
$user = $result->fetch_assoc();
if (!$user) {
    // Abbruch wenn Admin nicht gefunden wird
    die("❌ Benutzer 'admin' existiert NICHT! SQL-INSERT fehlgeschlagen!");
}
echo "✅ Benutzer 'admin' gefunden\n";
// Zeigt ersten Teil des gespeicherten Passwort-Hashes
echo "   Gespeicherter Hash: " . substr($user['password'], 0, 50) . "...\n";

// Vergleicht das Passwort mit dem gespeicherten Hash
$expectedHash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
$isCorrect = password_verify('admin123', $user['password']);
echo "✅ Passwort-Test (admin123): " . ($isCorrect ? "✅ KORREKT" : "❌ FALSCH") . "\n";

if (!$isCorrect) {
    // Zeigt SQL-Notfall-Lösung falls Passwort falsch ist
    echo "\n--- NOTFALL-LÖSUNG ---\n";
    echo "Führe DIESEN Befehl in phpMyAdmin aus:\n\n";
    echo "UPDATE users SET password = '" . password_hash('admin123', PASSWORD_DEFAULT) . "' WHERE username = 'admin';\n";
}

echo "\n=== DEBUG ENDE ===";
?>