<?php
$page_title = "Home";
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Get featured products (first 4)
$products = getAllProducts();
$featured_products = array_slice($products, 0, 4);
?>

<!-- Hero Section -->
<section class="hero-section text-white text-center" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1522778119026-d364f97c3b9a?w=1200') center/cover; height: 80vh;">
    <div class="container h-100 d-flex flex-column justify-content-center">
        <h1 class="display-3 fw-bold">¡Hala Madrid!</h1>
        <p class="lead fs-3">Official Real Madrid Merchandise Store</p>
        <p class="mb-4">Get your official jerseys, training gear, and accessories</p>
        <div>
            <a href="products.php" class="btn btn-primary btn-lg me-3">Shop Now</a>
            <a href="about.php" class="btn btn-outline-light btn-lg">Learn More</a>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="container my-5">
    <h2 class="text-center mb-5">Featured Products</h2>
    <div class="row g-4">
        <?php foreach ($featured_products as $product): ?>
        <div class="col-md-6 col-lg-3">
            <div class="card product-card h-100">
                <img src="<?php echo $product['image_url']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $product['name']; ?></h5>
                    <p class="card-text text-muted"><?php echo substr($product['description'], 0, 80); ?>...</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="h5 text-primary">$<?php echo number_format($product['price'], 2); ?></span>
                        <button class="btn btn-primary btn-sm add-to-cart" data-id="<?php echo $product['id']; ?>">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
        <a href="products.php" class="btn btn-outline-primary">View All Products</a>
    </div>
</section>

<!-- Features Section -->
<section class="bg-light py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <i class="fas fa-truck fa-3x text-primary mb-3"></i>
                <h5>Free Shipping</h5>
                <p class="text-muted">On orders over $100</p>
            </div>
            <div class="col-md-4 mb-4">
                <i class="fas fa-exchange-alt fa-3x text-primary mb-3"></i>
                <h5>Easy Returns</h5>
                <p class="text-muted">30-day return policy</p>
            </div>
            <div class="col-md-4 mb-4">
                <i class="fas fa-lock fa-3x text-primary mb-3"></i>
                <h5>Secure Payment</h5>
                <p class="text-muted">100% secure transactions</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>