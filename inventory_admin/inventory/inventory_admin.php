<?php
require_once "inventory_functions.php";

$message = "";
$error = "";

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $action = $_POST["action"] ?? "";

        switch ($action) {
            case "add_product":
                $image = $_FILES["image"] ?? null;
                $id = addProduct(
                    $_POST["name"] ?? "",
                    $_POST["description"] ?? "",
                    $_POST["price"] ?? "",
                    $_POST["category_id"] ?? "",
                    $image,
                    $_POST["stock_quantity"] ?? ""
                );
                $message = "Product added successfully. Product ID: " . $id;
                break;

            case "edit_product":
                $image = $_FILES["image"] ?? null;
                $updated = editProduct(
                    $_POST["product_id"] ?? 0,
                    $_POST["name"] ?? "",
                    $_POST["description"] ?? "",
                    $_POST["price"] ?? "",
                    $_POST["category_id"] ?? "",
                    $_POST["stock_quantity"] ?? "",
                    $image
                );
                $message = $updated ? "Product information updated." : "Product not found.";
                break;

            case "delete_product":
                $deleted = deleteProduct($_POST["product_id"] ?? 0);
                $message = $deleted ? "Product deleted." : "Product not found.";
                break;

            case "update_price":
                $updated = updateProductPrice($_POST["product_id"] ?? 0, $_POST["new_price"] ?? "");
                $message = $updated ? "Product price updated." : "Product not found.";
                break;

            case "add_category":
                $id = addCategory($_POST["category_name"] ?? "");
                $message = "Category added. Category ID: " . $id;
                break;

            case "edit_category":
                $updated = editCategory($_POST["category_id"] ?? 0, $_POST["new_category_name"] ?? "");
                $message = $updated ? "Category updated." : "Category not found.";
                break;

            case "delete_category":
                $deleted = deleteCategory($_POST["category_id"] ?? 0);
                $message = $deleted
                    ? "Category deleted."
                    : "Category could not be deleted. It may not exist or products are still assigned to it.";
                break;

            case "update_stock":
                $updated = updateStockQuantity($_POST["product_id"] ?? 0, $_POST["new_quantity"] ?? "");
                $message = $updated ? "Stock quantity updated." : "Product not found.";
                break;

            case "update_availability":
                $updated = updateStockAvailability(
                    $_POST["product_id"] ?? 0,
                    $_POST["is_available"] ?? "0"
                );
                $message = $updated ? "Stock availability updated." : "Product not found.";
                break;

            default:
                $error = "Unknown action.";
        }
    } catch (Throwable $exception) {
        $error = $exception->getMessage();
    }
}

$products = getAllProducts();
$categories = getAllCategories();
$lowStockThreshold = isset($_GET["threshold"]) && is_numeric($_GET["threshold"])
    ? max(0, (int) $_GET["threshold"])
    : 5;
