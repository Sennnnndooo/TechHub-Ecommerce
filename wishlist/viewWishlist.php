<?php
session_start();
require '../database/db.php'; //temporary database
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Please log in first']);
    exit;
} // temporary login lang toh 

$query = $pdo->prepare(
    "SELECT p.product_id, p.name
     FROM wishlist w
     JOIN products p ON w.product_id = p.product_id
     WHERE w.user_id = ?"
);
$query->execute([$_SESSION['user_id']]);
$items = $query->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(['wishlist' => $items]);