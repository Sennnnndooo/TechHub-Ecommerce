<?php
session_start();
if (empty($_SESSION["cart_token"])) {
    $_SESSION["cart_token"] = bin2hex(random_bytes(32));
}
require_once __DIR__ . "/db.php";

$cartToken = $_SESSION["cart_token"];

$stmt = $conn->prepare("
  SELECT ci.product_id, ci.quantity,
         p.name, p.price, p.stock, p.image,
         c.name AS category
  FROM cart_items ci
  JOIN products   p ON p.id = ci.product_id
  JOIN categories c ON c.id = p.category_id
  WHERE ci.cart_token=?
  ORDER BY ci.id DESC");
$stmt->bind_param("s", $cartToken);
$stmt->execute();
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$subtotal = 0;
foreach ($items as &$it) {
    $it["line_total"] = $it["price"] * $it["quantity"];
    $subtotal += $it["line_total"];
    $it["state"] = ((int)$it["stock"] <= 0) ? "out"
                 : (((int)$it["quantity"] > (int)$it["stock"]) ? "short"
                 : (((int)$it["stock"] <= 5) ? "low" : "in"));
}
unset($it);

$shipping = ($subtotal >= 5000 || $subtotal === 0) ? 0 : 250;
$total    = $subtotal + $shipping;
$pageTitle = "Shopping Cart — Overclock";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../overclock(UI)/assets/css/theme.css" rel="stylesheet">
</head>
<body data-page="cart">
	<header class="bg-dark text-white p-3 mb-4 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
      <a href="../../public_catalog/index.php" class="text-white text-decoration-none fs-4 fw-bold">TechHub / Overclock</a>
      <div>
        <?php if (isset($_SESSION['user_id'])): ?>
          <span class="me-3 text-light">Hello, <?= htmlspecialchars($_SESSION['fullname']) ?>!</span>
          <a href="../account_management/dashboard.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
          <a href="../account_management/logout.php" class="btn btn-danger btn-sm">Logout</a>
        <?php else: ?>
          <a href="../account_management/login.php" class="btn btn-primary btn-sm me-2">Login</a>
          <a href="../account_management/register.php" class="btn btn-outline-light btn-sm">Register</a>
        <?php endif; ?>
      </div>
    </div>
	</header>

  <div class="page-banner">
    <div class="container">
      <nav class="crumbs"><a href="../../public_catalog/index.php">Home</a><span>/</span><span>Cart</span></nav>
      <h1>Shopping Cart</h1>
    </div>
  </div>

  <main class="container pb-5">

    <?php if (isset($_GET["added"])): ?>
      <div class="alert alert-success">Item added to your cart.</div>
    <?php elseif (isset($_GET["cleared"])): ?>
      <div class="alert alert-info">Your cart has been cleared.</div>
    <?php elseif (isset($_GET["error"])): ?>
      <div class="alert alert-danger">
        <?php
          echo $_GET["error"] === "outofstock"
            ? "That product is out of stock."
            : "That product is no longer available.";
        ?>
      </div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
      <div class="card-oc text-center py-5">
        <h2 class="mb-2">Your cart is empty</h2>
        <p class="text-muted">Find something you like and add it to your cart.</p>
        <a href="products.php" class="btn btn-primary">Start Shopping</a>
      </div>
    <?php else: ?>

      <div class="row g-4">
        <section class="col-lg-8">
          <div class="card-oc">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h2 class="mb-0">Your Items (<?= count($items) ?>)</h2>
              <form action="cart_handler.php" method="POST"
                    onsubmit="return confirm('Remove all items?');">
                <input type="hidden" name="action" value="clear">
                <button class="btn btn-outline-secondary btn-sm" type="submit">Clear Cart</button>
              </form>
            </div>

            <?php foreach ($items as $it): ?>
              <div class="cart-row">
                <div class="ph-img ph-4x3"></div>

                <div>
                  <h3><a href="product.php?id=<?= (int)$it["product_id"] ?>">
                    <?= htmlspecialchars($it["name"]) ?>
                  </a></h3>
                  <div class="text-muted small">
                    <?= htmlspecialchars($it["category"]) ?> · ₱<?= number_format($it["price"]) ?> each
                  </div>

                  <?php if ($it["state"] === "out"): ?>
                    <div class="stock stock-out mt-1">Out of stock — please remove</div>
                  <?php elseif ($it["state"] === "short"): ?>
                    <div class="stock stock-low mt-1">
                      Only <?= (int)$it["stock"] ?> left (you have <?= (int)$it["quantity"] ?>)
                    </div>
                  <?php elseif ($it["state"] === "low"): ?>
                    <div class="stock stock-low mt-1">Low stock — only <?= (int)$it["stock"] ?> left</div>
                  <?php else: ?>
                    <div class="stock stock-in mt-1">In stock</div>
                  <?php endif; ?>
                </div>

                <form action="cart_handler.php" method="POST" class="qty-stepper">
                  <input type="hidden" name="action" value="update">
                  <input type="hidden" name="product_id" value="<?= (int)$it["product_id"] ?>">
                  <button type="submit" name="qty" value="<?= max(1, (int)$it["quantity"] - 1) ?>">−</button>
                  <input type="number" value="<?= (int)$it["quantity"] ?>" readonly>
                  <button type="submit" name="qty" value="<?= (int)$it["quantity"] + 1 ?>"
                    <?= ((int)$it["quantity"] >= (int)$it["stock"]) ? "disabled" : "" ?>>+</button>
                </form>

                <div class="line-total">₱<?= number_format($it["line_total"]) ?></div>

                <form action="cart_handler.php" method="POST">
                  <input type="hidden" name="action" value="remove">
                  <input type="hidden" name="product_id" value="<?= (int)$it["product_id"] ?>">
                  <button class="remove-btn" type="submit" aria-label="Remove">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </div>
            <?php endforeach; ?>
          </div>
        </section>

        <aside class="col-lg-4">
          <div class="card-oc" style="position:sticky;top:90px">
            <h2 class="mb-3">Order Summary</h2>
            <div class="summary-row"><span>Subtotal</span><strong>₱<?= number_format($subtotal) ?></strong></div>
            <div class="summary-row">
              <span>Shipping (standard)</span>
              <strong><?= $shipping === 0 ? "FREE" : "₱" . number_format($shipping) ?></strong>
            </div>

            <?php if ($subtotal < 5000): ?>
              <div class="free-ship mt-1">
                Add ₱<?= number_format(5000 - $subtotal) ?> more to unlock free shipping.
                <div class="bar-track mt-2">
                  <div class="bar-fill" style="width:<?= min(100, round($subtotal / 5000 * 100)) ?>%"></div>
                </div>
              </div>
            <?php else: ?>
              <div class="free-ship mt-1">
                You unlocked free shipping!
                <div class="bar-track mt-2"><div class="bar-fill" style="width:100%"></div></div>
              </div>
            <?php endif; ?>

            <div class="summary-row total"><span>Total</span><span>₱<?= number_format($total) ?></span></div>

            <a href="../checkout_payment/checkout.php" class="btn btn-primary btn-lg w-100 mt-3">Proceed to Checkout</a>
            <a href="products.php" class="btn btn-outline-secondary w-100 mt-2">Continue Shopping</a>
            <p class="form-hint mt-3 mb-0">
              <i class="bi bi-lock me-1"></i>Prices shown in Philippine Peso. Payment options are selected at checkout.
            </p>
          </div>
        </aside>
      </div>

    <?php endif; ?>
  </main>

  <footer id="site-footer"></footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../overclock(UI)/assets/js/layout.js"></script>
</body>
</html>