<?php
$page_title = "About Us";
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="container my-5">
    <h2 class="text-center mb-5">About Real Madrid Store</h2>
    
    <div class="row">
        <div class="col-md-6">
            <img src="Screenshot 2026-03-30 211049.png" 
                 class="img-fluid rounded" 
                 alt="Santiago Bernabéu Stadium"
                 style="width: 100%; height: auto;">
        </div>
        <div class="col-md-6">
            <h3>¡Hala Madrid!</h3>
            <p>Welcome to the official Real Madrid merchandise store. We are proud to offer authentic products from the greatest football club in history.</p>
            <p>With <strong>14 UEFA Champions League titles</strong> and countless domestic trophies, Real Madrid represents excellence, passion, and the pursuit of greatness. Our store brings that same spirit to fans around the world.</p>
            
            <h4 class="mt-4">🏆 Our Mission</h4>
            <p>To provide Real Madrid fans worldwide with authentic, high-quality merchandise that celebrates their love for the club. Every product we offer is officially licensed and meets the highest standards of quality.</p>
            
            <h4 class="mt-4">⭐ Why Choose Us</h4>
            <ul class="list-unstyled">
                <li><i class="fas fa-check-circle text-primary me-2"></i> 100% Authentic Products</li>
                <li><i class="fas fa-check-circle text-primary me-2"></i> Fast Worldwide Shipping</li>
                <li><i class="fas fa-check-circle text-primary me-2"></i> Secure Payment Methods</li>
                <li><i class="fas fa-check-circle text-primary me-2"></i> 24/7 Customer Support</li>
                <li><i class="fas fa-check-circle text-primary me-2"></i> Easy Returns & Exchanges</li>
            </ul>
        </div>
    </div>
    
    <div class="row mt-5 text-center">
        <div class="col-md-3 mb-3">
            <div class="counter-box p-4 bg-white rounded shadow">
                <i class="fas fa-trophy fa-3x text-primary mb-3"></i>
                <h2 class="text-primary">120+</h2>
                <p class="mb-0">Trophies Won</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="counter-box p-4 bg-white rounded shadow">
                <i class="fas fa-users fa-3x text-primary mb-3"></i>
                <h2 class="text-primary">500M+</h2>
                <p class="mb-0">Global Fans</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="counter-box p-4 bg-white rounded shadow">
                <i class="fas fa-calendar-alt fa-3x text-primary mb-3"></i>
                <h2 class="text-primary">1902</h2>
                <p class="mb-0">Year Founded</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="counter-box p-4 bg-white rounded shadow">
                <i class="fas fa-football-ball fa-3x text-primary mb-3"></i>
                <h2 class="text-primary">85K+</h2>
                <p class="mb-0">Stadium Capacity</p>
            </div>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-12">
            <div class="card bg-dark text-white">
                <div class="card-body text-center py-5">
                    <h3>Join the Real Madrid Family</h3>
                    <p class="lead">Be part of the greatest club in football history</p>
                    <a href="products.php" class="btn btn-primary btn-lg">Shop Now</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>