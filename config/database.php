<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'shop_api');
define('DB_USER', 'root');
define('DB_PASS', '');

function getDatabaseConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset("utf8mb4"); 
    
    if ($conn->connect_error) {
        return null; 
    }
    return $conn;
}
?>