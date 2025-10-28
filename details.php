<?php
// Database connection
$servername = "localhost";
$username   = "root";
$password   = "root";
$database   = "yamahoo";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$motor_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT * FROM motor_cycle WHERE motor_id = $motor_id AND status = 1";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    header("Location: index.php");
    exit();
}

$motor = $result->fetch_assoc();

// CORRECTED TABLE NAME: motor_products (not motor_product)
$products_sql = "SELECT * FROM motor_products WHERE motor_id = $motor_id AND status = 1";
$products_result = $conn->query($products_sql);
$products = [];
$default_product = null;

if ($products_result->num_rows > 0) {
    while($product = $products_result->fetch_assoc()) {
        $products[] = $product;
        if ($default_product === null) {
            $default_product = $product;
        }
    }
}

$current_product = $default_product ?: $motor;

$features = !empty($current_product['motor_product_features']) ? 
    json_decode($current_product['motor_product_features'], true) : [];
$colors = !empty($current_product['motor_product_colors']) ? 
    json_decode($current_product['motor_product_colors'], true) : [];

$default_color = !empty($colors) ? $colors[0] : null;
$default_color_images = [];

if ($default_color && isset($default_color['images']) && is_array($default_color['images'])) {
    $default_color_images = array_filter($default_color['images']);
} elseif ($default_color && isset($default_color['image'])) {
    $default_color_images = [$default_color['image']];
} elseif (!empty($current_product['motor_product_image'])) {
    $default_color_images = [$current_product['motor_product_image']];
} elseif (!empty($motor['motor_img'])) {
    $default_color_images = [$motor['motor_img']];
}

