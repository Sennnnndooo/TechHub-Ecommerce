<?php
session_start();

if (!isset($_SESSION["inventory_products"])) {
    $_SESSION["inventory_products"] = [];
}

if (!isset($_SESSION["inventory_categories"])) {
    $_SESSION["inventory_categories"] = [
        1 => ["id" => 1, "name" => "Laptops"],
        2 => ["id" => 2, "name" => "Smartphones"],
        3 => ["id" => 3, "name" => "Computer Components"],
        4 => ["id" => 4, "name" => "Peripherals"],
        5 => ["id" => 5, "name" => "Accessories"]
    ];<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "root"; 
$db   = "ecommerce_db";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Database connection failed");
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function getAllProducts() {
    global $conn;
    $res = $conn->query("SELECT * FROM products ORDER BY id DESC");
    return $res->fetch_all(MYSQLI_ASSOC);
}

function getAllCategories() {
    global $conn;
    $res = $conn->query("SELECT * FROM categories ORDER BY id ASC");
    return $res->fetch_all(MYSQLI_ASSOC);
}

function addProduct($name, $description, $price, $categoryId, $imageFile = null, $stockQuantity = 0) {
    global $conn;
    $imagePath = null;
    if ($imageFile && $imageFile['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $imagePath = $uploadDir . basename($imageFile['name']);
        move_uploaded_file($imageFile['tmp_name'], $imagePath);
    }

    $stmt = $conn->prepare("INSERT INTO products (name, description, price, category_id, stock, image, visible) VALUES (?, ?, ?, ?, ?, ?, 1)");
    $stmt->bind_param("ssdiis", $name, $description, $price, $categoryId, $stockQuantity, $imagePath);
    return $stmt->execute();
}

function editProduct($id, $name, $description, $price, $categoryId, $stockQuantity, $imageFile = null) {
    global $conn;
    $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, category_id=?, stock=? WHERE id=?");
    $stmt->bind_param("ssdiii", $name, $description, $price, $categoryId, $stockQuantity, $id);
    return $stmt->execute();
}

function deleteProduct($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

function updateProductPrice($id, $newPrice) {
    global $conn;
    $stmt = $conn->prepare("UPDATE products SET price=? WHERE id=?");
    $stmt->bind_param("di", $newPrice, $id);
    return $stmt->execute();
}

function updateStockQuantity($id, $newQuantity) {
    global $conn;
    $stmt = $conn->prepare("UPDATE products SET stock=? WHERE id=?");
    $stmt->bind_param("ii", $newQuantity, $id);
    return $stmt->execute();
}

function updateStockAvailability($id, $isAvailable) {
    global $conn;
    $visible = $isAvailable ? 1 : 0;
    $stmt = $conn->prepare("UPDATE products SET visible=? WHERE id=?");
    $stmt->bind_param("ii", $visible, $id);
    return $stmt->execute();
}

function addCategory($categoryName) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->bind_param("s", $categoryName);
    return $stmt->execute();
}

function editCategory($categoryId, $newName) {
    global $conn;
    $stmt = $conn->prepare("UPDATE categories SET name=? WHERE id=?");
    $stmt->bind_param("si", $newName, $categoryId);
    return $stmt->execute();
}

function deleteCategory($categoryId) {
    global $conn;
    $check = $conn->query("SELECT id FROM products WHERE category_id = $categoryId");
    if ($check->num_rows > 0) return false;
    
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $categoryId);
    return $stmt->execute();
}

function getLowStockProducts($threshold = 5) {
    global $conn;
    $res = $conn->query("SELECT id, name, stock AS stock_quantity FROM products WHERE stock <= $threshold AND visible = 1 ORDER BY stock ASC");
    return $res->fetch_all(MYSQLI_ASSOC);
}
?>
}

function inventoryNextId($items) {
    if (empty($items)) {
        return 1;
    }

    return max(array_keys($items)) + 1;
}

function inventoryGetUploadDirectory() {
    return __DIR__ . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR . "products" . DIRECTORY_SEPARATOR;
}

function inventoryDeleteImage($imagePath) {
    if (!$imagePath) {
        return;
    }

    $uploadDirectory = realpath(inventoryGetUploadDirectory());
    $filePath = realpath(__DIR__ . DIRECTORY_SEPARATOR . $imagePath);

    if ($uploadDirectory && $filePath && strpos($filePath, $uploadDirectory . DIRECTORY_SEPARATOR) === 0 && is_file($filePath)) {
        unlink($filePath);
    }
}

