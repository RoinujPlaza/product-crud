<?php
// ─── Route Handler ─────────────────────────────────────────────────────────
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri    = rtrim($uri, '/');
$method = $_SERVER['REQUEST_METHOD'];

// ─── API Routes ────────────────────────────────────────────────────────────
if (preg_match('#/api/products#', $uri)) {
    // Set JSON headers for API
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');

    // Handle CORS preflight
    if ($method === 'OPTIONS') {
        http_response_code(200);
        exit();
    }

    require __DIR__ . '/products.php';
} 
// ─── Frontend Route ────────────────────────────────────────────────────────
elseif ($uri === '' || $uri === '/') {
    require __DIR__ . '/assets/index.php';
}
// ─── 404 ───────────────────────────────────────────────────────────────────
else {
    header('Content-Type: application/json');
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Not found']);
}
?>