if (empty($default_color_images)) {
    $default_color_images = ['placeholder.jpg'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($current_product['motor_product_name'] ?? $motor['motor_name']); ?> - TVS Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --tvs-navy: #001f3f;
            --tvs-navy-dark: #00152b;
            --tvs-navy-light: #003366;
            --tvs-dark: #1a1a1a;
            --tvs-light: #f8f9fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            overflow-x: hidden;
            background-color: #f5f5f5;
        }

        .tvs-header {
            background: linear-gradient(135deg, var(--tvs-navy) 0%, var(--tvs-navy-dark) 100%);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 10px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand img {
            height: 40px;
        }

        .nav-link {
            color: white !important;
            font-weight: 500;
            padding: 0.5rem 1rem;
            margin: 0 0.25rem;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .main-container {
            max-width: 1200px;
            margin: 20px auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .title-section {
            text-align: center;
            padding: 30px 20px;
            background: linear-gradient(135deg, #1e3d72 0%, #2c5282 100%);
            color: white;
        }

        .title-section h1 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .variant-section {
            padding: 20px;
            text-align: center;
            background: white;
        }

        .variant-buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .variant-btn {
            background: white;
            border: 2px solid #ccc;
            padding: 12px 25px;
            border-radius: 25px;
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: all 0.3s;
            cursor: pointer;
        }

        .variant-btn.active {
            background: #1e3d72;
            color: white;
            border-color: #1e3d72;
        }

        .variant-btn:hover:not(.active) {
            border-color: #007bff;
            color: #007bff;
            background-color: #f8f9fa;
        }

        .product-section {
            display: flex;
            padding: 40px 20px;
            gap: 40px;
            background: white;
            align-items: flex-start;
        }

        .image-section {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 500px;
        }

        /* PROFESSIONAL BOOTSTRAP CAROUSEL STYLING */
        .image-carousel {
            position: relative;
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            overflow: hidden;
            width: 100%;
            max-width: 500px;
            height: 500px;
        }

        .carousel-item {
            height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
        }

        .product-image-container {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            padding: 20px;
        }

        .product-image {
            max-width: 100%;
            max-height: 100%;
            height: auto;
            width: auto;
            object-fit: contain;
        }

        .image-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            color: #999;
            text-align: center;
        }

        /* Custom Bootstrap Carousel Controls */
        .carousel-control-prev,
        .carousel-control-next {
            width: 50px;
            height: 50px;
            background: rgba(0, 0, 0, 0.7);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0.9;
            transition: all 0.3s ease;
        }

        .carousel-control-prev {
            left: 15px;
        }

        .carousel-control-next {
            right: 15px;
        }

        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            background: rgba(0, 0, 0, 0.9);
            opacity: 1;
            transform: translateY(-50%) scale(1.1);
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            width: 25px;
            height: 25px;
            background-size: 25px 25px;
        }

        /* Custom Bootstrap Carousel Indicators */
        .carousel-indicators {
            margin-bottom: 20px;
        }

        .carousel-indicators [data-bs-target] {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.6);
            border: 2px solid transparent;
            transition: all 0.3s ease;
            margin: 0 5px;
        }

        .carousel-indicators .active {
            background-color: #ffffff;
            border-color: #1e3d72;
            transform: scale(1.3);
        }

        .carousel-indicators [data-bs-target]:hover {
            background-color: #ffffff;
            transform: scale(1.2);
        }

        .no-images-warning {
            position: absolute;
            bottom: 70px;
            left: 50%;
            transform: translateX(-50%);
            background: #fff3cd;
            color: #856404;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 0.9rem;
            z-index: 9;
            white-space: nowrap;
            display: none;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }

        .details-section {
            flex: 1;
            padding-left: 20px;
            max-width: 500px;
        }

        .product-title {
            font-size: 2rem;
            font-weight: bold;
            color: #1e3d72;
            margin-bottom: 30px;
            text-transform: uppercase;
        }

        .features-list {
            margin-bottom: 30px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            font-size: 1rem;
            padding: 8px 0;
        }

        .feature-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #007bff;
            color: white;
            margin-right: 15px;
            flex-shrink: 0;
            font-size: 12px;
        }

        .feature-text {
            color: #333;
            font-weight: 500;
        }

        .colors-section {
            margin-bottom: 30px;
        }

        .colors-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
        }

        .color-options {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            align-items: center;
        }

        .color-option {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 3px solid #ddd;
            cursor: pointer;
            position: relative;
            transition: all 0.25s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .color-option.active {
            border-color: #1e3d72;
            transform: scale(1.15);
            box-shadow: 0 4px 12px rgba(30, 61, 114, 0.4);
        }

        .color-option:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .price-section {
            background: linear-gradient(135deg, #1e3d72 0%, #2c5282 100%);
            color: white;
            padding: 20px 30px;
            border-radius: 10px;
            display: inline-block;
            font-size: 1.5rem;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(30, 61, 114, 0.3);
        }

        .loading {
            display: none;
            text-align: center;
            padding: 50px;
        }

        .variant-content {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            padding: 30px;
            margin-bottom: 40px;
        }

        .specs-title {
            color: var(--tvs-navy);
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
            font-size: 1.8rem;
            font-weight: bold;
        }

        .specs-title:after {
            content: '';
            position: absolute;
            width: 60px;
            height: 3px;
            background-color: #007bff;
            bottom: 0;
            left: 0;
        }

        .specs-table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
        }

        .specs-table th, 
        .specs-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .specs-table th {
            background-color: var(--tvs-light);
            color: var(--tvs-navy);
            font-weight: 600;
            font-size: 1rem;
        }

        .specs-table tr:hover {
            background-color: rgba(0, 31, 63, 0.05);
        }

        @media (max-width: 768px) {
            .product-section {
                flex-direction: column;
                align-items: center;
            }

            .details-section {
                padding-left: 0;
                padding-top: 20px;
                max-width: 100%;
            }

            .image-section {
                min-height: 400px;
            }

            .image-carousel {
                max-width: 100%;
                height: 400px;
            }

            .carousel-item {
                height: 400px;
            }

            .title-section h1 {
                font-size: 1.8rem;
            }

            .product-title {
                font-size: 1.5rem;
            }

            .carousel-control-prev,
            .carousel-control-next {
                width: 40px;
                height: 40px;
            }

            .carousel-control-prev {
                left: 10px;
            }

            .carousel-control-next {
                right: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <?php include_once ('header.php'); ?>
    <div class="main-container">
        <div class="title-section">
            <h1><?php echo htmlspecialchars($motor['motor_name']); ?> Variants</h1>
            <p><?php echo htmlspecialchars($motor['motor_headline']); ?></p>
        </div>

        <div class="variant-section">
            <div class="variant-buttons">
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $index => $product): ?>
                        <a href="#" class="variant-btn <?php echo $index === 0 ? 'active' : ''; ?>" 
                           data-id="<?php echo $product['motor_product_id']; ?>">
                            <?php echo htmlspecialchars($product['motor_product_name']); ?>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <a href="#" class="variant-btn active" data-id="0">
                        <?php echo htmlspecialchars($motor['motor_name']); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="loading" id="loadingIndicator">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Loading product details...</p>
        </div>

        <div class="product-section" id="productSection">
            <div class="image-section" id="imageSection">
                <!-- PROFESSIONAL BOOTSTRAP CAROUSEL -->
                <div id="productCarousel" class="carousel slide image-carousel" data-bs-ride="carousel" data-bs-interval="4000">
                    <!-- Carousel Indicators -->
                    <?php if (!empty($default_color_images) && count($default_color_images) > 1): ?>
                    <div class="carousel-indicators">
                        <?php foreach ($default_color_images as $index => $image): ?>
                            <button type="button" 
                                    data-bs-target="#productCarousel" 
                                    data-bs-slide-to="<?php echo $index; ?>" 
                                    class="<?php echo $index === 0 ? 'active' : ''; ?>" 
                                    aria-current="<?php echo $index === 0 ? 'true' : 'false'; ?>" 
                                    aria-label="Slide <?php echo $index + 1; ?>"></button>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <!-- Carousel Items -->
                    <div class="carousel-inner h-100">
                        <?php if (!empty($default_color_images)): ?>
                            <?php foreach ($default_color_images as $index => $image): ?>
                                <div class="carousel-item h-100 <?php echo $index === 0 ? 'active' : ''; ?>">
                                    <div class="product-image-container">
                                        <?php if (file_exists($image) && $image !== 'placeholder.jpg'): ?>
                                            <img src="<?php echo htmlspecialchars($image); ?>" 
                                                 alt="Product Image <?php echo $index + 1; ?>" 
                                                 class="product-image">
                                        <?php else: ?>
                                            <div class="image-placeholder">
                                                <i class="fas fa-motorcycle fa-3x mb-3"></i>
                                                <p>No image available</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="carousel-item h-100 active">
                                <div class="image-placeholder">
                                    <i class="fas fa-motorcycle fa-3x mb-3"></i>
                                    <p>No product image available</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Carousel Controls - Always Visible When Needed -->
                    <?php if (!empty($default_color_images) && count($default_color_images) > 1): ?>
                    <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                    <?php endif; ?>
                </div>

                <div class="no-images-warning" id="noImagesWarning">
                    ⚠️ No images available for this color
                </div>
            </div>

            <div class="details-section" id="detailsSection">
                <h2 class="product-title" id="productTitle"><?php echo htmlspecialchars($current_product['motor_product_name'] ?? $motor['motor_name']); ?></h2>

                <div class="features-list" id="featuresList">
                    <?php if (!empty($features)): ?>
                        <?php foreach ($features as $feature): ?>
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <span class="feature-text"><?php echo htmlspecialchars($feature); ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="feature-item">
                            <div class="feature-icon"><i class="fas fa-check"></i></div>
                            <span class="feature-text">Powerful Engine</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon"><i class="fas fa-check"></i></div>
                            <span class="feature-text">Advanced Suspension</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon"><i class="fas fa-check"></i></div>
                            <span class="feature-text">Excellent Mileage</span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="colors-section" id="colorsSection">
                    <div class="colors-title">Available Colors:</div>
                    <div class="color-options" id="colorOptions">
                        <?php if (!empty($colors)): ?>
                            <?php foreach ($colors as $index => $color): ?>
                                <?php 
                                if (is_array($color)) {
                                    $color_name = isset($color['name']) ? $color['name'] : 'Color ' . ($index + 1);
                                    $color_images = isset($color['images']) && is_array($color['images']) ? array_filter($color['images']) : [];
                                    $color_value = $color_name;
                                    
                                    if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $color_value)) {
                                        $color_value = '#008000';
                                    }
                                } else {
                                    $color_name = 'Color ' . ($index + 1);
                                    $color_images = [];
                                    $color_value = $color;
                                }
                                ?>
                                <div class="color-option <?php echo $index === 0 ? 'active' : ''; ?>" 
                                     style="background-color: <?php echo htmlspecialchars($color_value); ?>;"
                                     data-color="<?php echo htmlspecialchars($color_value); ?>"
                                     data-color-name="<?php echo htmlspecialchars($color_name); ?>"
                                     data-color-images='<?php echo json_encode($color_images); ?>'
                                     title="<?php echo htmlspecialchars($color_name); ?>">
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="price-section" id="priceSection">
                    ₹ <?php echo number_format($current_product['motor_product_price'] ?? 90000); ?>/-
                </div>
            </div>
        </div>
    </div>

    <div class="main-container mt-4">
        <div class="variant-content">
            <h3 class="specs-title">Specifications</h3>
            <table class="specs-table">
                <thead>
                    <tr>
                        <th>Feature</th>
                        <th>Specification</th>
                    </tr>
                </thead>
                <tbody id="specsTableBody">
                    <?php 
                    $specs = !empty($current_product['motor_product_specs']) ? 
                        json_decode($current_product['motor_product_specs'], true) : [];
                    
                    if (!empty($specs) && is_array($specs)): 
                        foreach ($specs as $key => $value): 
                            if (!empty($value) && is_string($key)): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $key))); ?></strong></td>
                                    <td><?php echo htmlspecialchars($value); ?></td>
                                </tr>
                            <?php endif; 
                        endforeach; 
                    else: ?>
                        <tr>
                            <td><strong>Engine Type</strong></td>
                            <td>Single Cylinder, 4-Stroke</td>
                        </tr>
                        <tr>
                            <td><strong>Displacement</strong></td>
                            <td>124.8 cc</td>
                        </tr>
                        <tr>
                            <td><strong>Max Power</strong></td>
                            <td>11.18 PS @ 7500 rpm</td>
                        </tr>
                        <tr>
                            <td><strong>Max Torque</strong></td>
                            <td>11 Nm @ 6000 rpm</td>
                        </tr>
                        <tr>
                            <td><strong>Fuel System</strong></td>
                            <td>Fuel Injection</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php include_once ('footer.php'); ?>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery for AJAX -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
