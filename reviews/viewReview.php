<?php
require '../database/db.php'; //temporary database
header('Content-Type: application/json');

$product_id = (int)($_REQUEST['product_id'] ?? 0);

$query = $pdo->prepare(
    "SELECT u.username, r.rating, r.review_text, r.created_at
     FROM reviews r
     JOIN users u ON r.user_id = u.user_id
     WHERE r.product_id = ?
     ORDER BY r.created_at DESC"
);
$query->execute([$product_id]);
$reviews = $query->fetchAll(PDO::FETCH_ASSOC);

$query = $pdo->prepare(
    "SELECT AVG(rating) AS average_rating, COUNT(*) AS total_reviews
     FROM reviews
     WHERE product_id = ?"
);
$query->execute([$product_id]);
$summary = $query->fetch(PDO::FETCH_ASSOC);

echo json_encode([
    'average_rating' => $summary['average_rating'] ? round($summary['average_rating'], 1) : 0,
    'total_reviews' => (int)$summary['total_reviews'],
    'reviews' => $reviews
]);