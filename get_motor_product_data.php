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
$motor_id = isset($_GET['motor_id']) ? intval($_GET['motor_id']) : 0;

// Validate inputs
if ($motor_id === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid motor ID']);
    exit();
}

if ($product_id === 0) {
    // If no specific product ID, use motor data
    $sql = "SELECT * FROM motor_cycle WHERE motor_id = ? AND status = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $motor_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        
        // Process colors data
        $colors = [];
        if (!empty($product['motor_colors'])) {
            $colors_data = json_decode($product['motor_colors'], true);
            if (is_array($colors_data)) {
                foreach ($colors_data as $color) {
                    if (is_array($color)) {
                        // Ensure color has proper structure
                        $processed_color = [
                            'name' => $color['name'] ?? 'Color',
                            'images' => isset($color['images']) && is_array($color['images']) ? 
                                array_filter($color['images']) : []
                        ];
                        $colors[] = $processed_color;
                    }
                }
            }
        }
        
        // Process features data
        $features = [];
        if (!empty($product['motor_features'])) {
            $features_data = json_decode($product['motor_features'], true);
            if (is_array($features_data)) {
                $features = $features_data;
            }
        }
        
        // Process specs data
        $specs = [];
        if (!empty($product['motor_specs'])) {
            $specs_data = json_decode($product['motor_specs'], true);
            if (is_array($specs_data)) {
                $specs = $specs_data;
            }
        }
        
        // Convert motor data to match product structure
        $response_data = [
            'product' => [
                'motor_product_id' => 0,
                'motor_product_name' => $product['motor_name'],
                'motor_product_price' => $product['motor_price'] ?? 0,
                'motor_product_image' => $product['motor_img'] ?? '',
                'motor_product_features' => $product['motor_features'] ?? '',
                'motor_product_colors' => $product['motor_colors'] ?? '',
                'motor_product_specs' => $product['motor_specs'] ?? ''
            ],
            'features' => $features,
            'colors' => $colors,
            'specs' => $specs
        ];
        
        echo json_encode(['success' => true, ...$response_data]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Motor not found']);
    }
    
    $stmt->close();
} else {
    // Fetch specific product data - CORRECTED TABLE NAME: motor_products
    $sql = "SELECT * FROM motor_products WHERE motor_product_id = ? AND motor_id = ? AND status = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $product_id, $motor_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        
        // Process colors data
        $colors = [];
        if (!empty($product['motor_product_colors'])) {
            $colors_data = json_decode($product['motor_product_colors'], true);
            if (is_array($colors_data)) {
                foreach ($colors_data as $color) {
                    if (is_array($color)) {
                        // Ensure color has proper structure
                        $processed_color = [
                            'name' => $color['name'] ?? 'Color',
                            'images' => isset($color['images']) && is_array($color['images']) ? 
                                array_filter($color['images']) : []
                        ];
                        $colors[] = $processed_color;
                    }
                }
            }
        }
        
        // Process features data
        $features = [];
        if (!empty($product['motor_product_features'])) {
            $features_data = json_decode($product['motor_product_features'], true);
            if (is_array($features_data)) {
                $features = $features_data;
            }
        }
        
        // Process specs data
        $specs = [];
        if (!empty($product['motor_product_specs'])) {
            $specs_data = json_decode($product['motor_product_specs'], true);
            if (is_array($specs_data)) {
                $specs = $specs_data;
            }
        }
        
        $response_data = [
            'product' => $product,
            'features' => $features,
            'colors' => $colors,
            'specs' => $specs
        ];
        
        echo json_encode(['success' => true, ...$response_data]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
    }
    
    $stmt->close();
}

$conn->close();
?>