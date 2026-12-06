<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION["cart_token"])) {
    $_SESSION["cart_token"] = bin2hex(random_bytes(32));
}
require_once __DIR__ . "/db.php";

$cartToken = $_SESSION["cart_token"];
$action = $_POST["action"] ?? "";
$productId = (int)($_POST["product_id"] ?? 0);
$cartUrl = "../client/cart.php";

if ($action === "add") {
    $quantity = max(1, (int)($_POST["qty"] ?? 1));

    $check = $conn->prepare("SELECT stock FROM products WHERE id=?");
    $check->bind_param("i", $productId);
    $check->execute();
    $product = $check->get_result()->fetch_assoc();

    if (!$product) {
        header("Location: $cartUrl?error=missing");
        exit();
    }
    if ((int)$product["stock"] <= 0) {
        header("Location: $cartUrl?error=outofstock");
        exit();
    }

    $quantity = min($quantity, (int)$product["stock"]);
    $existing = $conn->prepare("SELECT quantity FROM cart_items WHERE cart_token=? AND product_id=?");
    $existing->bind_param("si", $cartToken, $productId);
    $existing->execute();
    $current = $existing->get_result()->fetch_assoc();

    if ($current) {
        $quantity = min((int)$current["quantity"] + $quantity, (int)$product["stock"]);
        $update = $conn->prepare("UPDATE cart_items SET quantity=? WHERE cart_token=? AND product_id=?");
        $update->bind_param("isi", $quantity, $cartToken, $productId);
        $update->execute();
    } else {
        $insert = $conn->prepare("INSERT INTO cart_items (cart_token, product_id, quantity) VALUES (?,?,?)");
        $insert->bind_param("sii", $cartToken, $productId, $quantity);
        $insert->execute();
    }

    header("Location: $cartUrl?added=1");
    exit();
}

if ($action === "update") {
    $quantity = max(1, (int)($_POST["qty"] ?? 1));
    $check = $conn->prepare("SELECT stock FROM products WHERE id=?");
    $check->bind_param("i", $productId);
    $check->execute();
    $product = $check->get_result()->fetch_assoc();
    $stock = (int)($product["stock"] ?? 0);
    $quantity = min($quantity, $stock);

    if ($quantity <= 0) {
        $delete = $conn->prepare("DELETE FROM cart_items WHERE cart_token=? AND product_id=?");
        $delete->bind_param("si", $cartToken, $productId);
        $delete->execute();
    } else {
        $update = $conn->prepare("UPDATE cart_items SET quantity=? WHERE cart_token=? AND product_id=?");
        $update->bind_param("isi", $quantity, $cartToken, $productId);
        $update->execute();
    }

    header("Location: $cartUrl");
    exit();
}

if ($action === "remove") {
    $delete = $conn->prepare("DELETE FROM cart_items WHERE cart_token=? AND product_id=?");
    $delete->bind_param("si", $cartToken, $productId);
    $delete->execute();
    header("Location: $cartUrl");
    exit();
}

if ($action === "clear") {
    $delete = $conn->prepare("DELETE FROM cart_items WHERE cart_token=?");
    $delete->bind_param("s", $cartToken);
    $delete->execute();
    header("Location: $cartUrl?cleared=1");
    exit();
}

header("Location: $cartUrl");
