<?php
$btnSize = $size ?? 'sm';
$pid     = (int)$p['id'];
$maxQty  = max(1, (int)$p['stock']);
?>
<?php if ((int)$p['stock'] <= 0): ?>
  <button type="button" class="btn btn-outline-secondary btn-<?= $btnSize ?> w-100" disabled>
    <i class="bi bi-x-circle me-1"></i>Out of Stock
  </button>
<?php else: ?>
  <form action="../database/cart_handler.php" method="POST" class="d-flex gap-2">
    <input type="hidden" name="action"     value="add">
    <input type="hidden" name="product_id" value="<?= $pid ?>">
    <?php if ($btnSize === 'lg'): ?>
      <input type="hidden" name="qty" value="1" id="qty-<?= $pid ?>">
    <?php else: ?>
      <input type="hidden" name="qty" value="1">
    <?php endif; ?>
    <button type="submit" class="btn btn-primary btn-<?= $btnSize ?> w-100">
      <i class="bi bi-cart2 me-1"></i>Add to Cart
    </button>
  </form>
<?php endif; ?>