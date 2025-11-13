<?php
// Auth-Prüfung einbinden
require_once __DIR__ . '/../auth_check.php';
require_once __DIR__ . '/../database.php';

// ID aus Query-Parameter holen
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Ungültige Kategorie-ID']);
    exit;
}

// GET: Einzelne Kategorie abrufen
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $conn->prepare("SELECT * FROM category WHERE id = ? AND active = 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Kategorie nicht gefunden']);
        exit;
    }
    
    $row = $result->fetch_assoc();
    $category = [
        'id' => (int)$row['id'],
        'name' => $row['name'],
        'active' => (bool)$row['active']
    ];
    
    http_response_code(200);
    echo json_encode($category);
    $stmt->close();
}

// PUT: Kategorie aktualisieren
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Prüfen ob Kategorie existiert
    $stmt = $conn->prepare("SELECT id FROM category WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Kategorie nicht gefunden']);
        exit;
    }
    $stmt->close();
    
    // Daten aktualisieren
    $name = $input['name'];
    $active = isset($input['active']) ? (int)$input['active'] : 1;
    
    $stmt = $conn->prepare("UPDATE category SET name = ?, active = ? WHERE id = ?");
    $stmt->bind_param("sii", $name, $active, $id);
    
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Kategorie aktualisiert']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Fehler beim Aktualisieren']);
    }
    $stmt->close();
}

// DELETE: Kategorie löschen (Soft-Delete)
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $stmt = $conn->prepare("UPDATE category SET active = 0 WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Kategorie gelöscht']);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Kategorie nicht gefunden']);
    }
    $stmt->close();
}

else {
    http_response_code(405);
    echo json_encode(['error' => 'Methode nicht erlaubt']);
}

$conn->close();
?>
