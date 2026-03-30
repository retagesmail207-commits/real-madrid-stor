<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'real_madrid_store');

// Start session
session_start();

// Create connection
function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Set charset to UTF-8
    $conn->set_charset("utf8");
    
    return $conn;
}

// Get cart count
function getCartCount() {
    $conn = getConnection();
    
    if (isset($_SESSION['user_id'])) {
        $stmt = $conn->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
    } else {
        $session_id = session_id();
        $stmt = $conn->prepare("SELECT SUM(quantity) as total FROM cart WHERE session_id = ?");
        $stmt->bind_param("s", $session_id);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    $conn->close();
    return $row['total'] ?? 0;
}

// Get products
function getAllProducts() {
    $conn = getConnection();
    $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    $conn->close();
    return $products;
}

// Get product by ID
function getProductById($id) {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $conn->close();
    return $product;
}

// Add to cart
function addToCart($product_id, $quantity = 1) {
    $conn = getConnection();
    
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $session_id = null;
        
        // Check if item exists
        $stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $user_id, $product_id);
    } else {
        $session_id = session_id();
        $user_id = null;
        
        $stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE session_id = ? AND product_id = ?");
        $stmt->bind_param("si", $session_id, $product_id);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        // Update quantity
        $new_quantity = $row['quantity'] + $quantity;
        $update = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $update->bind_param("ii", $new_quantity, $row['id']);
        $update->execute();
        $update->close();
    } else {
        // Insert new item
        if (isset($_SESSION['user_id'])) {
            $insert = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
            $insert->bind_param("iii", $user_id, $product_id, $quantity);
        } else {
            $insert = $conn->prepare("INSERT INTO cart (session_id, product_id, quantity) VALUES (?, ?, ?)");
            $insert->bind_param("sii", $session_id, $product_id, $quantity);
        }
        $insert->execute();
        $insert->close();
    }
    
    $conn->close();
}

// Get cart items
function getCartItems() {
    $conn = getConnection();
    
    if (isset($_SESSION['user_id'])) {
        $stmt = $conn->prepare("SELECT c.*, p.name, p.price, p.image_url, p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
    } else {
        $session_id = session_id();
        $stmt = $conn->prepare("SELECT c.*, p.name, p.price, p.image_url, p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.session_id = ?");
        $stmt->bind_param("s", $session_id);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    
    $conn->close();
    return $items;
}

// Remove from cart
function removeFromCart($cart_id) {
    $conn = getConnection();
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ?");
    $stmt->bind_param("i", $cart_id);
    $stmt->execute();
    $conn->close();
}

// Update cart quantity
function updateCartQuantity($cart_id, $quantity) {
    $conn = getConnection();
    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $stmt->bind_param("ii", $quantity, $cart_id);
    $stmt->execute();
    $conn->close();
}

// Calculate cart total
function getCartTotal() {
    $items = getCartItems();
    $total = 0;
    foreach ($items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

// Create order
function createOrder($full_name, $email, $phone, $address, $city, $postal_code) {
    $conn = getConnection();
    $total = getCartTotal();
    
    $conn->begin_transaction();
    
    try {
        // Insert order
        if (isset($_SESSION['user_id'])) {
            $stmt = $conn->prepare("INSERT INTO orders (user_id, full_name, email, phone, address, city, postal_code, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issssssd", $_SESSION['user_id'], $full_name, $email, $phone, $address, $city, $postal_code, $total);
        } else {
            $stmt = $conn->prepare("INSERT INTO orders (session_id, full_name, email, phone, address, city, postal_code, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $session_id = session_id();
            $stmt->bind_param("sssssssd", $session_id, $full_name, $email, $phone, $address, $city, $postal_code, $total);
        }
        
        $stmt->execute();
        $order_id = $conn->insert_id;
        $stmt->close();
        
        // Insert order items
        $cart_items = getCartItems();
        foreach ($cart_items as $item) {
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iisid", $order_id, $item['product_id'], $item['name'], $item['quantity'], $item['price']);
            $stmt->execute();
            $stmt->close();
        }
        
        // Clear cart
        if (isset($_SESSION['user_id'])) {
            $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
            $stmt->bind_param("i", $_SESSION['user_id']);
        } else {
            $stmt = $conn->prepare("DELETE FROM cart WHERE session_id = ?");
            $session_id = session_id();
            $stmt->bind_param("s", $session_id);
        }
        $stmt->execute();
        $stmt->close();
        
        $conn->commit();
        return $order_id;
        
    } catch (Exception $e) {
        $conn->rollback();
        return false;
    }
}
?>