<?php
// Auth-Prüfung einbinden
require_once __DIR__ . '/../auth_check.php';
require_once __DIR__ . '/../database.php';

// ID aus Query-Parameter holen
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Ungültige Produkt-ID']);
    exit;
}

// GET: Einzelnes Produkt abrufen
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $conn->prepare(
        "SELECT p.*, c.name as category_name 
         FROM product p 
         LEFT JOIN category c ON p.id_category = c.id 
         WHERE p.id = ? AND p.active = 1"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Produkt nicht gefunden']);
        exit;
    }
    
    $row = $result->fetch_assoc();
    $product = [
        'id' => (int)$row['id'],
        'sku' => $row['sku'],
        'name' => $row['name'],
        'description' => $row['description'],
        'price' => (float)$row['price'],
        'stock' => (int)$row['stock'],
        'id_category' => $row['id_category'] ? (int)$row['id_category'] : null,
        'category_name' => $row['category_name'],
        'active' => (bool)$row['active']
    ];
    
    http_response_code(200);
    echo json_encode($product);
    $stmt->close();
}

// PUT: Produkt aktualisieren
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Prüfen ob Produkt existiert
    $stmt = $conn->prepare("SELECT id FROM product WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        http_response_code(404);
        echo json_encode(['error' => 'Produkt nicht gefunden']);
        exit;
    }
    $stmt->close();
    
    // Daten aktualisieren
    $sku = $input['sku'];
    $name = $input['name'];
    $description = isset($input['description']) ? $input['description'] : '';
    $price = (float)$input['price'];
    $stock = isset($input['stock']) ? (int)$input['stock'] : 0;
    $id_category = isset($input['id_category']) ? (int)$input['id_category'] : null;
    $active = isset($input['active']) ? (int)$input['active'] : 1;
    
    $stmt = $conn->prepare(
        "UPDATE product 
         SET sku = ?, name = ?, description = ?, price = ?, stock = ?, id_category = ?, active = ? 
         WHERE id = ?"
    );
    $stmt->bind_param("sssdiiis", $sku, $name, $description, $price, $stock, $id_category, $active, $id);
    
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Produkt aktualisiert']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Fehler beim Aktualisieren']);
    }
    $stmt->close();
}

// DELETE: Produkt löschen (Soft-Delete)
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $stmt = $conn->prepare("UPDATE product SET active = 0 WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        http_response_code(200);
        echo json_encode(['success' => true, 'message' => 'Produkt gelöscht']);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Produkt nicht gefunden']);
    }
    $stmt->close();
}

else {
    http_response_code(405);
    echo json_encode(['error' => 'Methode nicht erlaubt']);
}

$conn->close();
?>
