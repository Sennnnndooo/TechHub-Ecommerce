<?php
session_start();
require '../database/db.php'; //temporary database
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Please log in first']);
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = (int)($_REQUEST['product_id'] ?? 0);
$rating = (int)($_REQUEST['rating'] ?? 0);
$review_text = trim($_REQUEST['review_text'] ?? '');

if ($product_id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid product']);
    exit;
}

if ($rating < 1 || $rating > 5) {
    http_response_code(400);
    echo json_encode(['error' => 'Rating must be between 1 and 5']);
    exit;
}

if (strlen($review_text) > 1000) {
    http_response_code(400);
    echo json_encode(['error' => 'The review is too long']);
    exit;
}

$query = $pdo->prepare(
    "INSERT INTO reviews (user_id, product_id, rating, review_text)
     VALUES (?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE rating = VALUES(rating), review_text = VALUES(review_text)"
);
$query->execute([$user_id, $product_id, $rating, $review_text]);

echo json_encode(['success' => true, 'message' => 'Review saved']);