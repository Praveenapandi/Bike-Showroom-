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

// Validate inputs
if ($scooter_id === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid scooter ID']);
    exit();
}

if ($product_id === 0) {
    // If no specific product ID, use scooter data
    $sql = "SELECT * FROM scooters WHERE scooter_id = ? AND status = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $scooter_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        
        // Process colors data
        $colors = [];
        if (!empty($product['scooter_colors'])) {
            $colors_data = json_decode($product['scooter_colors'], true);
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
        if (!empty($product['scooter_features'])) {
            $features_data = json_decode($product['scooter_features'], true);
            if (is_array($features_data)) {
                $features = $features_data;
            }
        }
        
        // Process specs data
        $specs = [];
        if (!empty($product['scooter_specs'])) {
            $specs_data = json_decode($product['scooter_specs'], true);
            if (is_array($specs_data)) {
                $specs = $specs_data;
            }
        }
        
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
            'features' => $features,
            'colors' => $colors,
            'specs' => $specs
        ];
        
        echo json_encode(['success' => true, ...$response_data]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Scooter not found']);
    }
    
    $stmt->close();
} else {
    // Fetch specific product data
    $sql = "SELECT * FROM scooter_products WHERE scooter_product_id = ? AND scooter_id = ? AND status = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $product_id, $scooter_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        
        // Process colors data
        $colors = [];
        if (!empty($product['scooter_product_colors'])) {
            $colors_data = json_decode($product['scooter_product_colors'], true);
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
        if (!empty($product['scooter_product_features'])) {
            $features_data = json_decode($product['scooter_product_features'], true);
            if (is_array($features_data)) {
                $features = $features_data;
            }
        }
        
        // Process specs data
        $specs = [];
        if (!empty($product['scooter_product_specs'])) {
            $specs_data = json_decode($product['scooter_product_specs'], true);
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