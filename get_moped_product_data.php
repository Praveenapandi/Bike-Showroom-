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
$moped_id = isset($_GET['moped_id']) ? intval($_GET['moped_id']) : 0; // Fixed parameter name

// Validate inputs
if ($moped_id === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid moped ID']);
    exit();
}

if ($product_id === 0) {
    // If no specific product ID, use moped data
    $sql = "SELECT * FROM moped WHERE moped_id = ? AND status = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $moped_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        
        // Process colors data
        $colors = [];
        if (!empty($product['moped_colors'])) {
            $colors_data = json_decode($product['moped_colors'], true);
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
        if (!empty($product['moped_features'])) {
            $features_data = json_decode($product['moped_features'], true);
            if (is_array($features_data)) {
                $features = $features_data;
            }
        }
        
        // Process specs data
        $specs = [];
        if (!empty($product['moped_specs'])) {
            $specs_data = json_decode($product['moped_specs'], true);
            if (is_array($specs_data)) {
                $specs = $specs_data;
            }
        }
        
        // Convert moped data to match product structure
        $response_data = [
            'product' => [
                'moped_product_id' => 0,
                'moped_product_name' => $product['moped_name'],
                'moped_product_price' => $product['moped_price'] ?? 0,
                'moped_product_image' => $product['moped_img'] ?? '',
                'moped_product_features' => $product['moped_features'] ?? '',
                'moped_product_colors' => $product['moped_colors'] ?? '',
                'moped_product_specs' => $product['moped_specs'] ?? ''
            ],
            'features' => $features,
            'colors' => $colors,
            'specs' => $specs
        ];
        
        echo json_encode(['success' => true, ...$response_data]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Moped not found']);
    }
    
    $stmt->close();
} else {
    // Fetch specific product data
    $sql = "SELECT * FROM moped_products WHERE moped_product_id = ? AND moped_id = ? AND status = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $product_id, $moped_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        
        // Process colors data
        $colors = [];
        if (!empty($product['moped_product_colors'])) {
            $colors_data = json_decode($product['moped_product_colors'], true);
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
        if (!empty($product['moped_product_features'])) {
            $features_data = json_decode($product['moped_product_features'], true);
            if (is_array($features_data)) {
                $features = $features_data;
            }
        }
        
        // Process specs data
        $specs = [];
        if (!empty($product['moped_product_specs'])) {
            $specs_data = json_decode($product['moped_product_specs'], true);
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