function uploadImage($imageFile) {
    if ($imageFile === null || !isset($imageFile["error"]) || $imageFile["error"] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($imageFile["error"] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("The image could not be uploaded.");
    }

    if (!isset($imageFile["tmp_name"]) || !is_uploaded_file($imageFile["tmp_name"])) {
        throw new RuntimeException("Invalid uploaded image.");
    }

    if ($imageFile["size"] > 5 * 1024 * 1024) {
        throw new RuntimeException("The image must be 5 MB or smaller.");
    }

    $allowedMimeTypes = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/gif" => "gif",
        "image/webp" => "webp"
    ];

    $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($fileInfo, $imageFile["tmp_name"]);
    finfo_close($fileInfo);

    if (!isset($allowedMimeTypes[$mimeType])) {
        throw new RuntimeException("Only JPG, PNG, GIF, and WEBP images are allowed.");
    }

    if (!getimagesize($imageFile["tmp_name"])) {
        throw new RuntimeException("The uploaded file is not a valid image.");
    }

    $uploadDirectory = inventoryGetUploadDirectory();

    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true)) {
        throw new RuntimeException("The image upload folder could not be created.");
    }

    $fileName = bin2hex(random_bytes(16)) . "." . $allowedMimeTypes[$mimeType];
    $destination = $uploadDirectory . $fileName;

    if (!move_uploaded_file($imageFile["tmp_name"], $destination)) {
        throw new RuntimeException("The image could not be saved.");
    }

    return "uploads/products/" . $fileName;
}

function addProduct($name, $description, $price, $categoryId, $imageFile = null, $stockQuantity = 0) {
    $name = trim($name);
    $description = trim($description);

    if ($name === "") {
        throw new InvalidArgumentException("Product name is required.");
    }

    if (!is_numeric($price) || (float) $price < 0) {
        throw new InvalidArgumentException("Enter a valid product price.");
    }

    if (!is_numeric($categoryId) || !isset($_SESSION["inventory_categories"][(int) $categoryId])) {
        throw new InvalidArgumentException("Select a valid product category.");
    }

    if (!is_numeric($stockQuantity) || (int) $stockQuantity < 0) {
        throw new InvalidArgumentException("Stock quantity cannot be negative.");
    }

    $imagePath = uploadImage($imageFile);
    $products = $_SESSION["inventory_products"];
    $newId = inventoryNextId($products);
    $quantity = (int) $stockQuantity;

    $products[$newId] = [
        "id" => $newId,
        "name" => $name,
        "description" => $description,
        "price" => round((float) $price, 2),
        "category_id" => (int) $categoryId,
        "image" => $imagePath,
        "stock_quantity" => $quantity,
        "is_available" => $quantity > 0
    ];

    $_SESSION["inventory_products"] = $products;

    return $newId;
}

function editProduct($productId, $name, $description, $price, $categoryId, $stockQuantity, $imageFile = null) {
    $productId = (int) $productId;

    if (!isset($_SESSION["inventory_products"][$productId])) {
        return false;
    }

    $name = trim($name);
    $description = trim($description);

    if ($name === "") {
        throw new InvalidArgumentException("Product name is required.");
    }

    if (!is_numeric($price) || (float) $price < 0) {
        throw new InvalidArgumentException("Enter a valid product price.");
    }

    if (!is_numeric($categoryId) || !isset($_SESSION["inventory_categories"][(int) $categoryId])) {
        throw new InvalidArgumentException("Select a valid product category.");
    }

    if (!is_numeric($stockQuantity) || (int) $stockQuantity < 0) {
        throw new InvalidArgumentException("Stock quantity cannot be negative.");
    }

    $products = $_SESSION["inventory_products"];
    $product = $products[$productId];

    if ($imageFile !== null && isset($imageFile["error"]) && $imageFile["error"] !== UPLOAD_ERR_NO_FILE) {
        $newImagePath = uploadImage($imageFile);
        inventoryDeleteImage($product["image"]);
        $product["image"] = $newImagePath;
    }

    $quantity = (int) $stockQuantity;

    $product["name"] = $name;
    $product["description"] = $description;
    $product["price"] = round((float) $price, 2);
    $product["category_id"] = (int) $categoryId;
    $product["stock_quantity"] = $quantity;
    $product["is_available"] = $quantity > 0;

    $products[$productId] = $product;
    $_SESSION["inventory_products"] = $products;

    return true;
}

function deleteProduct($productId) {
    $productId = (int) $productId;

    if (!isset($_SESSION["inventory_products"][$productId])) {
        return false;
    }

    $product = $_SESSION["inventory_products"][$productId];
    inventoryDeleteImage($product["image"]);

    unset($_SESSION["inventory_products"][$productId]);

    return true;
}

