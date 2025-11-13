<?php
header('Content-Type: application/json');

echo json_encode([
    'message' => 'Shop API v1.0',
    'endpoints' => [
        'login' => 'POST /auth/login',
        'products' => [
            'list' => 'GET /api/products',
            'get' => 'GET /api/products/{id}',
            'create' => 'POST /api/products',
            'update' => 'PUT /api/products/{id}',
            'delete' => 'DELETE /api/products/{id}'
        ],
        'categories' => [
            'list' => 'GET /api/categories',
            'get' => 'GET /api/categories/{id}',
            'create' => 'POST /api/categories',
            'update' => 'PUT /api/categories/{id}',
            'delete' => 'DELETE /api/categories/{id}'
        ]
    ],
    'documentation' => '/docs/openapi.yaml'
]);
?>
