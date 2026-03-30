<?php
$page_title = "Product Details";
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

$product_id = $_GET['id'] ?? 0;
$product = getProductById($product_id);

if (!$product) {
    header('Location: products.php');
    exit;
}
?>

<section class="container my-5">
    <div class="row">
        <div class="col-md-6">
            <img src="<?php echo $product['image_url']; ?>" class="img-fluid rounded" alt="<?php echo $product['name']; ?>">
        </div>
        <div class="col-md-6">
            <h1><?php echo $product['name']; ?></h1>
            <p class="text-muted">Category: <?php echo ucfirst($product['category']); ?></p>
            <h2 class="text-primary">$<?php echo number_format($product['price'], 2); ?></h2>
            <p class="mt-4"><?php echo $product['description']; ?></p>
            <h5>Details:</h5>
            <p><?php echo $product['details']; ?></p>
            
            <div class="mt-4">
                <label for="quantity" class="form-label">Quantity:</label>
                <div class="d-flex gap-2">
                    <input type="number" id="quantity" class="form-control w-25" value="1" min="1" max="<?php echo $product['stock']; ?>">
                    <button class="btn btn-primary add-to-cart" data-id="<?php echo $product['id']; ?>">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                </div>
                <small class="text-muted">Stock: <?php echo $product['stock']; ?> items available</small>
            </div>
            
            <div class="mt-4">
                <a href="products.php" class="btn btn-outline-secondary">← Back to Products</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>