// Professional Carousel Manager using Bootstrap's built-in carousel
class ProfessionalCarouselManager {
    constructor() {
        this.currentCarousel = null;
        this.init();
    }

    init() {
        this.initializeBootstrapCarousel();
        this.setupEventListeners();
    }

    initializeBootstrapCarousel() {
        const carouselElement = document.getElementById('productCarousel');
        if (carouselElement) {
            this.currentCarousel = new bootstrap.Carousel(carouselElement, {
                interval: 4000,
                wrap: true,
                touch: true
            });
        }
    }

    setupEventListeners() {
        // Color option clicks
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('color-option')) {
                this.changeColor(e.target);
            }
        });

        // Pause on hover
        const carousel = document.getElementById('productCarousel');
        if (carousel) {
            carousel.addEventListener('mouseenter', () => {
                if (this.currentCarousel) {
                    this.currentCarousel.pause();
                }
            });

            carousel.addEventListener('mouseleave', () => {
                if (this.currentCarousel) {
                    this.currentCarousel.cycle();
                }
            });
        }
    }

    changeColor(element) {
        console.log('Color clicked:', element);
        
        // Remove active class from all color options
        document.querySelectorAll('.color-option').forEach(option => {
            option.classList.remove('active');
        });
        
        // Add active class to clicked color
        element.classList.add('active');
        
        const colorImages = JSON.parse(element.getAttribute('data-color-images') || '[]');
        const colorName = element.getAttribute('data-color-name');
        
        console.log('Color changed to:', colorName, 'Images:', colorImages);
        
        if (colorImages && colorImages.length > 0) {
            this.updateCarouselWithImages(colorImages, colorName);
        } else {
            this.showNoImagesWarning();
        }
    }

    updateCarouselWithImages(images, colorName) {
        const carouselInner = document.querySelector('#productCarousel .carousel-inner');
        const carouselIndicators = document.querySelector('#productCarousel .carousel-indicators');
        
        if (!carouselInner) return;

        // Filter valid images
        const validImages = images.filter(img => img && img.trim() !== '');
        
        console.log('Valid images for carousel:', validImages);
        
        if (validImages.length === 0) {
            this.showNoImagesMessage();
            return;
        }

        // Clear existing content
        carouselInner.innerHTML = '';
        
        // Add new carousel items
        validImages.forEach((image, index) => {
            const carouselItem = document.createElement('div');
            carouselItem.className = `carousel-item h-100 ${index === 0 ? 'active' : ''}`;
            
            carouselItem.innerHTML = `
                <div class="product-image-container">
                    <img src="${image}" 
                         alt="${colorName} Image ${index + 1}" 
                         class="product-image"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="image-placeholder" style="display: none;">
                        <i class="fas fa-motorcycle fa-3x mb-3"></i>
                        <p>Image not available</p>
                    </div>
                </div>
            `;
            
            carouselInner.appendChild(carouselItem);
        });

        // Update indicators
        if (carouselIndicators && validImages.length > 1) {
            carouselIndicators.innerHTML = '';
            
            validImages.forEach((image, index) => {
                const indicator = document.createElement('button');
                indicator.type = 'button';
                indicator.setAttribute('data-bs-target', '#productCarousel');
                indicator.setAttribute('data-bs-slide-to', index);
                indicator.setAttribute('aria-label', `Slide ${index + 1}`);
                if (index === 0) {
                    indicator.className = 'active';
                    indicator.setAttribute('aria-current', 'true');
                }
                carouselIndicators.appendChild(indicator);
            });
            carouselIndicators.style.display = 'flex';
        } else if (carouselIndicators) {
            carouselIndicators.style.display = 'none';
        }

        // Update controls visibility
        this.updateControlsVisibility(validImages.length);

        // Reinitialize Bootstrap carousel
        setTimeout(() => {
            if (this.currentCarousel) {
                this.currentCarousel.dispose();
            }
            this.initializeBootstrapCarousel();
        }, 100);
    }

    updateControlsVisibility(slideCount) {
        const prevBtn = document.querySelector('#productCarousel .carousel-control-prev');
        const nextBtn = document.querySelector('#productCarousel .carousel-control-next');
        const indicators = document.querySelector('#productCarousel .carousel-indicators');

        if (slideCount <= 1) {
            if (prevBtn) prevBtn.style.display = 'none';
            if (nextBtn) nextBtn.style.display = 'none';
            if (indicators) indicators.style.display = 'none';
        } else {
            if (prevBtn) prevBtn.style.display = 'flex';
            if (nextBtn) nextBtn.style.display = 'flex';
            if (indicators) indicators.style.display = 'flex';
        }
    }

    showNoImagesMessage() {
        const carouselInner = document.querySelector('#productCarousel .carousel-inner');
        if (carouselInner) {
            carouselInner.innerHTML = `
                <div class="carousel-item h-100 active">
                    <div class="image-placeholder">
                        <i class="fas fa-motorcycle fa-3x mb-3"></i>
                        <p>No images available for this color</p>
                    </div>
                </div>
            `;
        }
        
        this.updateControlsVisibility(1);
    }

    showNoImagesWarning() {
        const warning = document.getElementById('noImagesWarning');
        if (warning) {
            warning.style.display = 'block';
            setTimeout(() => {
                warning.style.display = 'none';
            }, 3000);
        }
    }
}

