<?php
$page_title = "Products";
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

$products = getAllProducts();
$categories = ['all', 'jerseys', 'training', 'accessories'];
$selected_category = $_GET['category'] ?? 'all';

// Filter products by category
if ($selected_category != 'all') {
    $filtered_products = array_filter($products, function($product) use ($selected_category) {
        return $product['category'] == $selected_category;
    });
} else {
    $filtered_products = $products;
}
?>

<section class="container my-5">
    <h2 class="text-center mb-5">Our Products</h2>
    
    <!-- Category Filter -->
    <div class="text-center mb-4">
        <?php foreach ($categories as $cat): ?>
            <a href="?category=<?php echo $cat; ?>" 
               class="btn <?php echo $selected_category == $cat ? 'btn-primary' : 'btn-outline-primary'; ?> m-1">
                <?php echo ucfirst($cat); ?>
            </a>
        <?php endforeach; ?>
    </div>
    
    <div class="row g-4">
        <?php if (count($filtered_products) > 0): ?>
            <?php foreach ($filtered_products as $product): ?>
            <div class="col-md-6 col-lg-3">
                <div class="card product-card h-100">
                    <img src="<?php echo $product['image_url']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $product['name']; ?></h5>
                        <p class="card-text text-muted small"><?php echo substr($product['description'], 0, 70); ?>...</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 text-primary">$<?php echo number_format($product['price'], 2); ?></span>
                            <a href="product-details.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary btn-sm">View Details</a>
                        </div>
                        <button class="btn btn-primary btn-sm w-100 mt-2 add-to-cart" data-id="<?php echo $product['id']; ?>">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p>No products found in this category.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>