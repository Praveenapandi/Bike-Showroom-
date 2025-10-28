<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
     <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root {
    --button-red: #d32f2f; /* Red for buttons only */
}
       /* Enhanced Footer */
        .tvs-footer {
            background: linear-gradient(135deg, var(--tvs-navy) 0%, var(--tvs-navy-dark) 100%);
            color: white;
            padding: 60px 0 30px;
            position: relative;
        }

        .tvs-footer:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #001f3f, #4a90e2, #001f3f);
        }

        .footer-logo img {
            max-height: 50px;
            margin-bottom: 20px;
            filter: brightness(0) invert(1);
        }

        .footer-heading {
            color: white;
            font-size: 1.25rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.75rem;
            font-weight: 600;
        }

        .footer-heading:after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background-color: white;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-link {
            color: #adb5bd;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .footer-link:hover {
            color: white;
            transform: translateX(5px);
        }

        .contact-info {
            list-style: none;
            padding: 0;
        }

        .contact-info li {
            margin-bottom: 1rem;
            display: flex;
            align-items: flex-start;
        }

        .contact-info i {
            color: white;
            margin-right: 1rem;
            margin-top: 0.25rem;
            font-size: 1.1rem;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .social-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background-color: white;
            color: var(--tvs-navy);
            transform: translateY(-3px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 2rem;
            margin-top: 3rem;
        }

        .copyright {
            color: #adb5bd;
            font-size: 0.9rem;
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
            background: linear-gradient(135deg, var(--button-red), #b71c1c); /* Red gradient */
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
                box-shadow: 0 0 0 0 rgba(211, 47, 47, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(211, 47, 47, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(211, 47, 47, 0);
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

         .footer-logo img, .navbar-brand img {
            width: auto;
            height: 40px;
            object-fit: contain;
        }
        
        .social-icon img, .contact-icon {
            width: 20px;
            height: 20px;
            object-fit: contain;
        }
        
        .fab-icon {
            width: 24px;
            height: 24px;
            object-fit: contain;
        }
             /* Spare Parts Images */
        .spare-parts-image { 
            object-fit: cover;
            border-radius: 10px 10px 0 0;
        }
        
        .icon-circle {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
            margin-bottom: 20px;
        }
.btn-primary {
    background-color: var(--button-red); /* Red */
    border-color: var(--button-red); /* Red */
    padding: 10px 25px;
    font-weight: 500;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background-color: #b71c1c; /* Darker red */
    border-color: #b71c1c; /* Darker red */
    transform: translateY(-2px);
}
.fab-button.test-ride {
    background: linear-gradient(135deg, var(--button-red), #b71c1c); /* Red gradient */
    animation: pulse 2s infinite;
}

    </style>

</head>
<body>
     <!-- Floating Action Buttons -->
    <div class="floating-buttons">
        <a href="Testride.php" class="fab-button test-ride animate__animated animate__fadeInUp">
            <img src="https://cdn-icons-png.flaticon.com/512/2972/2972185.png" alt="Test Ride" class="fab-icon">
            <span class="fab-tooltip">Book Test Ride</span>
        </a>
        <a href="https://wa.me/911234567890?text=Hi,%20I'm%20interested%20in%20TVS%20vehicles" target="_blank" class="fab-button whatsapp animate__animated animate__fadeInUp">
            <img src="https://cdn-icons-png.flaticon.com/512/3670/3670051.png" alt="WhatsApp" class="fab-icon">
            <span class="fab-tooltip">Chat on WhatsApp</span>
        </a>
    </div>

    <footer class="tvs-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="footer-logo">
                        <img src="https://www.tvsmotor.com/-/media/Project/Websites/TVS-Motor/TVS-Motor-New/Images/logo.png" alt="TVS Motor">
                    </div>
                    <p>TVS Motor Company is a leading manufacturer of two-wheelers with a global presence, renowned for its high-quality motorcycles, scooters, and mopeds.</p>
                    <div class="social-links">
                        <a href="https://wa.me/911234567890?text=Hi,%20I'm%20interested%20in%20TVS%20vehicles" target="_blank" class="social-link"><i class="fab fa-whatsapp"></i></a>

                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <!-- <a href="#" class="social-link"><i class="fab fa-twitter"></i></a> -->
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <!-- <a href="#" class="social-link"><i class="fab fa-youtube"></i></a> -->
                        <!-- <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a> -->
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="footer-heading">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="index.php" class="footer-link">Home</a></li>
                        <li><a href="About.php" class="footer-link">About Us</a></li>
                        <li><a href="Motorecycle.php" class="footer-link">Motorcycles</a></li>
                        <li><a href="scooters.php" class="footer-link">Scooters</a></li>
                        <li><a href="Spare_parts.php" class="footer-link">Spare Parts</a></li>
                        <li><a href="Contact.php" class="footer-link">Contact</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-heading">Contact Info</h5>
                    <ul class="contact-info">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>TVS Motor Company, No. 12, Jawaharlal Nehru Road, Chittoor, Tamil Nadu - 632014</span>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <span>+91 73396 89590</span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <span>info@tvsmotor.com</span>
                        </li>
                        <li>
                            <i class="fas fa-clock"></i>
                            <span>Mon-Sat: 9:00 AM - 6:00 PM</span>
                        </li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-heading">Newsletter</h5>
                    <p>Subscribe to our newsletter for the latest updates and offers.</p>
                    <form class="mt-3">
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Your Email" required>
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                    
                    <div class="mt-4">
                        <h5 class="footer-heading">Download App</h5>
                        <div class="d-flex gap-2">
                            <a href="#" class="btn btn-outline-light btn-sm">
                                <i class="fab fa-google-play me-1"></i> Play Store
                            </a>
                            <a href="#" class="btn btn-outline-light btn-sm">
                                <i class="fab fa-apple me-1"></i> App Store
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="copyright mb-0">© 2023 TVS Motor Company. All Rights Reserved.</p>
                    </div>
                    <div class="col-md-6">
                        <div class="text-center text-md-end">
                            <a href="#" class="text-white me-3">Privacy Policy</a>
                            <a href="#" class="text-white me-3">Terms of Service</a>
                            <a href="#" class="text-white">Sitemap</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

       <!-- Floating Action Buttons -->
    <div class="floating-buttons">
        <a href="Testride.php" class="fab-button test-ride animate__animated animate__fadeInUp">
            <i class="fas fa-motorcycle"></i>
            <span class="fab-tooltip">Book Test Ride</span>
        </a>
        <a href="https://wa.me/911234567890?text=Hi,%20I'm%20interested%20in%20TVS%20vehicles" target="_blank" class="fab-button whatsapp animate__animated animate__fadeInUp">
            <i class="fab fa-whatsapp"></i>
            <span class="fab-tooltip">Chat on WhatsApp</span>
        </a>
    </div>
    
</body>
</html>