$lowStockProducts = getLowStockProducts($lowStockThreshold);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory and Product Administration</title>
</head>
<body>
    <h1>Inventory and Product Administration</h1>
    <p>Basic testing page for the inventory PHP functions. Data is stored temporarily in the current PHP session.</p>

    <?php if ($message !== ""): ?>
        <p><strong><?php echo e($message); ?></strong></p>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <p><strong>Error: <?php echo e($error); ?></strong></p>
    <?php endif; ?>

    <hr>

    <h2>Add New Product</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add_product">

        <p>
            <label>Product name:</label><br>
            <input type="text" name="name" required>
        </p>

        <p>
            <label>Description:</label><br>
            <textarea name="description" rows="3" cols="40"></textarea>
        </p>

        <p>
            <label>Price:</label><br>
            <input type="number" name="price" min="0" step="0.01" required>
        </p>

        <p>
            <label>Category:</label><br>
            <select name="category_id" required>
                <option value="">Select category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo e($category["id"]); ?>"><?php echo e($category["name"]); ?></option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label>Stock quantity:</label><br>
            <input type="number" name="stock_quantity" min="0" step="1" required>
        </p>

        <p>
            <label>Product image (JPG, PNG, GIF, WEBP; max 5 MB):</label><br>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.gif,.webp">
        </p>

        <button type="submit">Add Product</button>
    </form>

    <hr>

    <h2>Products</h2>
    <?php if (empty($products)): ?>
        <p>No products yet. Add a product using the form above.</p>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
            <fieldset>
                <legend>
                    Product #<?php echo e($product["id"]); ?>:
                    <?php echo e($product["name"]); ?>
                </legend>

                <?php if (!empty($product["image"])): ?>
                    <p>
                        <img src="<?php echo e($product["image"]); ?>" alt="Product image" width="120">
                    </p>
                <?php endif; ?>

                <p><strong>Description:</strong> <?php echo e($product["description"]); ?></p>
                <p><strong>Price:</strong> <?php echo number_format((float) $product["price"], 2); ?></p>
                <p><strong>Category ID:</strong> <?php echo e($product["category_id"]); ?></p>
                <p><strong>Stock quantity:</strong> <?php echo e($product["stock_quantity"]); ?></p>
                <p><strong>Availability:</strong> <?php echo $product["is_available"] ? "Available" : "Unavailable"; ?></p>

                <h3>Edit Product Information</h3>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="edit_product">
                    <input type="hidden" name="product_id" value="<?php echo e($product["id"]); ?>">

                    <p>
                        <label>Name:</label><br>
                        <input type="text" name="name" value="<?php echo e($product["name"]); ?>" required>
                    </p>

                    <p>
                        <label>Description:</label><br>
                        <textarea name="description" rows="2" cols="40"><?php echo e($product["description"]); ?></textarea>
                    </p>

                    <p>
                        <label>Price:</label><br>
                        <input type="number" name="price" min="0" step="0.01" value="<?php echo e($product["price"]); ?>" required>
                    </p>

                    <p>
                        <label>Category:</label><br>
                        <select name="category_id" required>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo e($category["id"]); ?>" <?php echo ((int) $product["category_id"] === (int) $category["id"]) ? "selected" : ""; ?>>
                                    <?php echo e($category["name"]); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </p>

                    <p>
                        <label>Stock quantity:</label><br>
                        <input type="number" name="stock_quantity" min="0" value="<?php echo e($product["stock_quantity"]); ?>" required>
                    </p>

                    <p>
                        <label>Replace image (optional):</label><br>
                        <input type="file" name="image" accept=".jpg,.jpeg,.png,.gif,.webp">
                    </p>

                    <button type="submit">Save Product Changes</button>
                </form>

                <h3>Update Product Price</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="update_price">
                    <input type="hidden" name="product_id" value="<?php echo e($product["id"]); ?>">
                    <label>New price:</label>
                    <input type="number" name="new_price" min="0" step="0.01" required>
                    <button type="submit">Update Price</button>
                </form>

                <h3>Monitor and Update Stock</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="update_stock">
                    <input type="hidden" name="product_id" value="<?php echo e($product["id"]); ?>">
                    <label>New stock quantity:</label>
                    <input type="number" name="new_quantity" min="0" step="1" required>
                    <button type="submit">Update Stock</button>
                </form>

                <h3>Update Stock Availability</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="update_availability">
                    <input type="hidden" name="product_id" value="<?php echo e($product["id"]); ?>">
                    <select name="is_available">
                        <option value="1" <?php echo $product["is_available"] ? "selected" : ""; ?>>Available</option>
                        <option value="0" <?php echo !$product["is_available"] ? "selected" : ""; ?>>Unavailable</option>
                    </select>
                    <button type="submit">Update Availability</button>
                </form>

                <h3>Delete Product</h3>
                <form method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                    <input type="hidden" name="action" value="delete_product">
                    <input type="hidden" name="product_id" value="<?php echo e($product["id"]); ?>">
                    <button type="submit">Delete Product</button>
                </form>
            </fieldset>
        <?php endforeach; ?>
    <?php endif; ?>

    <hr>

    <h2>Manage Product Categories</h2>

    <h3>Add Category</h3>
    <form method="POST">
        <input type="hidden" name="action" value="add_category">
        <label>Category name:</label>
        <input type="text" name="category_name" required>
        <button type="submit">Add Category</button>
    </form>

    <h3>Existing Categories</h3>
    <?php if (empty($categories)): ?>
        <p>No categories available.</p>
    <?php else: ?>
        <?php foreach ($categories as $category): ?>
            <fieldset>
                <legend>Category #<?php echo e($category["id"]); ?></legend>
                <p>Current name: <?php echo e($category["name"]); ?></p>

                <form method="POST">
                    <input type="hidden" name="action" value="edit_category">
                    <input type="hidden" name="category_id" value="<?php echo e($category["id"]); ?>">
                    <label>New name:</label>
                    <input type="text" name="new_category_name" value="<?php echo e($category["name"]); ?>" required>
                    <button type="submit">Rename Category</button>
                </form>

                <form method="POST" onsubmit="return confirm('Delete this category?');">
                    <input type="hidden" name="action" value="delete_category">
                    <input type="hidden" name="category_id" value="<?php echo e($category["id"]); ?>">
                    <button type="submit">Delete Category</button>
                </form>
            </fieldset>
        <?php endforeach; ?>
    <?php endif; ?>

    <hr>

    <h2>Low-Stock Monitoring</h2>
    <form method="GET">
        <label>Low-stock threshold:</label>
        <input type="number" name="threshold" min="0" value="<?php echo e($lowStockThreshold); ?>">
        <button type="submit">Check Low Stock</button>
    </form>

    <?php if (empty($lowStockProducts)): ?>
        <p>No products are at or below this stock threshold.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Stock Quantity</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lowStockProducts as $lowStockProduct): ?>
                    <tr>
                        <td><?php echo e($lowStockProduct["id"]); ?></td>
                        <td><?php echo e($lowStockProduct["name"]); ?></td>
                        <td><?php echo e($lowStockProduct["stock_quantity"]); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <hr>

    <h2>Current Inventory Summary</h2>
    <p>Total products: <?php echo count($products); ?></p>
    <p>Total categories: <?php echo count($categories); ?></p>
    <p>Products at low stock: <?php echo count($lowStockProducts); ?></p>
</body>
</html>
