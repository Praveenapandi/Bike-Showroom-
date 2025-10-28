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

$moped_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT * FROM moped WHERE moped_id = $moped_id AND status = 1";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    header("Location: index.php");
    exit();
}

$moped = $result->fetch_assoc();

$products_sql = "SELECT * FROM moped_products WHERE moped_id = $moped_id AND status = 1";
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

$current_product = $default_product ?: $moped;

$features = !empty($current_product['moped_product_features']) ? 
    json_decode($current_product['moped_product_features'], true) : [];
$colors = !empty($current_product['moped_product_colors']) ? 
    json_decode($current_product['moped_product_colors'], true) : [];

$default_color = !empty($colors) ? $colors[0] : null;
$default_color_images = [];

if ($default_color && isset($default_color['images']) && is_array($default_color['images'])) {
    $default_color_images = array_filter($default_color['images']);
} elseif ($default_color && isset($default_color['image'])) {
    $default_color_images = [$default_color['image']];
} elseif (!empty($current_product['moped_product_image'])) {
    $default_color_images = [$current_product['moped_product_image']];
} elseif (!empty($moped['moped_img'])) {
    $default_color_images = [$moped['moped_img']];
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
    <title><?php echo htmlspecialchars($current_product['moped_product_name'] ?? $moped['moped_name']); ?> - TVS Motor</title>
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

        .image-carousel {
            position: relative;
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            overflow: hidden;
            width: 100%;
            max-width: 500px;
            height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .carousel-inner {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .carousel-item {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .carousel-item.active {
            opacity: 1;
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

        .carousel-control {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0,0,0,0.7);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            font-size: 1.5rem;
            font-weight: bold;
            opacity: 0.9;
        }

        .carousel-control:hover {
            background: rgba(0,0,0,0.9);
            transform: translateY(-50%) scale(1.1);
            opacity: 1;
        }

        .carousel-control-prev {
            left: 20px;
        }

        .carousel-control-next {
            right: 20px;
        }

        .carousel-indicators {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            justify-content: center;
            align-items: center;
            list-style: none;
            padding: 10px 15px;
            margin: 0;
            z-index: 100;
            background: rgba(0,0,0,0.3);
            border-radius: 25px;
            backdrop-filter: blur(5px);
        }

        .carousel-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.6);
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .carousel-indicator.active {
            background-color: #1e3d72;
            border-color: white;
            transform: scale(1.3);
        }

        .carousel-indicator:hover {
            background-color: #1e3d72;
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

            .title-section h1 {
                font-size: 1.8rem;
            }

            .product-title {
                font-size: 1.5rem;
            }

            .carousel-control {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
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
            <h1><?php echo htmlspecialchars($moped['moped_name']); ?> Variants</h1>
            <p><?php echo htmlspecialchars($moped['moped_headline']); ?></p>
        </div>

        <div class="variant-section">
            <div class="variant-buttons">
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $index => $product): ?>
                        <a href="#" class="variant-btn <?php echo $index === 0 ? 'active' : ''; ?>" 
                           data-id="<?php echo $product['moped_product_id']; ?>">
                            <?php echo htmlspecialchars($product['moped_product_name']); ?>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <a href="#" class="variant-btn active" data-id="0">
                        <?php echo htmlspecialchars($moped['moped_name']); ?>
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
                <div class="image-carousel" id="imageCarousel">
                    <div class="carousel-inner" id="carouselInner">
                        <?php if (!empty($default_color_images)): ?>
                            <?php foreach ($default_color_images as $index => $image): ?>
                                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>" data-index="<?php echo $index; ?>">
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
                            <div class="carousel-item active">
                                <div class="image-placeholder">
                                    <i class="fas fa-motorcycle fa-3x mb-3"></i>
                                    <p>No product image available</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Always render carousel controls - JavaScript will handle visibility -->
                    <button class="carousel-control carousel-control-prev" id="carouselPrev">❮</button>
                    <button class="carousel-control carousel-control-next" id="carouselNext">❯</button>
                    
                    <div class="carousel-indicators" id="carouselIndicators">
                        <?php if (!empty($default_color_images) && count($default_color_images) > 1): ?>
                            <?php foreach ($default_color_images as $index => $image): ?>
                                <div class="carousel-indicator <?php echo $index === 0 ? 'active' : ''; ?>" 
                                     data-index="<?php echo $index; ?>"></div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <div class="no-images-warning" id="noImagesWarning">
                        ⚠️ No images available for this color
                    </div>
                </div>
            </div>

            <div class="details-section" id="detailsSection">
                <h2 class="product-title" id="productTitle"><?php echo htmlspecialchars($current_product['moped_product_name'] ?? $moped['moped_name']); ?></h2>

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
                            <span class="feature-text">ETH Engine</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon"><i class="fas fa-check"></i></div>
                            <span class="feature-text">15% More Mileage</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon"><i class="fas fa-check"></i></div>
                            <span class="feature-text">Excellent Power & Pick Up</span>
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
                                    $color_value = $color_name; // Use the name field directly as it contains hex codes
                                    
                                    // Ensure it's a valid hex color
                                    if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $color_value)) {
                                        $color_value = '#008000'; // Fallback to green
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
                    ₹ <?php echo number_format($current_product['moped_product_price'] ?? 47754); ?>/-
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
                    if (!empty($current_product['moped_product_specs'])) {  
                     $specs = json_decode($current_product['moped_product_specs'], true);
                        if (is_array($specs)) {
                            foreach ($specs as $feature => $specification) {
                                echo "<tr><td>" . htmlspecialchars($feature) . "</td><td>" . htmlspecialchars($specification) . "</td></tr>";
                            }
                        }
                    } else {
                        $default_specs = [
                            'Engine' => '109.7 cc, 4-stroke, Air-cooled, SOHC, 2-valve, FI',
                            'Power' => '7.88 PS @ 7,350 rpm',
                            'Torque' => '8.8 Nm @ 5,500 rpm',
                            'Transmission' => 'CVT (Automatic)',
                            'Cooling System' => 'Air-cooled',
                            'Fuel System' => 'Fuel Injection (FI)',
                            'Frame Type' => 'Underbone',
                            'Front Suspension' => 'Telescopic Forks',
                            'Rear Suspension' => 'Unit Swing with Hydraulic Damper',
                            'Brakes (Front)' => '220 mm Disc with CBS',
                            'Brakes (Rear)' => '130 mm Drum with CBS',
                            'Braking System' => 'Synchronized Braking System (SBS)',
                            'Tyres (Front)' => '90/100-10 Tubeless',
                            'Tyres (Rear)' => '90/100-10 Tubeless',
                            'Wheels' => 'Alloy',
                            'Kerb Weight' => '~108 kg',
                            'Fuel Tank Capacity' => '5 Litres',
                            'Seat Height' => '765 mm',
                            'Ground Clearance' => '160 mm',
                            'Top Speed' => '~85 km/h',
                            'Mileage (Approx.)' => '60-65 km/l'
                        ];
                        
                        foreach ($default_specs as $feature => $specification) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($feature) . "</td>";
                            echo "<td>" . htmlspecialchars($specification) . "</td>";
                            echo "</tr>";
                        }
                    }
                    ?>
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
    // Enhanced Carousel functionality
    class Carousel {
        constructor() {
            this.currentSlide = 0;
            this.totalSlides = 0;
            this.carouselInterval = null;
            this.init();
        }

        init() {
            this.updateCarouselState();
            this.setupEventListeners();
            this.updateControlsVisibility();
            this.startAutoPlay();
        }

        setupEventListeners() {
            // Previous button
            const prevBtn = document.getElementById('carouselPrev');
            const nextBtn = document.getElementById('carouselNext');
            
            if (prevBtn) {
                prevBtn.addEventListener('click', () => this.prevSlide());
            }
            
            if (nextBtn) {
                nextBtn.addEventListener('click', () => this.nextSlide());
            }

            // Indicator clicks using event delegation
            document.addEventListener('click', (e) => {
                if (e.target.classList.contains('carousel-indicator')) {
                    const index = parseInt(e.target.getAttribute('data-index'));
                    this.goToSlide(index);
                }
            });

            // Color option clicks
            document.addEventListener('click', (e) => {
                if (e.target.classList.contains('color-option')) {
                    this.changeColor(e.target);
                }
            });

            // Pause on hover
            const carousel = document.getElementById('imageCarousel');
            if (carousel) {
                carousel.addEventListener('mouseenter', () => {
                    this.stopAutoPlay();
                });

                carousel.addEventListener('mouseleave', () => {
                    this.startAutoPlay();
                });
            }

            // Keyboard navigation
            document.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowLeft') {
                    this.prevSlide();
                } else if (e.key === 'ArrowRight') {
                    this.nextSlide();
                }
            });
        }

        updateCarouselState() {
            const slides = document.querySelectorAll('.carousel-item');
            const indicators = document.querySelectorAll('.carousel-indicator');
            
            this.totalSlides = slides.length;
            
            // Update slides
            slides.forEach((slide, index) => {
                if (index === this.currentSlide) {
                    slide.classList.add('active');
                } else {
                    slide.classList.remove('active');
                }
            });
            
            // Update indicators
            indicators.forEach((indicator, index) => {
                if (index === this.currentSlide) {
                    indicator.classList.add('active');
                } else {
                    indicator.classList.remove('active');
                }
            });

            this.updateControlsVisibility();
        }

        updateControlsVisibility() {
            const prevBtn = document.getElementById('carouselPrev');
            const nextBtn = document.getElementById('carouselNext');
            const indicators = document.getElementById('carouselIndicators');

            // Show/hide controls based on number of slides
            if (this.totalSlides <= 1) {
                if (prevBtn) prevBtn.style.display = 'none';
                if (nextBtn) nextBtn.style.display = 'none';
                if (indicators) indicators.style.display = 'none';
            } else {
                if (prevBtn) prevBtn.style.display = 'flex';
                if (nextBtn) nextBtn.style.display = 'flex';
                if (indicators) indicators.style.display = 'flex';
            }
        }

        showSlide(index) {
            this.currentSlide = index;
            this.updateCarouselState();
        }

        nextSlide() {
            if (this.totalSlides > 1) {
                const nextIndex = (this.currentSlide + 1) % this.totalSlides;
                this.showSlide(nextIndex);
            }
        }

        prevSlide() {
            if (this.totalSlides > 1) {
                const prevIndex = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
                this.showSlide(prevIndex);
            }
        }

        goToSlide(index) {
            if (this.totalSlides > 1 && index >= 0 && index < this.totalSlides) {
                this.showSlide(index);
            }
        }

        startAutoPlay() {
            if (this.totalSlides > 1) {
                this.stopAutoPlay();
                this.carouselInterval = setInterval(() => {
                    this.nextSlide();
                }, 4000);
            }
        }

        stopAutoPlay() {
            if (this.carouselInterval) {
                clearInterval(this.carouselInterval);
                this.carouselInterval = null;
            }
        }

        // Enhanced Color Change Function
        changeColor(element) {
            document.querySelectorAll('.color-option').forEach(option => {
                option.classList.remove('active');
            });
            element.classList.add('active');
            
            const colorImages = JSON.parse(element.getAttribute('data-color-images'));
            const colorName = element.getAttribute('data-color-name');
            
            console.log('Color changed to:', colorName, 'Images:', colorImages);
            
            if (colorImages && colorImages.length > 0) {
                this.updateCarouselWithImages(colorImages, colorName);
            } else {
                this.showNoImagesWarning();
            }
        }

        // Function to update carousel with new images
        updateCarouselWithImages(images, colorName) {
            const carouselInner = document.getElementById('carouselInner');
            const carouselIndicators = document.getElementById('carouselIndicators');
            
            if (!carouselInner) return;

            // Clear existing content
            carouselInner.innerHTML = '';
            
            // Filter valid images
            const validImages = images.filter(img => img && img.trim() !== '');
            
            if (validImages.length === 0) {
                this.showNoImagesMessage();
                return;
            }

            // Add new carousel items
            validImages.forEach((image, index) => {
                const carouselItem = document.createElement('div');
                carouselItem.className = `carousel-item ${index === 0 ? 'active' : ''}`;
                carouselItem.setAttribute('data-index', index);
                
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
            if (carouselIndicators) {
                carouselIndicators.innerHTML = '';
                
                if (validImages.length > 1) {
                    validImages.forEach((image, index) => {
                        const indicator = document.createElement('div');
                        indicator.className = `carousel-indicator ${index === 0 ? 'active' : ''}`;
                        indicator.setAttribute('data-index', index);
                        carouselIndicators.appendChild(indicator);
                    });
                }
            }
            
            // Update carousel variables and restart
            this.currentSlide = 0;
            this.totalSlides = validImages.length;
            
            // Reinitialize carousel
            setTimeout(() => {
                this.updateCarouselState();
                this.startAutoPlay();
            }, 100);
        }

        showNoImagesMessage() {
            const carouselInner = document.getElementById('carouselInner');
            if (carouselInner) {
                carouselInner.innerHTML = `
                    <div class="carousel-item active">
                        <div class="image-placeholder">
                            <i class="fas fa-motorcycle fa-3x mb-3"></i>
                            <p>No images available for this color</p>
                        </div>
                    </div>
                `;
            }
            
            this.totalSlides = 1;
            this.currentSlide = 0;
            this.updateControlsVisibility();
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

    // Initialize carousel when DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize carousel
        window.carousel = new Carousel();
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
                url: 'get_moped_product_data.php',
                type: 'GET',
                data: { 
                    id: productId, 
                    type: 'moped',
                    moped_id: <?php echo $moped_id; ?>
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        console.log('Product data loaded:', response);
                        
                        // Update product details
                        $('#productTitle').text(response.product.moped_product_name);
                        $('#priceSection').html('₹ ' + parseFloat(response.product.moped_product_price).toLocaleString('en-IN') + '/-');
                        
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
                            // Default features if none provided
                            featuresHtml = '<div class="feature-item">' +
                                '<div class="feature-icon"><i class="fas fa-check"></i></div>' +
                                '<span class="feature-text">ETH Engine</span>' +
                            '</div>' +
                            '<div class="feature-item">' +
                                '<div class="feature-icon"><i class="fas fa-check"></i></div>' +
                                '<span class="feature-text">15% More Mileage</span>' +
                            '</div>' +
                            '<div class="feature-item">' +
                                '<div class="feature-icon"><i class="fas fa-check"></i></div>' +
                                '<span class="feature-text">Excellent Power & Pick Up</span>' +
                            '</div>';
                        }
                        $('#featuresList').html(featuresHtml);
                        
                        // Update colors - using hex codes directly from database
                        var colorsHtml = '<div class="colors-title">Available Colors:</div><div class="color-options">';
                        if (response.colors && response.colors.length > 0) {
                            response.colors.forEach(function(color, index) {
                                var colorName = color.name || 'Color ' + (index + 1);
                                var colorImages = color.images && Array.isArray(color.images) ? 
                                    color.images.filter(img => img && img.trim() !== '') : [];
                                
                                // Use the color value directly from database (hex code)
                                var colorValue = color.name || '#008000';
                                
                                // Validate and ensure it's a proper hex color
                                if (!colorValue.startsWith('#')) {
                                    colorValue = '#' + colorValue;
                                }
                                
                                // Basic hex color validation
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
                            // Default color if none provided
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
                        
                        if (firstColorImages.length === 0 && response.product.moped_product_image) {
                            firstColorImages = [response.product.moped_product_image];
                        }
                        
                        if (firstColorImages.length === 0 && response.product.moped_img) {
                            firstColorImages = [response.product.moped_img];
                        }
                        
                        console.log('First color images:', firstColorImages);
                        
                        if (firstColorImages.length > 0 && window.carousel) {
                            window.carousel.updateCarouselWithImages(firstColorImages, response.colors && response.colors[0] ? response.colors[0].name : 'Default');
                        } else if (window.carousel) {
                            window.carousel.showNoImagesMessage();
                        }
                        
                        // Update specifications
                        if (response.specs && Object.keys(response.specs).length > 0) {
                            updateSpecifications(response.specs);
                        } else if (response.product.moped_product_specs) {
                            var specs = typeof response.product.moped_product_specs === 'string' 
                                ? JSON.parse(response.product.moped_product_specs) 
                                : response.product.moped_product_specs;
                            updateSpecifications(specs);
                        } else {
                            // Use default specs
                            updateSpecifications(null);
                        }
                        
                    } else {
                        alert('Error: ' + (response.message || 'Failed to load product data'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    console.error('Response text:', xhr.responseText);
                    alert('Error loading product data! Please try again.');
                },
                complete: function() {
                    $('#loadingIndicator').hide();
                    $('#productSection').show();
                    
                    // Re-initialize carousel for new color options
                    setTimeout(() => {
                        if (window.carousel) {
                            window.carousel.setupEventListeners();
                        }
                    }, 500);
                }
            });
        });
    });

    function updateSpecifications(specs) {
        var specsHtml = '';
        
        if (specs && Object.keys(specs).length > 0) {
            for (var feature in specs) {
                if (specs.hasOwnProperty(feature)) {
                    specsHtml += '<tr>' +
                        '<td>' + feature + '</td>' +
                        '<td>' + specs[feature] + '</td>' +
                        '</tr>';
                }
            }
        } else {
            // Default specs if none provided
            var defaultSpecs = {
                'Engine': '109.7 cc, 4-stroke, Air-cooled, SOHC, 2-valve, FI',
                'Power': '7.88 PS @ 7,350 rpm',
                'Torque': '8.8 Nm @ 5,500 rpm',
                'Transmission': 'CVT (Automatic)',
                'Cooling System': 'Air-cooled',
                'Fuel System': 'Fuel Injection (FI)',
                'Frame Type': 'Underbone',
                'Front Suspension': 'Telescopic Forks',
                'Rear Suspension': 'Unit Swing with Hydraulic Damper',
                'Brakes (Front)': '220 mm Disc with CBS',
                'Brakes (Rear)': '130 mm Drum with CBS',
                'Braking System': 'Synchronized Braking System (SBS)',
                'Tyres (Front)': '90/100-10 Tubeless',
                'Tyres (Rear)': '90/100-10 Tubeless',
                'Wheels': 'Alloy',
                'Kerb Weight': '~108 kg',
                'Fuel Tank Capacity': '5 Litres',
                'Seat Height': '765 mm',
                'Ground Clearance': '160 mm',
                'Top Speed': '~85 km/h',
                'Mileage (Approx.)': '60-65 km/l'
            };
            
            for (var feature in defaultSpecs) {
                if (defaultSpecs.hasOwnProperty(feature)) {
                    specsHtml += '<tr>' +
                        '<td>' + feature + '</td>' +
                        '<td>' + defaultSpecs[feature] + '</td>' +
                        '</tr>';
                }
            }
        }
        
        $('#specsTableBody').html(specsHtml);
    }
    </script>
</body>
</html>
<?php $conn->close(); ?>