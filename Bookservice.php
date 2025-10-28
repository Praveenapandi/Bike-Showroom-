<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TVS Motor Company - Service Booking</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Animate CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        /* Custom Styles */
        :root {
            --tvs-primary: #001f3f; /* Navy blue */
            --tvs-dark: #1a1a1a;
            --tvs-light: #f8f9fa;
            --tvs-gray: #6c757d;
            --button-red: #d32f2f;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--tvs-dark);
            background-color: #ffffff;
        }
        
        /* Unique Header Design */
        .tvs-header {
            background: linear-gradient(135deg, var(--tvs-dark) 0%, #2a2a2a 100%);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 0.5rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            padding:10px;
        }
        
        .navbar-brand img {
            height: 40px;
            transition: transform 0.3s ease;
        }
        
        .navbar-brand:hover img {
            transform: scale(1.05);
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
            background-color: var(--tvs-primary);
            color: white !important;
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border-radius: 0 0 8px 8px;
        }
        
        .dropdown-item {
            padding: 0.5rem 1rem;
            transition: all 0.2s ease;
        }
        
        .dropdown-item:hover {
            background-color: var(--tvs-primary);
            color: white !important;
        }
        
        /* Unique Book Service Form Design */
        .service-section {
            padding: 4rem 0;
            background: url('https://www.tvsmotor.com/-/media/Project/Websites/TVS-Motor/TVS-Motor-New/Images/Service/service-banner.jpg') no-repeat center center;
            background-size: cover;
            position: relative;
        }
        
        .service-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
        }
        
        .service-container {
            position: relative;
            z-index: 1;
        }
        
        .service-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }
        
        .service-card:hover {
            transform: translateY(-5px);
        }
        
        .form-header {
            background-color: var(--tvs-primary);
            color: white;
            padding: 1.5rem;
            text-align: center;
        }
        
        .form-body {
            padding: 2rem;
            background-color: white;
        }
        
        .form-control, .form-select {
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 0.75rem 1rem;
            margin-bottom: 1.25rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(0, 35, 102, 0.25);
        }
        
        .btn-service {
            background-color: var(--button-red);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn-service:hover {
            background-color: #b71c1c;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(211, 47, 47, 0.3);
        }
        
        .benefits-list {
            list-style: none;
            padding: 0;
        }
        
        .benefits-list li {
            padding: 0.75rem 0;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
        }
        
        .benefits-list li:last-child {
            border-bottom: none;
        }
        
        .benefits-list i {
            color: var(--tvs-primary);
            margin-right: 1rem;
            font-size: 1.25rem;
        }

        /* Location buttons */
        .location-btn {
            transition: all 0.3s ease;
            min-width: 150px;
            text-align: center;
            border-width: 2px;
            font-weight: 500;
        }
        
        .location-btn.active {
            background-color: var(--tvs-primary);
            color: white !important;
            border-color: var(--tvs-primary);
        }
        
        .location-btn:hover:not(.active) {
            background-color: #f8f9fa;
            color: var(--tvs-primary) !important;
        }
        
        .location-card {
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            height: 100%;
            transition: all 0.5s ease;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .location-card .card-body {
            padding: 2rem;
        }
        
        .location-card .card-title {
            color: var(--tvs-primary);
            font-weight: 600;
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .location-card .card-title:after {
            content: '';
            position: absolute;
            width: 50px;
            height: 3px;
            background-color: var(--tvs-primary);
            bottom: -10px;
            left: 0;
        }
        
        @media (max-width: 768px) {
            .location-btn {
                min-width: 120px;
                padding: 8px 12px;
                font-size: 14px;
            }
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
    </style>
</head>
<body>
    <!-- Database Connection -->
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

    // Fetch data from all tables
    $motorcycles = [];
    $scooters = [];
    $mopeds = [];

    // Fetch motorcycles
    $motor_sql = "SELECT * FROM motor_cycle WHERE status = 1";
    $motor_result = $conn->query($motor_sql);
    if ($motor_result->num_rows > 0) {
        while($row = $motor_result->fetch_assoc()) {
            $motorcycles[] = $row;
        }
    }

    // Fetch scooters
    $scooter_sql = "SELECT * FROM scooters WHERE status = 1";
    $scooter_result = $conn->query($scooter_sql);
    if ($scooter_result->num_rows > 0) {
        while($row = $scooter_result->fetch_assoc()) {
            $scooters[] = $row;
        }
    }

    // Fetch mopeds
    $moped_sql = "SELECT * FROM moped WHERE status = 1";
    $moped_result = $conn->query($moped_sql);
    if ($moped_result->num_rows > 0) {
        while($row = $moped_result->fetch_assoc()) {
            $mopeds[] = $row;
        }
    }
    ?>

    <!-- Unique Header -->
    <?php include_once ('header.php'); ?>

    <!-- Unique Book Service Form Section -->
    <section class="service-section">
        <div class="container service-container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="card service-card h-100">
                                <div class="form-header">
                                    <h3><i class="fas fa-tools me-2"></i> Book Your Service</h3>
                                    <p class="mb-0">Schedule your vehicle service with TVS experts</p>
                                </div>
                                <div class="form-body">
                                    <form id="serviceForm">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="serviceModel" class="form-label">Vehicle Model</label>
                                                    <select class="form-select" id="serviceModel" required>
                                                        <option value="" selected disabled>Select Model</option>
                                                        <optgroup label="Motorcycles">
                                                            <?php foreach ($motorcycles as $motorcycle): ?>
                                                                <option value="<?php echo htmlspecialchars($motorcycle['motor_name']); ?>">
                                                                    <?php echo htmlspecialchars($motorcycle['motor_name']); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </optgroup>
                                                        <optgroup label="Scooters">
                                                            <?php foreach ($scooters as $scooter): ?>
                                                                <option value="<?php echo htmlspecialchars($scooter['scooter_name']); ?>">
                                                                    <?php echo htmlspecialchars($scooter['scooter_name']); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </optgroup>
                                                        <optgroup label="Mopeds">
                                                            <?php foreach ($mopeds as $moped): ?>
                                                                <option value="<?php echo htmlspecialchars($moped['moped_name']); ?>">
                                                                    <?php echo htmlspecialchars($moped['moped_name']); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </optgroup>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="vehicleNumber" class="form-label">Vehicle Number</label>
                                                    <input type="text" class="form-control" id="vehicleNumber" placeholder="DL 01 AB 1234" required>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="serviceType" class="form-label">Service Type</label>
                                                    <select class="form-select" id="serviceType" required>
                                                        <option value="" selected disabled>Select Service</option>
                                                        <option value="Regular Service">Regular Service</option>
                                                        <option value="Periodic Maintenance">Periodic Maintenance</option>
                                                        <option value="Accidental Repair">Accidental Repair</option>
                                                        <option value="Battery Check">Battery Check</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="serviceDate" class="form-label">Preferred Date</label>
                                                    <input type="date" class="form-control" id="serviceDate" required>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="serviceCenter" class="form-label">Service Center</label>
                                            <select class="form-select" id="serviceCenter" required>
                                                <option value="" selected disabled>Select Center</option>
                                                <option value="TVS Annamalai Nagar">TVS Annamalai Nagar</option>
                                                <option value="TVS Vandigate">TVS Vandigate</option>
                                                <option value="TVS Bhuvanagiri">TVS Bhuvanagiri</option>
                                                <option value="TVS Kattumannarkoil">TVS Kattumannarkoil</option>
                                            </select>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="customerName" class="form-label">Your Name</label>
                                            <input type="text" class="form-control" id="customerName" placeholder="Enter your name" required>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="customerEmail" class="form-label">Email</label>
                                                    <input type="email" class="form-control" id="customerEmail" placeholder="your@email.com" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="customerPhone" class="form-label">Phone</label>
                                                    <input type="tel" class="form-control" id="customerPhone" placeholder="+91 9876543210" required>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="specialRequest" class="form-label">Special Requests</label>
                                            <textarea class="form-control" id="specialRequest" rows="3" placeholder="Any specific issues or requests"></textarea>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-service">
                                            <i class="fas fa-calendar-check me-2"></i> Book Service Now
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6">
                            <div class="card service-card h-100">
                                <div class="form-header">
                                    <h3><i class="fas fa-star me-2"></i> Why Choose TVS Service?</h3>
                                    <p class="mb-0">Premium service experience for your vehicle</p>
                                </div>
                                <div class="form-body">
                                    <ul class="benefits-list">
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <div>
                                                <h5>Genuine TVS Parts</h5>
                                                <p class="mb-0">We use only authentic TVS spare parts for all repairs and services</p>
                                            </div>
                                        </li>
                                        <li>
                                            <i class="fas fa-user-tie"></i>
                                            <div>
                                                <h5>Expert Technicians</h5>
                                                <p class="mb-0">Certified professionals trained specifically for TVS vehicles</p>
                                            </div>
                                        </li>
                                        <li>
                                            <i class="fas fa-clock"></i>
                                            <div>
                                                <h5>Quick Turnaround</h5>
                                                <p class="mb-0">Most services completed within 4-6 hours when booked in advance</p>
                                            </div>
                                        </li>
                                        <li>
                                            <i class="fas fa-shield-alt"></i>
                                            <div>
                                                <h5>Service Warranty</h5>
                                                <p class="mb-0">1 month warranty on all services and 3 months on parts</p>
                                            </div>
                                        </li>
                                        <li>
                                            <i class="fas fa-coffee"></i>
                                            <div>
                                                <h5>Comfortable Lounge</h5>
                                                <p class="mb-0">Relax in our customer lounge with complimentary refreshments</p>
                                            </div>
                                        </li>
                                    </ul>
                                    
                                    <div class="mt-4">
                                        <h5><i class="fas fa-clock me-2"></i> Service Hours</h5>
                                        <p class="mb-1"><strong>Monday - Saturday:</strong> 9:00 AM - 6:00 PM</p>
                                        <p class="mb-0"><strong>Sunday:</strong> 10:00 AM - 4:00 PM</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="mt-5 pt-5 pb-5">
        <div class="container">
            <h2 class="text-center mb-4">Our Service Centers</h2>
            
            <!-- Location Selection Buttons -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <button class="btn btn-outline-primary location-btn active" data-location="annamalai-nagar">Annamalai Nagar</button>
                        <button class="btn btn-outline-primary location-btn" data-location="vandigate">Vandigate</button>
                        <button class="btn btn-outline-primary location-btn" data-location="bhuvanagiri">Bhuvanagiri</button>
                        <button class="btn btn-outline-primary location-btn" data-location="kattumannarkoil">Kattumannarkoil</button>
                    </div>
                </div>
            </div>

            <!-- Location Details Container -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card location-card animate__animated animate__fadeInLeft" id="locationDetails">
                        <div class="card-body">
                            <h5 class="card-title" id="locationTitle">Vijai TVS - Annamalai Nagar</h5>
                            <address id="locationAddress">
                                No 26, Gowtham Complex,<br>
                                Annamalai Nagar, Sivapuri Main Road<br>
                                Chidambaram, Cuddalore - 608002<br>
                                <i class="fas fa-phone"></i> +917428006723<br>
                                <i class="fas fa-envelope"></i> annamalainagar@vijaitvs.com
                            </address>
                            <div class="mt-3">
                                <h6>Service Hours:</h6>
                                <p class="mb-1">Monday - Saturday: 9:00 AM - 6:00 PM</p>
                                <p class="mb-0">Sunday: 10:00 AM - 4:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card location-card animate__animated animate__fadeInRight" id="locationMap">
                        <div class="card-body p-0">
                            <iframe id="mapFrame" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3908.123456789012!2d79.12345678901234!3d11.123456789012345!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTHCsDA3JzI0LjQiTiA3OcKwMDcnMzYuOCJF!5e0!3m2!1sen!2sin!4v1234567890123!5m2!1sen!2sin" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Floating Action Buttons -->
    <div class="floating-buttons">
        <a href="Testride.php" class="fab-button test-ride">
            <i class="fas fa-motorcycle"></i>
            <span class="fab-tooltip">Book Test Ride</span>
        </a>
        <a href="https://wa.me/919876543210" target="_blank" class="fab-button whatsapp">
            <i class="fab fa-whatsapp"></i>
            <span class="fab-tooltip">Chat on WhatsApp</span>
        </a>
    </div>

    <!-- Footer -->
    <?php include_once ('footer.php'); ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize date picker with minimum date as today
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date();
            const dd = String(today.getDate()).padStart(2, '0');
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const yyyy = today.getFullYear();
            
            document.getElementById('serviceDate').min = `${yyyy}-${mm}-${dd}`;
    
            // Form submission handler
            document.getElementById('serviceForm').addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Thank you! Your service booking request has been submitted. We will contact you shortly to confirm your appointment.');
                this.reset();
            });

            // Location switching functionality
            const locations = {
                "annamalai-nagar": {
                    title: "Vijai TVS - Annamalai Nagar",
                    address: `No 26, Gowtham Complex,<br>
                             Annamalai Nagar, Sivapuri Main Road<br>
                             Chidambaram, Cuddalore - 608002<br>
                             <i class="fas fa-phone"></i> +917428006723<br>
                             <i class="fas fa-envelope"></i> annamalainagar@vijaitvs.com`,
                    map: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3908.123456789012!2d79.12345678901234!3d11.123456789012345!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTHCsDA3JzI0LjQiTiA3OcKwMDcnMzYuOCJF!5e0!3m2!1sen!2sin!4v1234567890123!5m2!1sen!2sin"
                },
                "vandigate": {
                    title: "Vijai TVS - Vandigate",
                    address: `Cuddalore Bypass Road,<br>
                             Pallingadai, Vandigate<br>
                             Chidambaram - 608001<br>
                             <i class="fas fa-phone"></i> +919443220977<br>
                             <i class="fas fa-envelope"></i> vandigate@vijaitvs.com`,
                    map: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3908.234567890123!2d79.23456789012345!3d11.234567890123456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTHCsDE0JzA0LjgiTiA3OcKwMDgnNDguMCJF!5e0!3m2!1sen!2sin!4v1234567890123!5m2!1sen!2sin"
                },
                "bhuvanagiri": {
                    title: "Vijai TVS - Bhuvanagiri",
                    address: `No 2A, Keez, Cuddlore Main Road<br>
                             Bhuvanagiri<br>
                             Cuddalore - 608601<br>
                             <i class="fas fa-phone"></i> +917039579305<br>
                             <i class="fas fa-envelope"></i> bhuvanagiri@vijaitvs.com`,
                    map: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3908.345678901234!2d79.34567890123456!3d11.345678901234567!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTHCsDIwJzQ1LjEiTiA3OcKwMDknNTkuMiJF!5e0!3m2!1sen!2sin!4v1234567890123!5m2!1sen!2sin"
                },
                "kattumannarkoil": {
                    title: "Vijai TVS - Kattumannarkoil",
                    address: `Main Road, Near Bus Stand<br>
                             Kattumannarkoil<br>
                             Cuddalore District - 608301<br>
                             <i class="fas fa-phone"></i> +919876543210<br>
                             <i class="fas fa-envelope"></i> kattumannarkoil@vijaitvs.com`,
                    map: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3908.456789012345!2d79.45678901234567!3d11.456789012345678!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTHCsDI3JzI1LjMiTiA3OcKwMTEnMTAuMSJF!5e0!3m2!1sen!2sin!4v1234567890123!5m2!1sen!2sin"
                }
            };

            // Add click event to location buttons
            const locationButtons = document.querySelectorAll('.location-btn');
            const locationTitle = document.getElementById('locationTitle');
            const locationAddress = document.getElementById('locationAddress');
            const mapFrame = document.getElementById('mapFrame');
            const locationDetailsCard = document.getElementById('locationDetails');
            const locationMapCard = document.getElementById('locationMap');

            function updateLocation(locationKey) {
                const locationData = locations[locationKey];
                
                // Animate cards
                locationDetailsCard.classList.add('animate__animated', 'animate__fadeInLeft');
                locationMapCard.classList.add('animate__animated', 'animate__fadeInRight');
                
                // Remove animation classes after animation completes
                setTimeout(() => {
                    locationDetailsCard.classList.remove('animate__animated', 'animate__fadeInLeft');
                    locationMapCard.classList.remove('animate__animated', 'animate__fadeInRight');
                }, 500);
                
                // Update content
                locationTitle.textContent = locationData.title;
                locationAddress.innerHTML = locationData.address;
                mapFrame.src = locationData.map;
            }

            locationButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    locationButtons.forEach(btn => btn.classList.remove('active'));
                    
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    // Update location
                    const location = this.dataset.location;
                    updateLocation(location);
                });
            });
            
            // Initialize with first location
            updateLocation('annamalai-nagar');
        });

        // JavaScript for floating buttons
        document.addEventListener('DOMContentLoaded', function() {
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
<?php $con->close(); ?>





