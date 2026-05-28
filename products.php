<?php
require_once __DIR__ . '/db.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$id     = isset($_GET['id']) ? (int) $_GET['id'] : null;

function respond(array $data, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}

if ($method === 'GET') {
    if ($id) {
        $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$id]);
        $product = $stmt->fetch();

        if (!$product) {
            respond(['success' => false, 'message' => 'Product not found'], 404);
        }

        respond(['success' => true, 'data' => $product]);
    }

    $stmt = $pdo->query('SELECT * FROM products ORDER BY id DESC');
    $products = $stmt->fetchAll();
    respond(['success' => true, 'data' => $products]);
}

$input = json_decode(file_get_contents('php://input'), true);
$name  = trim($input['name'] ?? '');
$price = isset($input['price']) ? (float) $input['price'] : null;
$stock = isset($input['stock']) ? (int) $input['stock'] : null;
$category = trim($input['category'] ?? '');
$description = trim($input['description'] ?? '');
$image = trim($input['image'] ?? '');

if ($method === 'POST') {
    if ($name === '' || $price === null || $stock === null) {
        respond(['success' => false, 'message' => 'Name, price, and stock are required'], 422);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO products (seller_id, name, description, price, stock, sold_count, category, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([1, $name, $description, $price, $stock, 0, $category, $image ?: null]);

    $newId = $pdo->lastInsertId();
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$newId]);
    respond(['success' => true, 'message' => 'Product created', 'data' => $stmt->fetch()], 201);
}

if ($method === 'PUT') {
    if (!$id) {
        respond(['success' => false, 'message' => 'Product ID is required'], 400);
    }

    $stmt = $pdo->prepare('SELECT id FROM products WHERE id = ?');
    $stmt->execute([$id]);
    if (!$stmt->fetch()) {
        respond(['success' => false, 'message' => 'Product not found'], 404);
    }

    if ($name === '' || $price === null || $stock === null) {
        respond(['success' => false, 'message' => 'Name, price, and stock are required'], 422);
    }

    $stmt = $pdo->prepare(
        'UPDATE products SET name = ?, description = ?, price = ?, stock = ?, category = ?, image = ? WHERE id = ?'
    );
    $stmt->execute([$name, $description, $price, $stock, $category, $image ?: null, $id]);

    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    respond(['success' => true, 'message' => 'Product updated', 'data' => $stmt->fetch()]);
}

if ($method === 'DELETE') {
    if (!$id) {
        respond(['success' => false, 'message' => 'Product ID is required'], 400);
    }

    $stmt = $pdo->prepare('SELECT id FROM products WHERE id = ?');
    $stmt->execute([$id]);
    if (!$stmt->fetch()) {
        respond(['success' => false, 'message' => 'Product not found'], 404);
    }

    $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
    $stmt->execute([$id]);

    respond(['success' => true, 'message' => 'Product deleted']);
}

respond(['success' => false, 'message' => 'Method not allowed'], 405);
