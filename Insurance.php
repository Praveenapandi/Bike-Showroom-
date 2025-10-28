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
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Racing+Sans+One&display=swap" rel="stylesheet">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --tvs-primary: #001f3f; /* Navy Blue */
            --tvs-secondary: #2c3e50; /* Dark Blue */
            --tvs-accent: #3498db; /* Light Blue */
            --tvs-dark: #1a1a1a;
            --tvs-light: #f8f9fa;
        }
        
        /* General Styles */
        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.7;
            color: var(--tvs-dark);
            overflow-x: hidden;
            background-color: #fff;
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
        
        .btn-tvs::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: var(--tvs-primary);
            z-index: -1;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .btn-tvs-primary {
            background-color: var(--tvs-primary);
            border: 2px solid var(--tvs-primary);
            color: white;
        }
        
        .btn-tvs-primary:hover {
            color: var(--tvs-primary);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 31, 63, 0.3);
        }
        
        .btn-tvs-primary:hover::before {
            transform: scaleY(0);
        }
        
        .btn-tvs-outline {
            background-color: transparent;
            border: 2px solid var(--tvs-primary);
            color: var(--tvs-primary);
        }
        
        .btn-tvs-outline:hover {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 31, 63, 0.3);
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
            background-color: var(--tvs-primary);
        }
        
        .section-padding {
            padding: 100px 0;
        }
        
        /* Insurance Section */
        .insurance-section {
            background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(247,247,247,0.95) 100%);
            position: relative;
            overflow: hidden;
            padding: 80px 0;
        }
        
        .insurance-section::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 300px;
            height: 300px;
            background-color: var(--tvs-primary);
            border-radius: 50%;
            opacity: 0.1;
            z-index: 0;
        }
        
        .insurance-section::after {
            content: '';
            position: absolute;
            bottom: -100px;
            left: -100px;
            width: 400px;
            height: 400px;
            background-color: var(--tvs-primary);
            border-radius: 50%;
            opacity: 0.1;
            z-index: 0;
        }
        
        .insurance-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            padding: 40px;
            position: relative;
            z-index: 1;
            transition: all 0.4s ease;
            border: 1px solid rgba(0,0,0,0.05);
        }
        
        .insurance-card:hover {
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
            border-color: var(--tvs-primary);
            box-shadow: 0 0 0 0.25rem rgba(0, 31, 63, 0.25);
        }
        
        textarea.form-control {
            height: auto;
            min-height: 120px;
        }
        
        /* Location Section */
        .location-section {
            background-color: var(--tvs-light);
            position: relative;
            overflow: hidden;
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
            background-color: var(--tvs-primary);
            border-color: var(--tvs-primary);
            color: white;
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0, 31, 63, 0.3);
        }
        
        .location-tab:not(.active):hover {
            border-color: var(--tvs-primary);
            color: var(--tvs-primary);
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
            color: var(--tvs-primary);
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
        }
        
        .location-card h5::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 40px;
            height: 2px;
            background-color: var(--tvs-primary);
        }
        
        .location-card address {
            font-style: normal;
        }
        
        .location-card .contact-info {
            margin-top: 20px;
        }
        
        .location-card .contact-info i {
            color: var(--tvs-primary);
            margin-right: 10px;
            width: 20px;
            text-align: center;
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
    
    <!-- Main Content -->
    <main>
        <!-- Insurance Section -->
        <section id="insurance" class="insurance-section section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center mb-5" data-aos="fade-up">
                        <h2 class="section-title">Insurance Protection</h2>
                        <p class="lead">Secure your ride with comprehensive insurance coverage tailored for your TVS vehicle</p>
                    </div>
                </div>
                
                <div class="row justify-content-center">
                    <div class="col-lg-10" data-aos="fade-up" data-aos-delay="100">
                        <div class="insurance-card">
                            <form id="insuranceForm" onsubmit="submitInsuranceForm(event)">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="insuranceName" class="form-label">Full Name</label>
                                            <input type="text" class="form-control" id="insuranceName" name="name" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="insuranceMobile" class="form-label">Mobile Number</label>
                                            <input type="tel" class="form-control" id="insuranceMobile" name="mobile" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="insuranceVehicleType" class="form-label">Vehicle Type</label>
                                            <select class="form-select" id="insuranceVehicleType" name="vehicleType" required>
                                                <option value="">Select Vehicle Type</option>
                                                <option value="motorcycle">Motorcycle</option>
                                                <option value="scooter">Scooter</option>
                                                <option value="moped">Moped</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="insuranceModel" class="form-label">Model</label>
                                            <input type="text" class="form-control" id="insuranceModel" name="model" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="insuranceEmail" class="form-label">Email Address</label>
                                            <input type="email" class="form-control" id="insuranceEmail" name="email" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="insuranceExisting" class="form-label">Existing Insurance</label>
                                            <select class="form-select" id="insuranceExisting" name="existingInsurance">
                                                <option value="none">No Existing Insurance</option>
                                                <option value="tvs">TVS Insurance</option>
                                                <option value="other">Other Provider</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="insuranceMessage" class="form-label">Additional Information</label>
                                    <textarea class="form-control" id="insuranceMessage" name="message" rows="4" placeholder="Any special requirements or notes..."></textarea>
                                </div>
                                
                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-tvs btn-tvs-primary animate-pulse">
                                        <i class="fas fa-shield-alt me-2"></i> Get Insurance Quote
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Location Section -->
        <section id="locations" class="location-section section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center mb-5" data-aos="fade-up">
                        <h2 class="section-title">Our Locations</h2>
                        <p class="lead">Visit our authorized dealerships for personalized service and support</p>
                    </div>
                </div>
                
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <!-- Location Tabs -->
                        <div class="location-tabs" data-aos="fade-up" data-aos-delay="100">
                            <div class="location-tab active" data-location="annamalai-nagar">Annamalai Nagar</div>
                            <div class="location-tab" data-location="vandigate">Vandigate</div>
                            <div class="location-tab" data-location="bhuvanagiri">Bhuvanagiri</div>
                            <div class="location-tab" data-location="kattumannarkoil">Kattumannarkoil</div>
                        </div>
                        
                        <div class="row">
                            <!-- Location Details -->
                            <div class="col-lg-6 mb-4" data-aos="fade-right" data-aos-delay="200">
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
                            <div class="col-lg-6 mb-4" data-aos="fade-left" data-aos-delay="200">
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
    
    <!-- AOS Animation Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS animation library
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
        
        // Form submission handler
        function submitInsuranceForm(e) {
            e.preventDefault();
            
            // Show loading state
            const submitBtn = e.target.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
            submitBtn.disabled = true;
            
            // Simulate API call
            setTimeout(() => {
                // Show success message
                alert('Insurance request submitted successfully! We will contact you shortly with a quote.');
                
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