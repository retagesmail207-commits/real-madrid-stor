<?php
$page_title = "Shopping Cart";
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

$cart_items = getCartItems();
$cart_total = getCartTotal();

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    header('Content-Type: application/json');
    
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $product_id = $_POST['product_id'];
                $quantity = $_POST['quantity'] ?? 1;
                addToCart($product_id, $quantity);
                echo json_encode(['success' => true, 'count' => getCartCount()]);
                exit;
                
            case 'remove':
                $cart_id = $_POST['cart_id'];
                removeFromCart($cart_id);
                echo json_encode(['success' => true, 'total' => getCartTotal()]);
                exit;
                
            case 'update':
                $cart_id = $_POST['cart_id'];
                $quantity = $_POST['quantity'];
                updateCartQuantity($cart_id, $quantity);
                echo json_encode(['success' => true, 'total' => getCartTotal()]);
                exit;
        }
    }
}
?>

<section class="container my-5">
    <h2 class="text-center mb-5">Shopping Cart</h2>
    
    <?php if (count($cart_items) > 0): ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                            <tr id="cart-item-<?php echo $item['id']; ?>">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?php echo $item['image_url']; ?>" width="60" class="me-3" alt="<?php echo $item['name']; ?>">
                                        <span><?php echo $item['name']; ?></span>
                                    </div>
                                </td>
                                <td>$<?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <input type="number" class="form-control quantity-input" 
                                           data-id="<?php echo $item['id']; ?>"
                                           value="<?php echo $item['quantity']; ?>" 
                                           min="1" max="<?php echo $item['stock']; ?>"
                                           style="width: 80px;">
                                </td>
                                <td class="item-subtotal">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                <td>
                                    <button class="btn btn-danger btn-sm remove-item" data-id="<?php echo $item['id']; ?>">
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Cart Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal:</span>
                            <span id="cartTotal">$<?php echo number_format($cart_total, 2); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Shipping:</span>
                            <span>Free</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong id="cartGrandTotal">$<?php echo number_format($cart_total, 2); ?></strong>
                        </div>
                        <a href="checkout.php" class="btn btn-primary w-100">Proceed to Checkout</a>
                        <a href="products.php" class="btn btn-outline-secondary w-100 mt-2">Continue Shopping</a>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
            <h3>Your cart is empty</h3>
            <p>Looks like you haven't added any items to your cart yet.</p>
            <a href="products.php" class="btn btn-primary">Start Shopping</a>
        </div>
    <?php endif; ?>
</section>

<script>
// Update cart total display
function updateCartTotal() {
    fetch('cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'action=get_total'
    })
    .then(response => response.json())
    .then(data => {
        if (data.total) {
            document.getElementById('cartTotal').textContent = '$' + data.total.toFixed(2);
            document.getElementById('cartGrandTotal').textContent = '$' + data.total.toFixed(2);
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>