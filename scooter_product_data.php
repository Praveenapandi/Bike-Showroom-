<?php
// Database connection
$servername = "localhost";
$username   = "root";
$password   = "root";
$database   = "yamahoo";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed']));
}

header('Content-Type: application/json');

// Get parameters
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$type = isset($_GET['type']) ? $_GET['type'] : '';
$scooter_id = isset($_GET['scooter_id']) ? intval($_GET['scooter_id']) : 0;

if ($product_id === 0) {
    // If no specific product ID, use scooter data
    $sql = "SELECT * FROM scooters WHERE scooter_id = $scooter_id AND status = 1";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        
        // Convert scooter data to match product structure
        $response_data = [
            'product' => [
                'scooter_product_id' => 0,
                'scooter_product_name' => $product['scooter_name'],
                'scooter_product_price' => $product['scooter_price'] ?? 0,
                'scooter_product_image' => $product['scooter_img'] ?? '',
                'scooter_product_features' => $product['scooter_features'] ?? '',
                'scooter_product_colors' => $product['scooter_colors'] ?? '',
                'scooter_product_specs' => $product['scooter_specs'] ?? ''
            ],
            'features' => !empty($product['scooter_features']) ? 
                json_decode($product['scooter_features'], true) : [],
            'colors' => !empty($product['scooter_colors']) ? 
                json_decode($product['scooter_colors'], true) : []
        ];
        
        echo json_encode(['success' => true, ...$response_data]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Scooter not found']);
    }
} else {
    // Fetch specific product data
    $sql = "SELECT * FROM scooter_products WHERE scooter_product_id = $product_id AND status = 1";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        
        $response_data = [
            'product' => $product,
            'features' => !empty($product['scooter_product_features']) ? 
                json_decode($product['scooter_product_features'], true) : [],
            'colors' => !empty($product['scooter_product_colors']) ? 
                json_decode($product['scooter_product_colors'], true) : []
        ];
        
        echo json_encode(['success' => true, ...$response_data]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
    }
}

$conn->close();
?>