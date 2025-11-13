<?php
// Auth-Prüfung einbinden
require_once __DIR__ . '/../auth_check.php';
require_once __DIR__ . '/../database.php';

// GET: Alle Produkte abrufen
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $query = "SELECT p.*, c.name as category_name 
              FROM product p 
              LEFT JOIN category c ON p.id_category = c.id 
              WHERE p.active = 1";
    
    $result = $conn->query($query);
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = [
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
    }
    
    http_response_code(200);
    echo json_encode($products);
}

// POST: Neues Produkt erstellen
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validierung
    if (empty($input['sku']) || empty($input['name']) || !isset($input['price'])) {
        http_response_code(400);
        echo json_encode(['error' => 'SKU, Name und Preis sind erforderlich']);
        exit;
    }
    
    // Daten vorbereiten
    $sku = $input['sku'];
    $name = $input['name'];
    $description = isset($input['description']) ? $input['description'] : '';
    $price = (float)$input['price'];
    $stock = isset($input['stock']) ? (int)$input['stock'] : 0;
    $id_category = isset($input['id_category']) ? (int)$input['id_category'] : null;
    $active = isset($input['active']) ? (int)$input['active'] : 1;
    
    // In Datenbank einfügen
    $stmt = $conn->prepare(
        "INSERT INTO product (sku, name, description, price, stock, id_category, active) 
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sssdiis", $sku, $name, $description, $price, $stock, $id_category, $active);
    
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'id' => $conn->insert_id,
            'message' => 'Produkt erfolgreich erstellt'
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Fehler beim Erstellen des Produkts']);
    }
    
    $stmt->close();
}

else {
    http_response_code(405);
    echo json_encode(['error' => 'Methode nicht erlaubt']);
}

$conn->close();
?>
