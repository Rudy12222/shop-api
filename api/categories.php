<?php
// Auth-Prüfung einbinden
require_once __DIR__ . '/../auth_check.php';
require_once __DIR__ . '/../database.php';

// GET: Alle Kategorien abrufen
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $query = "SELECT * FROM category WHERE active = 1 ORDER BY name";
    $result = $conn->query($query);
    
    $categories = [];
    while ($row = $result->fetch_assoc()) {
        $categories[] = [
            'id' => (int)$row['id'],
            'name' => $row['name'],
            'active' => (bool)$row['active']
        ];
    }
    
    http_response_code(200);
    echo json_encode($categories);
}

// POST: Neue Kategorie erstellen
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validierung
    if (empty($input['name'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Name ist erforderlich']);
        exit;
    }
    
    $name = $input['name'];
    $active = isset($input['active']) ? (int)$input['active'] : 1;
    
    // In Datenbank einfügen
    $stmt = $conn->prepare("INSERT INTO category (name, active) VALUES (?, ?)");
    $stmt->bind_param("si", $name, $active);
    
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'id' => $conn->insert_id,
            'message' => 'Kategorie erfolgreich erstellt'
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Fehler beim Erstellen der Kategorie']);
    }
    
    $stmt->close();
}

else {
    http_response_code(405);
    echo json_encode(['error' => 'Methode nicht erlaubt']);
}

$conn->close();
?>
