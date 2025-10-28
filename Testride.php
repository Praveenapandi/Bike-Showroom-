<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TVS Motor Company - Test Ride</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --tvs-primary: #001f3f; /* Changed from red to navy blue */
            --tvs-dark: #1a1a1a;
            --tvs-gray: #6c757d;
            --tvs-light: #f8f9fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--tvs-dark);
        }
        
        
        /* Test Ride Form Section */
        .test-ride-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://www.tvsmotor.com/-/media/Project/Websites/TVS-Motor/TVS-Motor-New/Images/Motorcycles/apache-series/apache-rtr-310/hero-banner.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 5rem 0;
            position: relative;
        }
        
        .test-ride-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 31, 63, 0.8); /* Changed to navy blue */
        }
        
        .test-ride-container {
            position: relative;
            z-index: 1;
        }
        
        .test-ride-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .test-ride-header {
            background-color: var(--tvs-primary);
            color: white;
            padding: 1.5rem;
            text-align: center;
        }
        
        .test-ride-body {
            padding: 2rem;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--tvs-dark);
        }
        
        .form-control, .form-select {
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 0.75rem 1rem;
            margin-bottom: 1.25rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--tvs-primary);
            box-shadow: 0 0 0 0.25rem rgba(0, 31, 63, 0.25); /* Changed to navy blue */
        }
        
        .btn-test-ride {
            background-color: var(--tvs-primary);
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
        
        .btn-test-ride:hover {
            background-color: #001a35; /* Darker navy blue */
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 31, 63, 0.3); /* Changed to navy blue */
        }
        
        /* Contact Section */
        .contact-section {
            padding: 5rem 0;
            background-color: var(--tvs-light);
        }
        
        .section-title {
            color: var(--tvs-primary);
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 80px;
            height: 3px;
            background-color: var(--tvs-primary);
        }
        
        .contact-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .contact-icon {
            font-size: 2rem;
            color: var(--tvs-primary);
            margin-bottom: 1rem;
        }
        
        .location-btn {
            border: 1px solid var(--tvs-primary);
            color: var(--tvs-primary);
            background: transparent;
            padding: 0.5rem 1.5rem;
            border-radius: 30px;
            margin: 0 0.5rem 1rem;
            transition: all 0.3s ease;
        }
        
        .location-btn.active, .location-btn:hover {
            background-color: var(--tvs-primary);
            color: white;
        }
        
        .map-container {
            height: 300px;
            border-radius: 8px;
            overflow: hidden;
        }
        
        
    </style>
