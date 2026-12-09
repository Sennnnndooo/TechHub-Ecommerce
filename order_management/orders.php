<?php
session_start();
require_once __DIR__ . "/../shopping/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../account_management/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY id DESC");

include 'header.php';
?>

<div class="container pb-5">
    <h2 class="mb-4 fw-bold">My Orders</h2>
    
    <?php if ($result->num_rows === 0): ?>
        <div class="alert alert-info">Wala ka pang orders. <a href="../../public_catalog/products.php">Start shopping!</a></div>
    <?php else: ?>
        <div class="row g-3">
        <?php while($order = $result->fetch_assoc()): ?>
            <div class="col-md-6">
                <div class="card-oc p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Order #ORD-<?= $order['id'] ?></h5>
                        <span class="badge <?= $order['status'] === 'Pending' ? 'bg-warning text-dark' : ($order['status'] === 'Cancelled' ? 'bg-danger' : 'bg-primary') ?>">
                            <?= $order['status'] ?>
                        </span>
                    </div>
                    <p class="text-muted mb-2">
                        <i class="bi bi-calendar me-1"></i> <?= date('M d, Y', strtotime($order['created_at'])) ?>
                    </p>
                    <h4 class="mb-3">₱<?= number_format($order['total'], 2) ?></h4>
                    <a href="order_details.php?id=<?= $order['id'] ?>" class="btn btn-outline-primary w-100">View Details</a>
                </div>
            </div>
        <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>