// Initialize carousel manager when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.carouselManager = new ProfessionalCarouselManager();
});

// AJAX functionality for variant switching
$(document).ready(function() {
    $('.variant-btn').on('click', function(e) {
        e.preventDefault();
        
        $('.variant-btn').removeClass('active');
        $(this).addClass('active');
        
        var productId = $(this).data('id');
        
        $('#loadingIndicator').show();
        $('#productSection').hide();
        
        $.ajax({
            url: 'get_motor_product_data.php',
            type: 'GET',
            data: { 
                id: productId, 
                type: 'motor',
                motor_id: <?php echo $motor_id; ?>
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Update product details
                    $('#productTitle').text(response.product.motor_product_name);
                    $('#priceSection').html('₹ ' + parseFloat(response.product.motor_product_price).toLocaleString('en-IN') + '/-');
                    
                    // Update features
                    var featuresHtml = '';
                    if (response.features && response.features.length > 0) {
                        response.features.forEach(function(feature) {
                            featuresHtml += '<div class="feature-item">' +
                                '<div class="feature-icon"><i class="fas fa-check"></i></div>' +
                                '<span class="feature-text">' + feature + '</span>' +
                            '</div>';
                        });
                    } else {
                        featuresHtml = '<div class="feature-item">' +
                            '<div class="feature-icon"><i class="fas fa-check"></i></div>' +
                            '<span class="feature-text">Powerful Engine</span>' +
                        '</div>' +
                        '<div class="feature-item">' +
                            '<div class="feature-icon"><i class="fas fa-check"></i></div>' +
                            '<span class="feature-text">Advanced Suspension</span>' +
                        '</div>' +
                        '<div class="feature-item">' +
                            '<div class="feature-icon"><i class="fas fa-check"></i></div>' +
                            '<span class="feature-text">Excellent Mileage</span>' +
                        '</div>';
                    }
                    $('#featuresList').html(featuresHtml);
                    
                    // Update colors
                    var colorsHtml = '<div class="colors-title">Available Colors:</div><div class="color-options">';
                    if (response.colors && response.colors.length > 0) {
                        response.colors.forEach(function(color, index) {
                            var colorName = color.name || 'Color ' + (index + 1);
                            var colorImages = color.images && Array.isArray(color.images) ? 
                                color.images.filter(img => img && img.trim() !== '') : [];
                            
                            var colorValue = color.name || '#008000';
                            
                            if (!colorValue.startsWith('#')) {
                                colorValue = '#' + colorValue;
                            }
                            
                            if (!/^#[0-9A-F]{6}$/i.test(colorValue)) {
                                colorValue = '#008000';
                            }
                            
                            colorsHtml += `<div class="color-option ${index === 0 ? 'active' : ''}" 
                                                style="background-color: ${colorValue};"
                                                data-color="${colorValue}"
                                                data-color-name="${colorName}"
                                                data-color-images='${JSON.stringify(colorImages)}'
                                                title="${colorName}">
                                        </div>`;
                        });
                    } else {
                        colorsHtml += `<div class="color-option active" 
                                            style="background-color: #008000;"
                                            data-color="#008000"
                                            data-color-name="Default Green"
                                            data-color-images='[]'
                                            title="Default Green">
                                    </div>`;
                    }
                    colorsHtml += '</div>';
                    $('#colorsSection').html(colorsHtml);
                    
                    // Update carousel with first color's images
                    var firstColorImages = [];
                    if (response.colors && response.colors.length > 0 && response.colors[0].images) {
                        firstColorImages = response.colors[0].images.filter(img => img && img.trim() !== '');
                    }
                    
                    if (firstColorImages.length === 0 && response.product.motor_product_image) {
                        firstColorImages = [response.product.motor_product_image];
                    }
                    
                    if (firstColorImages.length === 0 && response.product.motor_img) {
                        firstColorImages = [response.product.motor_img];
                    }
                    
                    if (firstColorImages.length > 0 && window.carouselManager) {
                        window.carouselManager.updateCarouselWithImages(firstColorImages, response.colors && response.colors[0] ? response.colors[0].name : 'Default');
                    } else if (window.carouselManager) {
                        window.carouselManager.showNoImagesMessage();
                    }
                    
                    // Update specifications
                    if (response.specs && Object.keys(response.specs).length > 0) {
                        updateSpecifications(response.specs);
                    } else if (response.product.motor_product_specs) {
                        var specs = typeof response.product.motor_product_specs === 'string' 
                            ? JSON.parse(response.product.motor_product_specs) 
                            : response.product.motor_product_specs;
                        updateSpecifications(specs);
                    } else {
                        updateSpecifications(null);
                    }
                    
                } else {
                    alert('Error: ' + (response.message || 'Failed to load product data'));
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                alert('Error loading product data! Please try again.');
            },
            complete: function() {
                $('#loadingIndicator').hide();
                $('#productSection').show();
            }
        });
    });
});

