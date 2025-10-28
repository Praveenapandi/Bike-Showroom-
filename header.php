<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        /* Enhanced Header Design */
        :root {
            --tvs-navy: #001f3f;
            --tvs-navy-dark: #00152b;
            --tvs-navy-light: #003366;
            --tvs-dark: #1a1a1a;
            --tvs-light: #f8f9fa;
            --tvs-accent: #ff6b00; /* Added accent color for active state */
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            overflow-x: hidden;
        }
        
        .tvs-header {
            background: linear-gradient(135deg, var(--tvs-navy) 0%, var(--tvs-navy-dark) 100%);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 0.5rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
            padding: 10px;
        }

        .tvs-header.scrolled {
            padding: 0.2rem 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .navbar-brand img {
            height: 40px;
            transition: transform 0.5s ease;
        }

        .navbar-brand:hover img {
            transform: scale(1.1);
        }

        .nav-link {
            color: white !important;
            font-weight: 500;
            padding: 0.5rem 1rem;
            margin: 0 0.25rem;
            border-radius: 4px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.15);
            color: white !important;
        }

        /* Active Nav Link Styles */
        .nav-link.active {
            background-color: var(--tvs-accent) !important;
            color: white !important;
            box-shadow: 0 2px 8px rgba(255, 107, 0, 0.3);
        }

     

        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border-radius: 0 0 8px 8px;
            background-color: var(--tvs-navy);
        }

        .dropdown-item {
            color: white;
            padding: 0.5rem 1rem;
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background-color: var(--tvs-navy-light);
            color: white !important;
        }

        /* Active dropdown item */
        .dropdown-item.active {
            background-color: var(--tvs-accent) !important;
            color: white !important;
        }

        /* Mobile responsive adjustments */
        @media (max-width: 991.98px) {
            .navbar-nav {
                text-align: center;
                padding: 1rem 0;
            }
            
            .nav-link {
                margin: 0.25rem 0;
            }
            
            .dropdown-menu {
                background-color: var(--tvs-navy-light);
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Enhanced Header -->
    <header class="tvs-header">
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <img src="https://www.tvsmotor.com/-/media/Project/Websites/TVS-Motor/TVS-Motor-New/Images/logo.png" alt="TVS Motor">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="About.php">About Us</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownVehicles" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Vehicles
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownVehicles">
                                <li><a class="dropdown-item" href="Motorecycle.php">Motorcycle</a></li>
                                <li><a class="dropdown-item" href="scooters.php">Scooter</a></li>
                                <li><a class="dropdown-item" href="Moped.php">Moped</a></li>
                                <li><a class="dropdown-item" href="Explore_all.php">Explore All Vehicles</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Spare_parts.php">Spare Parts</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownService" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Service
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownService">
                                <li><a class="dropdown-item" href="Bookservice.php">Book Service</a></li>
                                <li><a class="dropdown-item" href="Testride.php">Test Ride</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Insurance.php">Insurance</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Vechicle_ex.php">Vehicle Exchange</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Contact.php">Contact</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Admin_login.php">Admin</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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
        });

        // Dynamic active nav highlighting based on current page
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = window.location.pathname.split('/').pop();
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                const linkPage = link.getAttribute('href');
                if (linkPage === currentPage) {
                    link.classList.add('active');
                    
                    // If it's a dropdown parent, also highlight the dropdown toggle
                    const dropdownParent = link.closest('.dropdown');
                    if (dropdownParent) {
                        const dropdownToggle = dropdownParent.querySelector('.dropdown-toggle');
                        if (dropdownToggle) {
                            dropdownToggle.classList.add('active');
                        }
                    }
                } else {
                    link.classList.remove('active');
                }
            });
            
            // Special case for dropdown items
            const dropdownItems = document.querySelectorAll('.dropdown-item');
            dropdownItems.forEach(item => {
                const itemPage = item.getAttribute('href');
                if (itemPage === currentPage) {
                    item.classList.add('active');
                    
                    // Also highlight the parent dropdown toggle
                    const dropdownParent = item.closest('.dropdown-menu').previousElementSibling;
                    if (dropdownParent && dropdownParent.classList.contains('dropdown-toggle')) {
                        dropdownParent.classList.add('active');
                    }
                }
            });
        });
    </script>
</body>
</html>