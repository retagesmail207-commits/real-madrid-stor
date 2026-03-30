<?php
$page_title = "Checkout";
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

$cart_items = getCartItems();
$cart_total = getCartTotal();

if (count($cart_items) == 0) {
    header('Location: cart.php');
    exit;
}

$order_success = false;
$order_id = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $postal_code = $_POST['postal_code'];
    
    $order_id = createOrder($full_name, $email, $phone, $address, $city, $postal_code);
    
    if ($order_id) {
        $order_success = true;
    }
}
?>

<?php if ($order_success): ?>
    <section class="container my-5">
        <div class="text-center py-5">
            <i class="fas fa-check-circle fa-5x text-success mb-3"></i>
            <h2>Order Confirmed!</h2>
            <p class="lead">Thank you for your purchase, <?php echo htmlspecialchars($full_name); ?>!</p>
            <p>Your order number is: <strong>#<?php echo $order_id; ?></strong></p>
            <p>We've sent a confirmation email to <?php echo htmlspecialchars($email); ?></p>
            <a href="index.php" class="btn btn-primary mt-3">Return to Home</a>
        </div>
    </section>
<?php else: ?>
    <section class="container my-5">
        <h2 class="text-center mb-5">Checkout</h2>
        
        <div class="row">
            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Shipping Information</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="checkoutForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="full_name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="full_name" name="full_name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Phone *</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="city" class="form-label">City *</label>
                                    <input type="text" class="form-control" id="city" name="city" required>
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="address" class="form-label">Address *</label>
                                    <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="postal_code" class="form-label">Postal Code</label>
                                    <input type="text" class="form-control" id="postal_code" name="postal_code">
                                </div>
                            </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-5">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($cart_items as $item): ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span><?php echo $item['name']; ?> x <?php echo $item['quantity']; ?></span>
                            <span>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                        </div>
                        <?php endforeach; ?>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <strong>Total:</strong>
                            <strong>$<?php echo number_format($cart_total, 2); ?></strong>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 mt-3" form="checkoutForm">
                            Place Order
                        </button>
                        <a href="cart.php" class="btn btn-outline-secondary w-100 mt-2">Back to Cart</a>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>