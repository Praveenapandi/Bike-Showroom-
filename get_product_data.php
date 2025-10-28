<?php
// Database connection
$servername = "localhost";
$username   = "root";
$password   = "root";
$database   = "yamahoo";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get product ID from request
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch product details
$sql = "SELECT * FROM motor_products WHERE motor_product_id = $product_id AND status = 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $product = $result->fetch_assoc();
    
    // Decode features and colors
    $features = !empty($product['motor_product_features']) ? 
        json_decode($product['motor_product_features'], true) : [];
    $colors = !empty($product['motor_product_colors']) ? 
        json_decode($product['motor_product_colors'], true) : [];
    
    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'product' => $product,
        'features' => $features,
        'colors' => $colors
    ]);
} else {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Product not found'
    ]);
}

$conn->close();
?>