function updateProductPrice($productId, $newPrice) {
    $productId = (int) $productId;

    if (!isset($_SESSION["inventory_products"][$productId])) {
        return false;
    }

    if (!is_numeric($newPrice) || (float) $newPrice < 0) {
        throw new InvalidArgumentException("Enter a valid product price.");
    }

    $_SESSION["inventory_products"][$productId]["price"] = round((float) $newPrice, 2);

    return true;
}

function addCategory($categoryName) {
    $categoryName = trim($categoryName);

    if ($categoryName === "") {
        throw new InvalidArgumentException("Category name is required.");
    }

    foreach ($_SESSION["inventory_categories"] as $category) {
        if (strcasecmp($category["name"], $categoryName) === 0) {
            throw new InvalidArgumentException("This category already exists.");
        }
    }

    $categories = $_SESSION["inventory_categories"];
    $newId = inventoryNextId($categories);

    $categories[$newId] = [
        "id" => $newId,
        "name" => $categoryName
    ];

    $_SESSION["inventory_categories"] = $categories;

    return $newId;
}

function editCategory($categoryId, $newName) {
    $categoryId = (int) $categoryId;
    $newName = trim($newName);

    if (!isset($_SESSION["inventory_categories"][$categoryId])) {
        return false;
    }

    if ($newName === "") {
        throw new InvalidArgumentException("Category name is required.");
    }

    foreach ($_SESSION["inventory_categories"] as $id => $category) {
        if ($id !== $categoryId && strcasecmp($category["name"], $newName) === 0) {
            throw new InvalidArgumentException("This category already exists.");
        }
    }

    $_SESSION["inventory_categories"][$categoryId]["name"] = $newName;

    return true;
}

function deleteCategory($categoryId) {
    $categoryId = (int) $categoryId;

    if (!isset($_SESSION["inventory_categories"][$categoryId])) {
        return false;
    }

    foreach ($_SESSION["inventory_products"] as $product) {
        if ($product["category_id"] === $categoryId) {
            return false;
        }
    }

    unset($_SESSION["inventory_categories"][$categoryId]);

    return true;
}

function getStockQuantity($productId) {
    $productId = (int) $productId;

    if (!isset($_SESSION["inventory_products"][$productId])) {
        return null;
    }

    return $_SESSION["inventory_products"][$productId]["stock_quantity"];
}

function updateStockQuantity($productId, $newQuantity) {
    $productId = (int) $productId;

    if (!isset($_SESSION["inventory_products"][$productId])) {
        return false;
    }

    if (!is_numeric($newQuantity) || (int) $newQuantity < 0) {
        throw new InvalidArgumentException("Stock quantity cannot be negative.");
    }

    $quantity = (int) $newQuantity;

    $_SESSION["inventory_products"][$productId]["stock_quantity"] = $quantity;
    $_SESSION["inventory_products"][$productId]["is_available"] = $quantity > 0;

    return true;
}

function updateStockAvailability($productId, $isAvailable) {
    $productId = (int) $productId;

    if (!isset($_SESSION["inventory_products"][$productId])) {
        return false;
    }

    $isAvailable = filter_var($isAvailable, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

    if ($isAvailable === null) {
        throw new InvalidArgumentException("Availability must be true or false.");
    }

    if ($isAvailable && $_SESSION["inventory_products"][$productId]["stock_quantity"] < 1) {
        throw new InvalidArgumentException("A product with zero stock cannot be marked as available.");
    }

    $_SESSION["inventory_products"][$productId]["is_available"] = $isAvailable;

    return true;
}

function getLowStockProducts($threshold = 5) {
    if (!is_numeric($threshold) || (int) $threshold < 0) {
        throw new InvalidArgumentException("Low-stock threshold must be zero or greater.");
    }

    $lowStockProducts = [];

    foreach ($_SESSION["inventory_products"] as $product) {
        if ($product["stock_quantity"] <= (int) $threshold) {
            $lowStockProducts[] = [
                "id" => $product["id"],
                "name" => $product["name"],
                "stock_quantity" => $product["stock_quantity"]
            ];
        }
    }

    return $lowStockProducts;
}

function getAllProducts() {
    return array_values($_SESSION["inventory_products"]);
}

function getProductById($productId) {
    $productId = (int) $productId;

    return $_SESSION["inventory_products"][$productId] ?? null;
}

function getAllCategories() {
    return array_values($_SESSION["inventory_categories"]);
}

function getProductsByCategory($categoryId) {
    $categoryId = (int) $categoryId;
    $matchingProducts = [];

    foreach ($_SESSION["inventory_products"] as $product) {
        if ($product["category_id"] === $categoryId) {
            $matchingProducts[] = $product;
        }
    }

    return $matchingProducts;
}
?>
