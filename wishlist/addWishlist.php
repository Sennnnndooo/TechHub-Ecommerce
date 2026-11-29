<?php
session_start();
require '../database/db.php'; //temporary database
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Please log in first']);
    exit;
} // temporary login lang toh

$user_id = $_SESSION['user_id'];
$product_id = (int)($_REQUEST['product_id'] ?? 0);

if ($product_id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid product']);
    exit;
}

$query = $pdo->prepare("INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (?, ?)");
$query->execute([$user_id, $product_id]);

echo json_encode(['success' => true, 'message' => 'Added to wishlist']);