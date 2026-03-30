<?php
$page_title = "Contact Us";
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

$message_sent = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // In a real application, you would send an email or save to database
    $message_sent = true;
}
?>

<section class="container my-5">
    <h2 class="text-center mb-5">Contact Us</h2>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h4><i class="fas fa-map-marker-alt text-primary me-2"></i> Visit Us</h4>
                    <p>Santiago Bernabéu Stadium<br>
                    Av. de Concha Espina, 1<br>
                    28036 Madrid, Spain</p>
                    
                    <h4 class="mt-4"><i class="fas fa-phone text-primary me-2"></i> Call Us</h4>
                    <p>Customer Service: +34 91 398 4300<br>
                    Monday - Friday: 9:00 - 18:00</p>
                    
                    <h4 class="mt-4"><i class="fas fa-envelope text-primary me-2"></i> Email Us</h4>
                    <p>info@realmadridstore.com<br>
                    support@realmadridstore.com</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h4>Send Us a Message</h4>
                    
                    <?php if ($message_sent): ?>
                        <div class="alert alert-success">
                            Thank you for your message! We'll get back to you within 24 hours.
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject *</label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message *</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>