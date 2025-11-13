<?php

require_once __DIR__ . '/../config/database.php';

class ProductController {
    
    public static function getAll() {
        $conn = getDatabaseConnection();
        $sql = "SELECT p.*, c.name as category_name 
                FROM product p 
                LEFT JOIN category c ON p.id_category = c.category_id";
        $result = $conn->query($sql);
        $products = $result->fetch_all(MYSQLI_ASSOC);
        $conn->close();
        return $products;
    }
    
    public static function getById($id) {
        $conn = getDatabaseConnection();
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
    
    public static function create($data) {
        $conn = getDatabaseConnection();
        
        if (empty($data['sku']) || empty($data['name']) || !isset($data['price'])) {
            return false;
        }
        
        $sql = "INSERT INTO product (sku, active, id_category, name, image, description, price, stock) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        
        $active = $data['active'] ?? 1;
        $id_category = $data['id_category'] ?? null;
        $image = $data['image'] ?? null;
        $description = $data['description'] ?? null;
        $stock = $data['stock'] ?? 0;
        
        $stmt->bind_param("sisssdsi", 
            $data['sku'], $active, $id_category, $data['name'], 
            $image, $description, $data['price'], $stock
        );
        
        $success = $stmt->execute();
        $insertId = $success ? $conn->insert_id : false;
        
        $stmt->close();
        $conn->close();
        return $insertId;
    }
    
    public static function update($id, $data) {
        $conn = getDatabaseConnection();
        
        if (!self::getById($id)) return false;
        
        $sql = "UPDATE product SET sku=?, active=?, id_category=?, name=?, 
                image=?, description=?, price=?, stock=? WHERE product_id=?";
        $stmt = $conn->prepare($sql);
        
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