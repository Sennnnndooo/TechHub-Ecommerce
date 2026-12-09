<?php
session_start();
require_once __DIR__ . "/../shopping/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../account_management/login.php");
    exit;
}

$order_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

$orderRes = $conn->query("SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id");
$order = $orderRes->fetch_assoc();

if (!$order) { die("Order not found."); }

$itemsRes = $conn->query("SELECT oi.*, p.name FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = $order_id");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order'])) {
    if ($order['status'] === 'Pending') {
        $conn->query("UPDATE orders SET status = 'Cancelled' WHERE id = $order_id");
        header("Location: order-details.php?id=$order_id");
        exit;
    }
}

include 'header.php';
?>

<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Order #ORD-<?= $order['id'] ?></h2>
            <p class="text-muted mb-0">
                <i class="bi bi-calendar me-1"></i> <?= date('M d, Y', strtotime($order['created_at'])) ?> 
                <span class="badge ms-2 <?= $order['status'] === 'Pending' ? 'bg-warning text-dark' : ($order['status'] === 'Cancelled' ? 'bg-danger' : 'bg-primary') ?>">
                    <?= $order['status'] ?>
                </span>
            </p>
        </div>
        <a href="orders.php" class="btn btn-secondary">Back to Orders</a>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card-oc p-4">
                <h4 class="mb-3">Ordered Products</h4>
                <table class="table table-bordered align-middle">
                  <thead class="table-light">
                    <tr><th>Product</th><th class="text-center">Qty</th><th class="text-end">Price</th></tr>
                  </thead>
                  <tbody>
                    <?php while($item = $itemsRes->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td class="text-center"><?= $item['quantity'] ?></td>
                            <td class="text-end">₱<?= number_format($item['price'], 2) ?></td>
                        </tr>
                    <?php endwhile; ?>
                  </tbody>
                </table>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-oc p-4">
                <h4 class="mb-3">Payment Summary</h4>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Method:</span>
                    <strong><?= $order['payment_method'] === 'gcash' ? 'GCash' : 'Cash on Delivery' ?></strong>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-3">
                    <span class="fs-5 fw-bold">Total</span>
                    <span class="fs-5 fw-bold">₱<?= number_format($order['total'], 2) ?></span>
                </div>

                <?php if ($order['status'] === 'Pending'): ?>
                    <form method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                        <button type="submit" name="cancel_order" class="btn btn-outline-danger w-100">Cancel Order</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>