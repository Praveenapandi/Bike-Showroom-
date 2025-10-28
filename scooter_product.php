<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: Admin_login.php");
    exit();
}

include_once "Connectiondb.php";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=yamahoo", "root", "root");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Handle form actions
$action = $_POST['action'] ?? $_GET['action'] ?? '';
$message = '';
$message_type = '';

// Create uploads directories if they don't exist
if (!is_dir('uploads/products')) mkdir('uploads/products', 0777, true);
if (!is_dir('uploads/colors')) mkdir('uploads/colors', 0777, true);

// Handle actions
switch ($action) {
    case 'add':
        if ($_POST) {
            try {
                // Handle features
                $features = [];
                if (!empty($_POST['features'])) {
                    foreach ($_POST['features'] as $feature) {
                        if (!empty(trim($feature))) {
                            $features[] = trim($feature);
                        }
                    }
                }
                
                // Handle colors with multiple images (7 images per color)
                $colors = [];
                if (!empty($_POST['color_names'])) {
                    foreach ($_POST['color_names'] as $index => $colorName) {
                        if (!empty(trim($colorName))) {
                            $colorData = [
                                'name' => trim($colorName),
                                'images' => []
                            ];
                            
                            // Handle 7 images for each color
                            for ($imgIndex = 0; $imgIndex < 7; $imgIndex++) {
                                $fileKey = 'color_images_' . $index . '_' . $imgIndex;
                                
                                if (!empty($_FILES[$fileKey]['name'])) {
                                    $colorImageName = time() . '_' . $index . '_' . $imgIndex . '_' . $_FILES[$fileKey]['name'];
                                    $colorImagePath = 'uploads/colors/' . $colorImageName;
                                    
                                    if (move_uploaded_file($_FILES[$fileKey]['tmp_name'], $colorImagePath)) {
                                        $colorData['images'][] = $colorImagePath;
                                    }
                                } else {
                                    // Add empty string for missing images to maintain 7 slots
                                    $colorData['images'][] = '';
                                }
                            }
                            
                            $colors[] = $colorData;
                        }
                    }
                }
                
                // Handle main product image
                $productImage = '';
                if (!empty($_FILES['scooter_product_image']['name'])) {
                    $productImageName = time() . '_' . $_FILES['scooter_product_image']['name'];
                    $productImagePath = 'uploads/products/' . $productImageName;
                    
                    if (move_uploaded_file($_FILES['scooter_product_image']['tmp_name'], $productImagePath)) {
                        $productImage = $productImagePath;
                    }
                }
                
                // Insert into database
                $sql = "INSERT INTO scooter_products 
                        (scooter_id, scooter_product_name, scooter_product_price, scooter_product_image, scooter_product_features, scooter_product_colors, status) 
                        VALUES (?, ?, ?, ?, ?, ?, 1)";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $_POST['scooter_id'],
                    $_POST['scooter_product_name'],
                    $_POST['scooter_product_price'],
                    $productImage,
                    json_encode($features, JSON_UNESCAPED_UNICODE),
                    json_encode($colors, JSON_UNESCAPED_UNICODE)
                ]);
                
                $message = "Scooter product added successfully!";
                $message_type = "success";
                
            } catch (PDOException $e) {
                $message = "Error: " . $e->getMessage();
                $message_type = "error";
            }
        }
        break;
        
    case 'edit':
        if ($_POST) {
            try {
                // Handle features
                $features = [];
                if (!empty($_POST['features'])) {
                    foreach ($_POST['features'] as $feature) {
                        if (!empty(trim($feature))) {
                            $features[] = trim($feature);
                        }
                    }
                }
                
                // Handle colors with multiple images
                $colors = [];
                if (!empty($_POST['color_names'])) {
                    foreach ($_POST['color_names'] as $index => $colorName) {
                        if (!empty(trim($colorName))) {
                            // Initialize with existing images
                            $existingImages = [];
                            if (isset($_POST['existing_color_images'][$index])) {
                                $existingImages = $_POST['existing_color_images'][$index];
                            }
                            
                            $colorData = [
                                'name' => trim($colorName),
                                'images' => $existingImages
                            ];
                            
                            // Handle new image uploads
                            for ($imgIndex = 0; $imgIndex < 7; $imgIndex++) {
                                $fileKey = 'color_images_' . $index . '_' . $imgIndex;
                                
                                if (!empty($_FILES[$fileKey]['name'])) {
                                    $colorImageName = time() . '_' . $index . '_' . $imgIndex . '_' . $_FILES[$fileKey]['name'];
                                    $colorImagePath = 'uploads/colors/' . $colorImageName;
                                    
                                    if (move_uploaded_file($_FILES[$fileKey]['tmp_name'], $colorImagePath)) {
                                        $colorData['images'][$imgIndex] = $colorImagePath;
                                    }
                                }
                            }
                            
                            // Ensure we have exactly 7 images
                            while (count($colorData['images']) < 7) {
                                $colorData['images'][] = '';
                            }
                            $colorData['images'] = array_slice($colorData['images'], 0, 7);
                            
                            $colors[] = $colorData;
                        }
                    }
                }
                
                // Handle main product image
                $productImage = $_POST['existing_product_image'] ?? '';
                if (!empty($_FILES['scooter_product_image']['name'])) {
                    $productImageName = time() . '_' . $_FILES['scooter_product_image']['name'];
                    $productImagePath = 'uploads/products/' . $productImageName;
                    
                    if (move_uploaded_file($_FILES['scooter_product_image']['tmp_name'], $productImagePath)) {
                        $productImage = $productImagePath;
                    }
                }
                
                // Update database
                $sql = "UPDATE scooter_products SET 
                        scooter_id = ?, 
                        scooter_product_name = ?, 
                        scooter_product_price = ?, 
                        scooter_product_image = ?, 
                        scooter_product_features = ?, 
                        scooter_product_colors = ?
                        WHERE scooter_product_id = ?";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $_POST['scooter_id'],
                    $_POST['scooter_product_name'],
                    $_POST['scooter_product_price'],
                    $productImage,
                    json_encode($features, JSON_UNESCAPED_UNICODE),
                    json_encode($colors, JSON_UNESCAPED_UNICODE),
                    $_POST['scooter_product_id']
                ]);
                
                $message = "Scooter product updated successfully!";
                $message_type = "success";
                
            } catch (PDOException $e) {
                $message = "Error: " . $e->getMessage();
                $message_type = "error";
            }
        }
        break;
        
    case 'delete':
        if (isset($_GET['id'])) {
            try {
                $stmt = $pdo->prepare("UPDATE scooter_products SET status = 0 WHERE scooter_product_id = ?");
                $stmt->execute([$_GET['id']]);
                $message = "Scooter product deleted successfully!";
                $message_type = "success";
            } catch (PDOException $e) {
                $message = "Error: " . $e->getMessage();
                $message_type = "error";
            }
        }
        break;
}