</head>
<body>
    <!-- Unique Header -->
   <?php include_once ('header.php'); ?>
    

    <!-- Test Ride Form Section -->
    <section class="test-ride-section">
        <div class="container test-ride-container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="test-ride-card">
                        <div class="test-ride-header">
                            <h2><i class="fas fa-motorcycle me-2"></i> Book Your Test Ride</h2>
                            <p class="mb-0">Experience the thrill of TVS motorcycles firsthand</p>
                        </div>
                        <div class="test-ride-body">
                            <form id="testRideForm">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="model" class="form-label">Select Model</label>
                                            <select class="form-select" id="model" required>
                                                <option value="" selected disabled>Choose a model</option>
                                                <optgroup label="Motorcycles">
                                                    <option value="Apache RTR 160">Apache RTR 160</option>
                                                    <option value="Apache RTR 200">Apache RTR 200</option>
                                                    <option value="Apache RR 310">Apache RR 310</option>
                                                </optgroup>
                                                <optgroup label="Scooters">
                                                    <option value="NTorq 125">NTorq 125</option>
                                                    <option value="Jupiter">Jupiter</option>
                                                    <option value="iQube Electric">iQube Electric</option>
                                                </optgroup>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="location" class="form-label">Preferred Location</label>
                                            <select class="form-select" id="location" required>
                                                <option value="" selected disabled>Select location</option>
                                                <option value="Chennai">Chennai</option>
                                                <option value="Bangalore">Bangalore</option>
                                                <option value="Delhi">Delhi</option>
                                                <option value="Mumbai">Mumbai</option>
                                                <option value="Hyderabad">Hyderabad</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Full Name</label>
                                            <input type="text" class="form-control" id="name" placeholder="Enter your name" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email Address</label>
                                            <input type="email" class="form-control" id="email" placeholder="your@email.com" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="phone" class="form-label">Phone Number</label>
                                            <input type="tel" class="form-control" id="phone" placeholder="+91 9876543210" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="date" class="form-label">Preferred Date</label>
                                            <input type="date" class="form-control" id="date" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="message" class="form-label">Additional Notes (Optional)</label>
                                    <textarea class="form-control" id="message" rows="3" placeholder="Any specific requests or questions"></textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-test-ride">
                                    <i class="fas fa-calendar-check me-2"></i> Book Test Ride
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <h2 class="text-center section-title">Contact Us</h2>
            <p class="text-center mb-5">Get in touch with our team for any inquiries or assistance</p>
            
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <button class="location-btn active" data-location="corporate">Corporate Office</button>
                    <button class="location-btn" data-location="bangalore">Bangalore</button>
                    <button class="location-btn" data-location="delhi">Delhi</button>
                    <button class="location-btn" data-location="mumbai">Mumbai</button>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card contact-card h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-map-marker-alt contact-icon"></i>
                            <h4 id="location-title">Corporate Office</h4>
                            <address id="location-address" class="mb-4">
                                TVS Motor Company<br>
                                No. 12, Jawaharlal Nehru Road<br>
                                Chittoor, Tamil Nadu - 632014
                            </address>
                            <a href="#" class="btn btn-outline-primary">Get Directions</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="card contact-card h-100">
                        <div class="card-body text-center p-4">
                            <i class="fas fa-phone-alt contact-icon"></i>
                            <h4>Phone & Email</h4>
                            <p class="mb-2"><strong>Phone:</strong> <span id="location-phone">+91 1234567890</span></p>
                            <p class="mb-4"><strong>Email:</strong> <span id="location-email">info@tvsmotor.com</span></p>
                            <a href="tel:+911234567890" class="btn btn-outline-primary">
                                <i class="fas fa-phone me-2"></i> Call Now
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="card contact-card h-100">
                        <div class="card-body p-0">
                            <div class="map-container">
                                <iframe id="location-map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3888.005069264342!2d79.15448531482193!3d12.97239099085663!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bad479f0ccbe067%3A0xfef222e5f36ecdeb!2sTVS%20Motor%20Company!5e0!3m2!1sen!2sin!4v1624456789012!5m2!1sen!2sin" 
                                width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

  <?php include_once ('footer.php');?>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Initialize date picker with minimum date as today
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date();
            const dd = String(today.getDate()).padStart(2, '0');
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const yyyy = today.getFullYear();
            
            document.getElementById('date').min = `${yyyy}-${mm}-${dd}`;
            
            // Form submission handler
            document.getElementById('testRideForm').addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Thank you! Your test ride request has been submitted. We will contact you shortly to confirm your appointment.');
                this.reset();
            });
            
            // Location switching functionality
            const locations = {
                corporate: {
                    title: "Corporate Office",
                    address: `TVS Motor Company<br>No. 12, Jawaharlal Nehru Road<br>Chittoor, Tamil Nadu - 632014`,
                    phone: "+91 1234567890",
                    email: "info@tvsmotor.com",
                    map: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3888.005069264342!2d79.15448531482193!3d12.97239099085663!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bad479f0ccbe067%3A0xfef222e5f36ecdeb!2sTVS%20Motor%20Company!5e0!3m2!1sen!2sin!4v1624456789012!5m2!1sen!2sin"
                },
                bangalore: {
                    title: "Bangalore Branch",
                    address: `TVS Motor Company<br>No. 45, MG Road<br>Bangalore, Karnataka - 560001`,
                    phone: "+91 9876543210",
                    email: "bangalore@tvsmotor.com",
                    map: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3888.005069264342!2d79.15448531482193!3d12.97239099085663!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bad479f0ccbe067%3A0xfef222e5f36ecdeb!2sTVS%20Motor%20Company!5e0!3m2!1sen!2sin!4v1624456789012!5m2!1sen!2sin"
                },
                delhi: {
                    title: "Delhi Branch",
                    address: `TVS Motor Company<br>No. 78, Connaught Place<br>New Delhi - 110001`,
                    phone: "+91 1122334455",
                    email: "delhi@tvsmotor.com",
                    map: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3504.715911503248!2d77.21941531508095!3d28.63173998245038!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd37b741d057%3A0xcdee88e47393c3f1!2sConnaught%20Place%2C%20New%20Delhi%2C%20Delhi!5e0!3m2!1sen!2sin!4v1624456789012!5m2!1sen!2sin"
                },
                mumbai: {
                    title: "Mumbai Branch",
                    address: `TVS Motor Company<br>No. 34, Marine Drive<br>Mumbai, Maharashtra - 400002`,
                    phone: "+91 6677889900",
                    email: "mumbai@tvsmotor.com",
                    map: "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3773.651835946696!2d72.820809315086!3d18.94448798718512!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7d1c06fffffff%3A0xc0290485a4d0f07e!2sMarine%20Drive%2C%20Mumbai%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1624456789012!5m2!1sen!2sin"
                }
            };
            
            const locationButtons = document.querySelectorAll('.location-btn');
            
            locationButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    locationButtons.forEach(btn => btn.classList.remove('active'));
                    
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    // Get location data
                    const location = this.dataset.location;
                    const locationData = locations[location];
                    
                    // Update contact information
                    document.getElementById('location-title').textContent = locationData.title;
                    document.getElementById('location-address').innerHTML = locationData.address;
                    document.getElementById('location-phone').textContent = locationData.phone;
                    document.getElementById('location-email').textContent = locationData.email;
                    document.getElementById('location-map').src = locationData.map;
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