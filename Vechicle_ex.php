<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TVS Motor Company - Ride the Future</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Racing+Sans+One&display=swap" rel="stylesheet">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
       :root {
    --tvs-red: #002366; 
    --tvs-dark: #1a1a1a;
    --tvs-light: #f8f9fa;
    --tvs-accent: #ffc107;
}
        
        /* General Styles */
        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.7;
            color: var(--tvs-dark);
            overflow-x: hidden;
        }
        
        .accordion-button::after {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23002366'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
        }

        h1, h2, h3, h4, h5, h6 {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        
        
        /* Button Styles */
        .btn-tvs {
            padding: 10px 25px;
            border-radius: 30px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-size: 14px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        
      
        
        .btn-tvs-primary {
            background-color: var(--tvs-red);
            border: 2px solid var(--tvs-red);
            color: white;
        }
        
        .btn-tvs-primary:hover {
    box-shadow: 0 10px 20px rgba(0, 35, 102, 0.3); /* Updated rgba value */
}
        
        .btn-tvs-primary:hover::before {
            transform: scaleY(0);
        }
        
        .btn-tvs-outline {
            background-color: transparent;
            border: 2px solid var(--tvs-red);
            color: var(--tvs-red);
        }
        
        .btn-tvs-outline:hover {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(227, 6, 19, 0.3);
        }
        
        .btn-tvs-outline::before {
            transform: scaleY(0);
            transform-origin: top;
        }
        
        .btn-tvs-outline:hover::before {
            transform: scaleY(1);
        }
        
        /* Section Styles */
        .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 40px;
            font-family: 'Racing Sans One', cursive;
            color: var(--tvs-dark);
            font-size: 2.5rem;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 3px;
            background-color: var(--tvs-red);
        }
        
        .section-padding {
            padding: 100px 0;
        }
        
        /* Heater Section */
        .heater-section {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://www.tvsmotor.com/-/media/Project/Websites/TVS-Motor/TVS-Motor-New/Images/Homepage-Banner/apache-rtr-310-homepage-banner.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 120px 0;
            text-align: center;
            position: relative;
        }
        
        .heater-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .heater-title {
            font-size: 3.5rem;
             font-weight: 700;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.6);
            margin-bottom: 1rem;
            
            animation: fadeInDown 1s ease;
        }
        
        .heater-subtitle {
            font-size: 1.5rem;
            margin-bottom: 30px;
            animation: fadeInUp 1s ease 0.3s both;
        }
        
        .heater-buttons {
            animation: fadeInUp 1s ease 0.6s both;
        }
        
        /* Forms */
        .form-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            padding: 40px;
            transition: all 0.4s ease;
            border: 1px solid rgba(0,0,0,0.05);
        }
        
        .form-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.12);
        }
        
        .form-control {
            height: 50px;
            border-radius: 5px;
            border: 1px solid #e0e0e0;
            padding: 10px 15px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--tvs-red);
            box-shadow: 0 0 0 0.25rem rgba(227, 6, 19, 0.25);
        }
        
        textarea.form-control {
            height: auto;
            min-height: 120px;
        }
        
        /* Vehicle Exchange Section */
        .exchange-section {
            background-color: var(--tvs-light);
            position: relative;
            overflow: hidden;
        }
        
        .exchange-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            padding: 40px;
            transition: all 0.4s ease;
            height: 100%;
        }
        
        .exchange-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.12);
        }
        
        .exchange-benefits {
            list-style-type: none;
            padding: 0;
        }
        
        .exchange-benefits li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            position: relative;
            padding-left: 30px;
        }
        
        .exchange-benefits li:last-child {
            border-bottom: none;
        }
        
        .exchange-benefits li::before {
    color: var(--tvs-red); /* Now navy blue */
}
        
        /* Contact Section */
        .contact-section {
            position: relative;
        }
        
        .location-tabs {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 40px;
        }
        
        .location-tab {
            padding: 12px 25px;
            border-radius: 30px;
            background-color: transparent;
            border: 2px solid rgba(0,0,0,0.1);
            color: var(--tvs-dark);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .location-tab.active {
            background-color: var(--tvs-red);
            border-color: var(--tvs-red);
            color: white;
            box-shadow: 0 10px 20px rgba(0, 35, 102, 0.3); 
        }
        
        .location-tab:not(.active):hover {
            border-color: var(--tvs-red);
            color: var(--tvs-red);
        }
        
        .location-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            transform-style: preserve-3d;
            perspective: 1000px;
            height: 100%;
        }
        
        .location-card:hover {
            transform: translateY(-10px) rotateX(5deg);
            box-shadow: 0 25px 60px rgba(0,0,0,0.12);
        }
        
        .location-card .card-body {
            padding: 30px;
        }
        
       .location-card h5 {
    color: var(--tvs-red); 
}
        
        .location-card h5::after {
    background-color: var(--tvs-red); 
}
        
        .location-card address {
            font-style: normal;
        }
        
        .location-card .contact-info {
            margin-top: 20px;
        }
        
        .location-card .contact-info i {
    color: var(--tvs-red); 
}
        
        .location-map {
            height: 100%;
            min-height: 300px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            transition: all 0.4s ease;
        }
        
        .location-map:hover {
            box-shadow: 0 25px 60px rgba(0,0,0,0.12);
        }
        
        .location-map iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
        
        /* Floating Action Buttons */
        .floating-buttons {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 15px;
            align-items: flex-end;
        }
        
        .fab-button {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            position: relative;
        }
        
        .fab-button.test-ride {
            background: linear-gradient(135deg, #ff6b00, #ff922b);
            animation: pulse 2s infinite;
        }
        
        .fab-button.whatsapp {
            background: linear-gradient(135deg, #25D366, #128C7E);
        }
        
        .fab-button:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
        }
        
        .fab-button i {
            font-size: 24px;
        }
        
        .fab-tooltip {
            position: absolute;
            right: 70px;
            background-color: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 14px;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            pointer-events: none;
        }
        
        .fab-button:hover .fab-tooltip {
            opacity: 1;
            visibility: visible;
            right: 65px;
        }
        
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 107, 0, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(255, 107, 0, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(255, 107, 0, 0);
            }
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .floating-buttons {
                bottom: 20px;
                right: 20px;
            }
            
            .fab-button {
                width: 56px;
                height: 56px;
            }
            
            .fab-button i {
                font-size: 22px;
            }
            
            .fab-tooltip {
                font-size: 12px;
                padding: 6px 10px;
                right: 60px;
            }
            
            .fab-button:hover .fab-tooltip {
                right: 55px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
   <?php include_once ('header.php'); ?>

    <!-- Heater Section -->
    <section class="heater-section" id="home">
        <div class="container">
            <div class="heater-content">
                <h1 class="heater-title">Experience the Thrill of TVS</h1>
                <p class="heater-subtitle">Discover our premium range of motorcycles, scooters, and mopeds designed for performance and style</p>
                <div class="heater-buttons">
                    <a href="#vehicles" class="btn btn-tvs btn-tvs-primary me-3 animate-pulse">Explore Vehicles</a>
                    <a href="#test-ride" class="btn btn-tvs btn-tvs-outline">Book Test Ride</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main>
        <!-- Vehicle Exchange Section -->
        <section id="vehicle-exchange" class="exchange-section section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center mb-5">
                        <h2 class="section-title">Vehicle Exchange Program</h2>
                        <p class="lead">Upgrade to a new TVS vehicle with our hassle-free exchange program</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="form-card">
                            <h3 class="mb-4">Exchange Your Vehicle</h3>
                            <form id="exchangeForm" onsubmit="submitExchangeForm(event)">
                                <h5 class="mb-3">Existing Vehicle Details</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="exchangeMake" class="form-label">Make</label>
                                        <input type="text" class="form-control" id="exchangeMake" name="make" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="exchangeModel" class="form-label">Model</label>
                                        <input type="text" class="form-control" id="exchangeModel" name="model" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="exchangeYear" class="form-label">Year of Manufacture</label>
                                        <input type="number" class="form-control" id="exchangeYear" name="year" min="1990" max="2023" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="exchangeKms" class="form-label">Kilometers</label>
                                        <input type="number" class="form-control" id="exchangeKms" name="kms" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="exchangeCondition" class="form-label">Condition</label>
                                    <select class="form-select" id="exchangeCondition" name="condition" required>
                                        <option value="">Select Condition</option>
                                        <option value="excellent">Excellent</option>
                                        <option value="fair">Fair</option>
                                        <option value="poor">Poor</option>
                                    </select>
                                </div>
                                
                                <h5 class="mt-4 mb-3">Contact Details</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="exchangeContactName" class="form-label">Name</label>
                                        <input type="text" class="form-control" id="exchangeContactName" name="contactName" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="exchangeContactPhone" class="form-label">Phone</label>
                                        <input type="tel" class="form-control" id="exchangeContactPhone" name="contactPhone" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="exchangeContactEmail" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="exchangeContactEmail" name="contactEmail" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="exchangeContactLocation" class="form-label">Location</label>
                                        <select class="form-select" id="exchangeContactLocation" name="contactLocation" required>
                                            <option value="">Select Location</option>
                                            <option value="annamalai-nagar">Annamalai Nagar</option>
                                            <option value="vandigate">Vandigate</option>
                                            <option value="bhuvanagiri">Bhuvanagiri</option>
                                            <option value="kattumannarkoil">Kattumannarkoil</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-tvs btn-tvs-primary">
                                    <i class="fas fa-exchange-alt me-2"></i> Get Exchange Value
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="col-lg-6 mb-4">
                        <div class="exchange-card">
                            <h3 class="mb-4">Why Exchange With TVS?</h3>
                            <ul class="exchange-benefits">
                                <li><strong>Best Value Guarantee:</strong> Get the best price for your old vehicle</li><br>
                                <li><strong>Hassle-Free Process:</strong> Simple documentation and quick processing</li><br>
                                <li><strong>Instant Payment:</strong> Receive payment immediately upon verification</li><br>
                                <li><strong>Special Discounts:</strong> Additional discounts for exchange customers</li><br>
                                <li><strong>Free Inspection:</strong> Get your vehicle inspected at your doorstep</li><br>
                                <li><strong>Wide Acceptance:</strong> We accept all brands and models</li><br>
                            </ul>
                            
                            <div class="mt-4">
                                <h5>How It Works</h5>
                                <ol>
                                    <li>Fill out the exchange form</li>
                                    <li>Get an estimated value instantly</li>
                                    <li>Schedule a free inspection</li>
                                    <li>Receive final offer</li>
                                    <li>Complete paperwork and get paid</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="contact-section section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center mb-5">
                        <h2 class="section-title">Our Locations</h2>
                        <p class="lead">Visit our authorized dealerships for personalized service and support</p>
                    </div>
                </div>
                
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <!-- Location Tabs -->
                        <div class="location-tabs">
                            <div class="location-tab active" data-location="annamalai-nagar">Annamalai Nagar</div>
                            <div class="location-tab" data-location="vandigate">Vandigate</div>
                            <div class="location-tab" data-location="bhuvanagiri">Bhuvanagiri</div>
                            <div class="location-tab" data-location="kattumannarkoil">Kattumannarkoil</div>
                        </div>
                        
                        <div class="row">
                            <!-- Location Details -->
                            <div class="col-lg-6 mb-4">
                                <div class="location-card" id="locationDetails">
                                    <div class="card-body">
                                        <h5 id="locationTitle">Vijai TVS - Annamalai Nagar</h5>
                                        <address id="locationAddress">
                                            No 26, Gowtham Complex,<br>
                                            Annamalai Nagar, Sivapuri Main Road<br>
                                            Chidambaram, Cuddalore - 608002
                                        </address>
                                        
                                        <div class="contact-info">
                                            <p><i class="fas fa-map-marker-alt"></i> <strong>Landmark:</strong> Near KVB Bank</p>
                                            <p><i class="fas fa-phone"></i> <strong>Phone:</strong> +917428006723</p>
                                            <p><i class="fas fa-clock"></i> <strong>Hours:</strong> Open until 07:30 PM</p>
                                            <p><i class="fas fa-check-circle"></i> <strong>Services:</strong> Service, Spares, Sales</p>
                                        </div>
                                        
                                        <div class="mt-4">
                                            <a href="#" id="directionsLink" target="_blank" class="btn btn-tvs btn-tvs-outline me-2">
                                                <i class="fas fa-directions me-2"></i> Get Directions
                                            </a>
                                            <a href="tel:+917428006723" class="btn btn-tvs btn-tvs-primary">
                                                <i class="fas fa-phone me-2"></i> Call Now
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Location Map -->
                            <div class="col-lg-6 mb-4">
                                <div class="location-map h-100" id="locationMap">
                                    <iframe id="mapFrame" src="" allowfullscreen="" loading="lazy"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

  <!-- Enhanced Footer -->
  <?php include_once ('footer.php'); ?>

    <!-- Back to Top Button -->
    <a href="#" class="btn btn-tvs btn-tvs-primary position-fixed bottom-0 end-0 m-4" id="back-to-top" style="display: none;">
        <i class="fas fa-arrow-up"></i>
    </a>

    <!-- Floating Action Buttons -->
    <div class="floating-buttons">
        <a href="#" class="fab-button test-ride">
            <i class="fas fa-motorcycle"></i>
            <span class="fab-tooltip">Book Test Ride</span>
        </a>
        <a href="https://wa.me/919876543210" class="fab-button whatsapp" target="_blank">
            <i class="fab fa-whatsapp"></i>
            <span class="fab-tooltip">Chat on WhatsApp</span>
        </a>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.tvs-header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
            
            // Back to top button
            const backToTopBtn = document.getElementById('back-to-top');
            if (window.scrollY > 300) {
                backToTopBtn.style.display = 'block';
            } else {
                backToTopBtn.style.display = 'none';
            }
        });
        
        // Back to top button
        document.getElementById('back-to-top').addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Form submission handler
        function submitExchangeForm(e) {
            e.preventDefault();
            
            // Show loading state
            const submitBtn = e.target.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
            submitBtn.disabled = true;
            
            // Simulate API call
            setTimeout(() => {
                // Show success message
                alert('Exchange request submitted successfully! Our representative will contact you shortly with the valuation.');
                
                // Reset form
                e.target.reset();
                
                // Reset button
                submitBtn.innerHTML = originalBtnText;
                submitBtn.disabled = false;
            }, 1500);
        }

        // Location switching functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Location data with proper embed URLs
            const locations = {
                "annamalai-nagar": {
                    title: "Vijai TVS - Annamalai Nagar",
                    address: `No 26, Gowtham Complex,<br>
                             Annamalai Nagar, Sivapuri Main Road<br>
                             Chidambaram, Cuddalore - 608002`,
                    // Using Google Maps embed URL
                    mapEmbed: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3908.123456789012!2d79.12345678901234!3d11.123456789012345!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTHCsDA3JzI0LjQiTiA3OcKwMDcnMzYuOCJF!5e0!3m2!1sen!2sin!4v1234567890123!5m2!1sen!2sin",
                    // Keep the share link for directions
                    mapShare: "https://maps.app.goo.gl/S1SACsNpPSCFNgSm8",
                    phone: "+917428006723",
                    landmark: "Near KVB Bank",
                    hours: "Open until 07:30 PM",
                    services: "Service, Spares, Sales"
                },
                "vandigate": {
                    title: "Vijai TVS - Vandigate",
                    address: `Cuddalore Bypass Road,<br>
                             Pallingadai, Vandigate<br>
                             Chidambaram - 608001`,
                    mapEmbed: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3908.234567890123!2d79.23456789012345!3d11.234567890123456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTHCsDE0JzA0LjgiTiA3OcKwMDgnNDguMCJF!5e0!3m2!1sen!2sin!4v1234567890123!5m2!1sen!2sin",
                    mapShare: "https://maps.app.goo.gl/grhFxX72z8mPv3GE7",
                    phone: "+919443220977 / +914144238852",
                    landmark: "",
                    hours: "Open until 07:00 PM",
                    services: "Service, Sales"
                },
                "bhuvanagiri": {
                    title: "Vijai TVS - Bhuvanagiri",
                    address: `No 2A, Keez, Cuddlore Main Road<br>
                             Bhuvanagiri<br>
                             Cuddalore - 608601`,
                    mapEmbed: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3908.345678901234!2d79.34567890123456!3d11.345678901234567!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTHCsDIwJzQ1LjEiTiA3OcKwMDknNTkuMiJF!5e0!3m2!1sen!2sin!4v1234567890123!5m2!1sen!2sin",
                    mapShare: "https://maps.app.goo.gl/gVsgFjs3MmCRtym18",
                    phone: "+917039579305",
                    landmark: "Near Bus Stand",
                    hours: "Open until 07:00 PM",
                    services: "Sales"
                },
                "kattumannarkoil": {
                    title: "Vijai TVS - Kattumannarkoil",
                    address: `No 5, Main Road<br>
                             Kattumannarkoil<br>
                             Cuddalore - 608301`,
                    mapEmbed: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3908.456789012345!2d79.45678901234567!3d11.456789012345678!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTHCsDI3JzI1LjMiTiA3OcKwMTEnMjEuNCJF!5e0!3m2!1sen!2sin!4v1234567890123!5m2!1sen!2sin",
                    mapShare: "https://maps.app.goo.gl/example",
                    phone: "+917894561230",
                    landmark: "Opposite to Post Office",
                    hours: "Open until 07:00 PM",
                    services: "Service, Sales"
                }
            };

            // Get DOM elements
            const locationTabs = document.querySelectorAll('.location-tab');
            const locationTitle = document.getElementById('locationTitle');
            const locationAddress = document.getElementById('locationAddress');
            const mapFrame = document.getElementById('mapFrame');
            const directionsLink = document.getElementById('directionsLink');
            const locationDetailsCard = document.getElementById('locationDetails');
            const locationMapCard = document.getElementById('locationMap');

            // Function to update location
            function updateLocation(locationKey) {
                const locationData = locations[locationKey];
                
                // Animate cards
                locationDetailsCard.classList.add('animate__animated', 'animate__fadeIn');
                locationMapCard.classList.add('animate__animated', 'animate__fadeIn');
                
                // Remove animation classes after animation completes
                setTimeout(() => {
                    locationDetailsCard.classList.remove('animate__animated', 'animate__fadeIn');
                    locationMapCard.classList.remove('animate__animated', 'animate__fadeIn');
                }, 500);
                
                // Update content
                locationTitle.textContent = locationData.title;
                locationAddress.innerHTML = locationData.address;
                mapFrame.src = locationData.mapEmbed;
                directionsLink.href = locationData.mapShare;
                
                // Update contact info
                const contactInfo = locationDetailsCard.querySelector('.contact-info');
                let landmarkHtml = '';
                if (locationData.landmark) {
                    landmarkHtml = `<p><i class="fas fa-map-marker-alt"></i> <strong>Landmark:</strong> ${locationData.landmark}</p>`;
                }
                
                contactInfo.innerHTML = `
                    ${landmarkHtml}
                    <p><i class="fas fa-phone"></i> <strong>Phone:</strong> ${locationData.phone}</p>
                    <p><i class="fas fa-clock"></i> <strong>Hours:</strong> ${locationData.hours}</p>
                    <p><i class="fas fa-check-circle"></i> <strong>Services:</strong> ${locationData.services}</p>
                `;
                
                // Update call button
                const callButton = locationDetailsCard.querySelector('.btn-tvs-primary');
                callButton.href = `tel:${locationData.phone.replace(/[^0-9+]/g, '')}`;
            }

            // Add click event to location tabs
            locationTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // Remove active class from all tabs
                    locationTabs.forEach(t => t.classList.remove('active'));
                    
                    // Add active class to clicked tab
                    this.classList.add('active');
                    
                    // Get location data and update
                    const location = this.dataset.location;
                    updateLocation(location);
                });
            });
            
            // Initialize with first location
            updateLocation('annamalai-nagar');
        });

        // JavaScript for floating buttons
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effect with delay for tooltips
            const fabButtons = document.querySelectorAll('.fab-button');
            
            fabButtons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.classList.add('animate__pulse');
                });
                
                button.addEventListener('mouseleave', function() {
                    this.classList.remove('animate__pulse');
                });
            });
        });
    </script>
</body>
</html>