// Get all scooters for dropdown
$scooters_stmt = $pdo->query("SELECT scooter_id, scooter_name FROM scooters WHERE status = 1");
$scooters = $scooters_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get product for editing
$edit_product = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM scooter_products WHERE scooter_product_id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($edit_product) {
        $edit_product['scooter_product_features'] = json_decode($edit_product['scooter_product_features'] ?? '[]', true);
        $edit_product['scooter_product_colors'] = json_decode($edit_product['scooter_product_colors'] ?? '[]', true);
        
        if (!is_array($edit_product['scooter_product_features'])) {
            $edit_product['scooter_product_features'] = [];
        }
        if (!is_array($edit_product['scooter_product_colors'])) {
            $edit_product['scooter_product_colors'] = [];
        }
    }
}

// Fetch all products
$products_stmt = $pdo->query("
    SELECT sp.*, s.scooter_name 
    FROM scooter_products sp 
    LEFT JOIN scooters s ON sp.scooter_id = s.scooter_id 
    WHERE sp.status = 1
    ORDER BY sp.created_at DESC
");
$products = $products_stmt->fetchAll(PDO::FETCH_ASSOC);

// Process products data
foreach ($products as &$product) {
    $features = json_decode($product['scooter_product_features'] ?? '[]', true);
    $product['scooter_product_features'] = is_array($features) ? $features : [];
    
    $colors = json_decode($product['scooter_product_colors'] ?? '[]', true);
    $product['scooter_product_colors'] = is_array($colors) ? $colors : [];
    
    // Convert old format to new format if needed
    if (!empty($product['scooter_product_colors']) && !isset($product['scooter_product_colors'][0]['name'])) {
        $newColors = [];
        foreach ($product['scooter_product_colors'] as $color) {
            if (is_string($color)) {
                $newColors[] = ['name' => $color, 'images' => array_fill(0, 7, '')];
            }
        }
        $product['scooter_product_colors'] = $newColors;
    }
}
unset($product);

// Get total count
$total_stmt = $pdo->query("SELECT COUNT(*) as total FROM scooter_products WHERE status = 1");
$total = $total_stmt->fetch(PDO::FETCH_ASSOC)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scooter Product Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
       :root {
            --primary: #2c3e50;
            --secondary: #34495e;
            --accent: #3498db;
            --light: #ecf0f1;
            --success: #2ecc71;
            --danger: #e74c3c;
            --warning: #f39c12;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            background-color: var(--primary);
            color: white;
            height: 100vh;
            position: fixed;
            padding-top: 20px;
        }
        
        .sidebar a {
            color: #bdc3c7;
            padding: 15px 20px;
            text-decoration: none;
            display: block;
            transition: all 0.3s;
        }
        
        .sidebar a:hover, .sidebar a.active {
            color: white;
            background-color: var(--secondary);
        }
        
        .sidebar a i {
            margin-right: 10px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .product-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        
        .card-actions {
            padding: 15px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
        }
        
        .btn-primary {
            background-color: var(--accent);
            border: none;
        }
        
        .btn-success {
            background-color: var(--success);
            border: none;
        }
        
        .btn-danger {
            background-color: var(--danger);
            border: none;
        }
        
        .btn-warning {
            background-color: var(--warning);
            border: none;
        }
        
        .stats-card {
            text-align: center;
            padding: 20px;
        }
        
        .stats-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary);
        }
        
        .pagination .page-item.active .page-link {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .form-container {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .section-title {
            border-bottom: 2px solid var(--primary);
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: var(--primary);
        }
        
        .motor-code {
            background-color: var(--primary);
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .feature-badge {
            background-color: #e3f2fd;
            color: #1976d2;
            padding: 5px 10px;
            border-radius: 15px;
            margin: 3px;
            display: inline-block;
            font-size: 0.85rem;
        }
        
        .color-badge {
            background-color: #fff3cd;
            color: #856404;
            padding: 5px 10px;
            border-radius: 15px;
            margin: 3px;
            display: inline-block;
            font-size: 0.85rem;
        }
        
        .feature-input-group, .color-input-group {
            margin-bottom: 10px;
        }
        
        .features-container, .colors-container {
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 15px;
        }
        
        .product-name {
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 5px;
            font-size: 1.1rem;
        }
        
        .product-price {
            font-weight: bold;
            color: #28a745;
            font-size: 1.2rem;
        }
        
        .price-input {
            max-width: 200px;
        }
        
        .dropdown-toggle::after {
            float: right;
            margin-top: 8px;
        }
        
        .dropdown-menu {
            background-color: var(--secondary);
            border: none;
            border-radius: 0;
        }
        
        .dropdown-item {
            color: #bdc3c7;
            padding: 10px 20px 10px 45px;
        }
        
        .dropdown-item:hover {
            background-color: var(--primary);
            color: white;
        }
        
        .sidebar .dropdown-menu {
            position: static !important;
            transform: none !important;
            width: 100%;
            box-shadow: none;
        }
        
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1055;
        }
        
        .color-section {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6 !important;
            border-radius: 8px;
        }
        
        .image-preview {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .color-image-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 10px;
        }
        
        .color-image-item {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar d-none d-md-block">
            <h3 class="text-center mb-4">MotoAdmin</h3>
            
            <!-- Category Dropdown -->
            <div class="dropdown">
                <a class="d-flex align-items-center justify-content-between dropdown-toggle" 
                   href="#" id="categoryMenu" data-bs-toggle="dropdown" aria-expanded="false">
                    <span><i class="fas fa-list me-2"></i> Category</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="categoryMenu">
                    <li><a class="dropdown-item" href="AddMotorCycle.php"><i class="fas fa-motorcycle me-2"></i> Motorcycle</a></li>
                    <li><a class="dropdown-item" href="AddScooters.php"><i class="fas fa-biking me-2"></i> Scooters</a></li>
                    <li><a class="dropdown-item" href="AddMoped.php"><i class="fas fa-bicycle me-2"></i> Moped</a></li>
                </ul>
            </div>

            <!-- Products Dropdown -->
            <div class="dropdown mt-2">
                <a class="d-flex align-items-center justify-content-between dropdown-toggle" 
                   href="#" id="productMenu" data-bs-toggle="dropdown" aria-expanded="false">
                    <span><i class="fas fa-boxes me-2"></i> Products</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="productMenu">
                    <li><a class="dropdown-item" href="motor_product.php"><i class="fas fa-cogs me-2"></i> Motor Products</a></li>
                    <li><a class="dropdown-item active" href="scooter_product.php"><i class="fas fa-tools me-2"></i> Scooter Products</a></li>
                    <li><a class="dropdown-item" href="Moped_product.php"><i class="fas fa-cog me-2"></i> Moped Products</a></li>
                </ul>
            </div>

            <a href="AddSpareParts.php" class=""><i class="fas fa-wrench"></i> Spare Parts</a>

        </div>

        <!-- Main Content -->
        <div class="col-md-10 main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Scooter Product Management</h2>
                <div>
                    <span class="badge bg-primary"><?php echo $total; ?> Active Products</span>
                </div>
            </div>

            <!-- Toast Notification -->
            <?php if ($message): ?>
            <div class="toast-container">
                <div class="toast align-items-center text-white bg-<?php echo $message_type == 'success' ? 'success' : 'danger'; ?> border-0" role="alert" aria-live="assertive" aria-atomic="true" id="operationToast">
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="fas <?php echo $message_type == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> me-2"></i>
                            <?php echo $message; ?>
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Add/Edit Form -->
            <div class="form-container">
                <h4 class="section-title"><?php echo $edit_product ? 'Edit Product' : 'Add New Product'; ?></h4>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?php echo $edit_product ? 'edit' : 'add'; ?>">
                    <?php if ($edit_product): ?>
                        <input type="hidden" name="scooter_product_id" value="<?php echo $edit_product['scooter_product_id']; ?>">
                        <input type="hidden" name="existing_product_image" value="<?php echo $edit_product['scooter_product_image']; ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Select Scooter:</label>
                                <select name="scooter_id" class="form-control" required>
                                    <option value="">-- Select Scooter --</option>
                                    <?php foreach ($scooters as $scooter): ?>
                                        <option value="<?php echo $scooter['scooter_id']; ?>" 
                                            <?php echo ($edit_product && $edit_product['scooter_id'] == $scooter['scooter_id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($scooter['scooter_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Product Name:</label>
                                <input type="text" name="scooter_product_name" class="form-control"
                                    value="<?php echo $edit_product ? htmlspecialchars($edit_product['scooter_product_name']) : ''; ?>" 
                                    required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Product Price (₹):</label>
                                <input type="number" step="0.01" name="scooter_product_price" class="form-control price-input"
                                    value="<?php echo $edit_product ? $edit_product['scooter_product_price'] : ''; ?>" 
                                    required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Product Image:</label>
                                <input type="file" name="scooter_product_image" class="form-control" accept="image/*">
                                <?php if ($edit_product && $edit_product['scooter_product_image']): ?>
                                    <div class="mt-2">
                                        <img src="<?php echo $edit_product['scooter_product_image']; ?>" class="img-thumbnail image-preview">
                                        <small class="text-muted">Current image</small>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Features:</label>
                        <div id="features-container">
                            <?php if ($edit_product && !empty($edit_product['scooter_product_features'])): ?>
                                <?php foreach ($edit_product['scooter_product_features'] as $feature): ?>
                                    <div class="input-group mb-2">
                                        <input type="text" name="features[]" class="form-control" value="<?php echo htmlspecialchars($feature); ?>" placeholder="Enter feature">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-danger" onclick="removeFeature(this)">Remove</button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="input-group mb-2">
                                    <input type="text" name="features[]" class="form-control" placeholder="Enter feature">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-danger" onclick="removeFeature(this)">Remove</button>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="btn btn-success mt-2" onclick="addFeature()">
                            <i class="fas fa-plus"></i> Add Feature
                        </button>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Colors (7 images per color):</label>
                        <div id="colors-container">
                            <?php if ($edit_product && !empty($edit_product['scooter_product_colors'])): ?>
                                <?php foreach ($edit_product['scooter_product_colors'] as $colorIndex => $color): ?>
                                    <?php 
                                    $colorName = is_array($color) ? ($color['name'] ?? '') : $color;
                                    $colorImages = is_array($color) ? ($color['images'] ?? []) : [];
                                    ?>
                                    <div class="color-section mb-4 p-3 border rounded">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Color Name:</label>
                                                <input type="text" name="color_names[]" class="form-control" value="<?php echo htmlspecialchars($colorName); ?>" placeholder="Color name (e.g., Black, White)" required>
                                            </div>
                                            <div class="col-md-6">
                                                <button type="button" class="btn btn-danger mt-4" onclick="removeColor(this)">Remove Color</button>
                                            </div>
                                        </div>
                                        
                                        <h6>Upload 7 Images for this Color:</h6>
                                        <div class="color-image-grid">
                                            <?php for ($imgIndex = 0; $imgIndex < 7; $imgIndex++): ?>
                                                <div class="color-image-item">
                                                    <label class="form-label small">Image <?php echo $imgIndex + 1; ?>:</label>
                                                    <input type="file" name="color_images_<?php echo $colorIndex; ?>_<?php echo $imgIndex; ?>" class="form-control form-control-sm" accept="image/*">
                                                    
                                                    <?php if (isset($colorImages[$imgIndex]) && !empty($colorImages[$imgIndex])): ?>
                                                        <input type="hidden" name="existing_color_images[<?php echo $colorIndex; ?>][<?php echo $imgIndex; ?>]" value="<?php echo htmlspecialchars($colorImages[$imgIndex]); ?>">
                                                        <div class="mt-2">
                                                            <img src="<?php echo $colorImages[$imgIndex]; ?>" class="img-thumbnail image-preview">
                                                            <small class="text-muted d-block">Current</small>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="color-section mb-4 p-3 border rounded">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Color Name:</label>
                                            <input type="text" name="color_names[]" class="form-control" placeholder="Color name (e.g., Black, White)" required>
                                        </div>
                                        <div class="col-md-6">
                                            <button type="button" class="btn btn-danger mt-4" onclick="removeColor(this)">Remove Color</button>
                                        </div>
                                    </div>
                                    
                                    <h6>Upload 7 Images for this Color:</h6>
                                    <div class="color-image-grid">
                                        <?php for ($imgIndex = 0; $imgIndex < 7; $imgIndex++): ?>
                                            <div class="color-image-item">
                                                <label class="form-label small">Image <?php echo $imgIndex + 1; ?>:</label>
                                                <input type="file" name="color_images_0_<?php echo $imgIndex; ?>" class="form-control form-control-sm" accept="image/*">
                                            </div>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="btn btn-success mt-2" onclick="addColor()">
                            <i class="fas fa-plus"></i> Add Another Color
                        </button>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <?php if ($edit_product): ?>
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-save me-1"></i> Update Product
                            </button>
                            <a href="scooter_product.php" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> Cancel
                            </a>
                        <?php else: ?>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-plus me-1"></i> Add Product
                            </button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Products List -->
            <div class="form-container">
                <h4 class="section-title">Manage Products</h4>
                
                <?php if (empty($products)): ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i> No products found. Add your first product above.
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($products as $product): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100">
                                    <?php if ($product['scooter_product_image']): ?>
                                        <img src="<?php echo $product['scooter_product_image']; ?>" class="product-image" alt="<?php echo htmlspecialchars($product['scooter_product_name']); ?>">
                                    <?php else: ?>
                                        <div class="product-image bg-light d-flex align-items-center justify-content-center">
                                            <i class="fas fa-biking fa-3x text-secondary"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <span class="motor-code"><?php echo htmlspecialchars($product['scooter_name']); ?></span>
                                            <span class="badge bg-success">Active</span>
                                        </div>
                                        
                                        <div class="product-name"><?php echo htmlspecialchars($product['scooter_product_name']); ?></div>
                                        
                                        <div class="product-price mb-3">
                                            ₹<?php echo number_format($product['scooter_product_price'], 2); ?>
                                        </div>
                                        
                                        <?php if (!empty($product['scooter_product_features'])): ?>
                                            <div class="mb-3">
                                                <h6>Features:</h6>
                                                <?php foreach (array_slice($product['scooter_product_features'], 0, 3) as $feature): ?>
                                                    <span class="feature-badge"><?php echo htmlspecialchars($feature); ?></span>
                                                <?php endforeach; ?>
                                                <?php if (count($product['scooter_product_features']) > 3): ?>
                                                    <span class="feature-badge">+<?php echo count($product['scooter_product_features']) - 3; ?> more</span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($product['scooter_product_colors'])): ?>
                                            <div class="mb-3">
                                                <h6>Available Colors:</h6>
                                                <?php foreach (array_slice($product['scooter_product_colors'], 0, 3) as $color): ?>
                                                    <?php 
                                                    $colorName = is_array($color) ? ($color['name'] ?? '') : $color;
                                                    $colorImages = is_array($color) ? ($color['images'] ?? []) : [];
                                                    $nonEmptyImages = array_filter($colorImages);
                                                    ?>
                                                    <div class="mb-2">
                                                        <span class="color-badge"><?php echo htmlspecialchars($colorName); ?></span>
                                                        <?php if (!empty($nonEmptyImages)): ?>
                                                            <div class="mt-1">
                                                                <?php foreach (array_slice($nonEmptyImages, 0, 3) as $image): ?>
                                                                    <img src="<?php echo $image; ?>" class="img-thumbnail me-1" style="width: 40px; height: 40px;">
                                                                <?php endforeach; ?>
                                                                <?php if (count($nonEmptyImages) > 3): ?>
                                                                    <span class="badge bg-secondary">+<?php echo count($nonEmptyImages) - 3; ?> more</span>
                                                                <?php endif; ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endforeach; ?>
                                                <?php if (count($product['scooter_product_colors']) > 3): ?>
                                                    <span class="color-badge">+<?php echo count($product['scooter_product_colors']) - 3; ?> more colors</span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="card-actions">
                                        <a href="?edit=<?php echo $product['scooter_product_id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </a>
                                        <a href="?action=delete&id=<?php echo $product['scooter_product_id']; ?>" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Are you sure you want to delete this product?')">
                                            <i class="fas fa-trash me-1"></i> Delete
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let colorCounter = <?php echo ($edit_product && !empty($edit_product['scooter_product_colors'])) ? count($edit_product['scooter_product_colors']) : 1; ?>;

    function addFeature() {
        const container = document.getElementById('features-container');
        const div = document.createElement('div');
        div.className = 'input-group mb-2';
        div.innerHTML = `
            <input type="text" name="features[]" class="form-control" placeholder="Enter feature">
            <div class="input-group-append">
                <button type="button" class="btn btn-danger" onclick="removeFeature(this)">Remove</button>
            </div>
        `;
        container.appendChild(div);
    }
    
    function removeFeature(button) {
        button.closest('.input-group').remove();
    }
    
    function addColor() {
        const container = document.getElementById('colors-container');
        const colorSection = document.createElement('div');
        colorSection.className = 'color-section mb-4 p-3 border rounded';
        
        let imagesHTML = '';
        for (let imgIndex = 0; imgIndex < 7; imgIndex++) {
            imagesHTML += `
                <div class="color-image-item">
                    <label class="form-label small">Image ${imgIndex + 1}:</label>
                    <input type="file" name="color_images_${colorCounter}_${imgIndex}" class="form-control form-control-sm" accept="image/*">
                </div>
            `;
        }
        
        colorSection.innerHTML = `
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Color Name:</label>
                    <input type="text" name="color_names[]" class="form-control" placeholder="Color name (e.g., Black, White)" required>
                </div>
                <div class="col-md-6">
                    <button type="button" class="btn btn-danger mt-4" onclick="removeColor(this)">Remove Color</button>
                </div>
            </div>
            <h6>Upload 7 Images for this Color:</h6>
            <div class="color-image-grid">
                ${imagesHTML}
            </div>
        `;
        
        container.appendChild(colorSection);
        colorCounter++;
    }
    
    function removeColor(button) {
        const colorSection = button.closest('.color-section');
        if (document.querySelectorAll('.color-section').length > 1) {
            colorSection.remove();
        } else {
            alert('You need to have at least one color!');
        }
    }

    // Show toast notification if there's a message
    document.addEventListener('DOMContentLoaded', function() {
        <?php if ($message): ?>
            var toastEl = document.getElementById('operationToast');
            if (toastEl) {
                var toast = new bootstrap.Toast(toastEl);
                toast.show();
                
                setTimeout(function() {
                    toast.hide();
                }, 5000);
            }
        <?php endif; ?>
        
        // Preview image when file is selected
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        let preview = input.parentNode.querySelector('.image-preview');
                        if (!preview) {
                            preview = document.createElement('img');
                            preview.className = 'img-thumbnail image-preview mt-2';
                            input.parentNode.appendChild(preview);
                            
                            // Add "New" label
                            const newLabel = document.createElement('small');
                            newLabel.className = 'text-success d-block';
                            newLabel.textContent = 'New';
                            input.parentNode.appendChild(newLabel);
                        }
                        preview.src = e.target.result;
                    }
                    reader.readAsDataURL(file);
                }
            });
        });
    });
</script>
</body>
</html>