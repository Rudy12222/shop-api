<?php
// Lädt die Datenbankverbindung
require_once __DIR__ . '/../config/database.php';

class ProductController {
    
    // Ruft alle Produkte mit Kategoriename aus der Datenbank ab
    public static function getAll() {
        $conn = getDatabaseConnection();
        // SQL-Query mit LEFT JOIN für Produkte ohne Kategorie
        $sql = "SELECT p.*, c.name as category_name 
                FROM product p 
                LEFT JOIN category c ON p.id_category = c.category_id";
        $result = $conn->query($sql);
        // Alle Ergebnisse als assoziatives Array
        $products = $result->fetch_all(MYSQLI_ASSOC);
        $conn->close();
        return $products;
    }
    
    // Ruft ein einzelnes Produkt nach ID ab
    public static function getById($id) {
        $conn = getDatabaseConnection();
        // Prepared Statement für sichere Abfrage
        $sql = "SELECT p.*, c.name as category_name 
                FROM product p 
                LEFT JOIN category c ON p.id_category = c.category_id 
                WHERE p.product_id = ?"; 
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $conn->close();
        return $product;
    }
    
    // Erstellt ein neues Produkt in der Datenbank
    public static function create($data) {
        $conn = getDatabaseConnection();
        
        // Validiert erforderliche Felder
        if (empty($data['sku']) || empty($data['name']) || !isset($data['price'])) {
            return false;
        }
        
        // Prepared Statement für INSERT
        $sql = "INSERT INTO product (sku, active, id_category, name, image, description, price, stock) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        // Setzt Standardwerte für optionale Felder
        $active = $data['active'] ?? 1;
        $id_category = $data['id_category'] ?? null;
        $image = $data['image'] ?? null;
        $description = $data['description'] ?? null;
        $stock = $data['stock'] ?? 0;
        
        // Bindet alle Parameter (s = string, i = integer, d = double)
        $stmt->bind_param("sisssdsi", 
            $data['sku'], $active, $id_category, $data['name'], 
            $image, $description, $data['price'], $stock
        );
        
        $success = $stmt->execute();
        $insertId = $success ? $conn->insert_id : false; // Gibt neue ID zurück
        
        $stmt->close();
        $conn->close();
        return $insertId;
    }
    
    // Aktualisiert ein bestehendes Produkt
    public static function update($id, $data) {
        $conn = getDatabaseConnection();
        
        // Prüft ob das Produkt existiert
        if (!self::getById($id)) return false;
        
        // Prepared Statement für UPDATE
        $sql = "UPDATE product SET sku=?, active=?, id_category=?, name=?, 
                image=?, description=?, price=?, stock=? WHERE product_id=?";
        $stmt = $conn->prepare($sql);
        
        // Holt aktuelle Werte als Fallback
        $current = self::getById($id);
        $sku = $data['sku'] ?? $current['sku'];
        $active = $data['active'] ?? $current['active'];
        $id_category = $data['id_category'] ?? $current['id_category'];
        $name = $data['name'] ?? $current['name'];
        $image = $data['image'] ?? $current['image'];
        $description = $data['description'] ?? $current['description'];
        $price = $data['price'] ?? $current['price'];
        $stock = $data['stock'] ?? $current['stock'];
        
        $stmt->bind_param("sisssdsii", $sku, $active, $id_category, $name, 
            $image, $description, $price, $stock, $id);
        
        $success = $stmt->execute();
        $stmt->close();
        $conn->close();
        return $success;
    }
    
    // Löscht ein Produkt nach ID
    public static function delete($id) {
        $conn = getDatabaseConnection();
        $sql = "DELETE FROM product WHERE product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $success = $stmt->execute();
        $stmt->close();
        $conn->close();
        return $success;
    }
}
?>