function updateSpecifications(specs) {
    var specsHtml = '';
    
    if (specs && Object.keys(specs).length > 0) {
        Object.keys(specs).forEach(function(key) {
            if (specs[key] && typeof specs[key] === 'string') {
                specsHtml += '<tr>' +
                    '<td><strong>' + key.replace(/_/g, ' ').replace(/\w\S*/g, function(txt) {
                        return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
                    }) + '</strong></td>' +
                    '<td>' + specs[key] + '</td>' +
                '</tr>';
            }
        });
    } else {
        // Default specifications
        specsHtml = '<tr>' +
            '<td><strong>Engine Type</strong></td>' +
            '<td>Single Cylinder, 4-Stroke</td>' +
        '</tr>' +
        '<tr>' +
            '<td><strong>Displacement</strong></td>' +
            '<td>124.8 cc</td>' +
        '</tr>' +
        '<tr>' +
            '<td><strong>Max Power</strong></td>' +
            '<td>11.18 PS @ 7500 rpm</td>' +
        '</tr>' +
        '<tr>' +
            '<td><strong>Max Torque</strong></td>' +
            '<td>11 Nm @ 6000 rpm</td>' +
        '</tr>' +
        '<tr>' +
            '<td><strong>Fuel System</strong></td>' +
            '<td>Fuel Injection</td>' +
        '</tr>';
    }
    
    $('#specsTableBody').html(specsHtml);
}
</script>
</body>
</html>
<?php $conn->close(); ?>