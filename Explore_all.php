<?php
// Database connection
$servername = "localhost";
$username   = "root";     // your DB username
$password   = "root";         // your DB password
$database   = "yamahoo";  // your DB name

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch motorcycles where status = 1
$sql = "SELECT * FROM motor_cycle WHERE status = 1";
$result = $conn->query($sql);

// Fetch scooters where status = 1
$sql_scooter = "SELECT * FROM scooters WHERE status = 1";
$result_scooter = $conn->query($sql_scooter);

// Fetch mopeds where status = 1
$sql_moped = "SELECT * FROM moped WHERE status = 1";
$result_moped = $conn->query($sql_moped);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TVS Motorcycles - Performance & Reliability</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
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
        }

        
        /* Hero Section */
        .motorcycle-hero {
            background: linear-gradient(rgba(0, 15, 40, 0.8), rgba(0, 15, 40, 0.8)), 
                        url('https://www.tvsmotor.com/-/media/Project/Websites/TVS-Motor/TVS-Motor-New/Images/Motorcycles/apache-series/apache-rtr-160/hero-banner.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding: 180px 0;
            text-align: center;
            margin-bottom: 50px;
            position: relative;
            overflow: hidden;
        }

        .motorcycle-hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.6);
            margin-bottom: 1rem;
            animation: fadeInDown 1s ease;
        }

        .motorcycle-hero p {
            font-size: 1.5rem;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.5);
            animation: fadeInUp 1s ease 0.3s both;
        }

        /* Motorcycle Models Section */
        .section-title {
            color: var(--tvs-navy);
            margin-bottom: 30px;
            position: relative;
            padding-bottom: 15px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .section-title:after {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            bottom: 0;
            width: 80px;
            height: 3px;
            background-color: var(--tvs-navy);
        }

        .model-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-bottom: 30px;
            background: white;
        }

        .model-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 15px 30px rgba(0, 31, 63, 0.2);
        }

        .model-img {
            height: 250px;
            object-fit: cover;
            transition: all 0.5s ease;
        }

        .model-card:hover .model-img {
            transform: scale(1.05);
        }

        .model-name {
            color: var(--tvs-navy);
            font-weight: 700;
            margin-top: 15px;
            transition: color 0.3s ease;
        }

        .model-card:hover .model-name {
            color: var(--tvs-navy-light);
        }

        .specs-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .specs-table th {
            background-color: #f8f9fa;
            padding: 12px;
            text-align: left;
            width: 40%;
            font-weight: 600;
        }

        .specs-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        .color-option {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 10px;
            border: 2px solid #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            cursor: pointer;
        }

        .color-option:hover {
            transform: scale(1.2);
        }

        .btn-enquiry {
            background-color: var(--tvs-navy);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 31, 63, 0.2);
        }

        .btn-enquiry:hover {
            background-color: var(--tvs-navy-dark);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 31, 63, 0.3);
        }

        .model-details {
            background-color: #f9f9f9;
            border-radius: 10px;
            padding: 40px;
            margin-bottom: 40px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        /* Test Ride CTA */
        .test-ride-cta {
            background: linear-gradient(135deg, var(--tvs-navy) 0%, var(--tvs-navy-dark) 100%);
            color: white;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .test-ride-cta:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://www.tvsmotor.com/-/media/Project/Websites/TVS-Motor/TVS-Motor-New/Images/Motorcycles/apache-series/apache-rr-310/hero-banner.jpg') no-repeat center center;
            background-size: cover;
            opacity: 0.2;
            z-index: 0;
        }

        .test-ride-cta .container {
            position: relative;
            z-index: 1;
        }

        .test-ride-cta h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
        }

        .test-ride-cta p {
            font-size: 1.2rem;
            margin-bottom: 30px;
        }

        .btn-test-ride {
            background-color: white;
            color: var(--tvs-navy);
            border: none;
            padding: 15px 30px;
            border-radius: 5px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .btn-test-ride:hover {
            background-color: #f0f0f0;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
        }

        
    </style>
</head>
<body>
    <!-- Enhanced Header -->
    <?php include_once ('header.php'); ?>

    <!-- Hero Section -->
    <section class="motorcycle-hero">
        <div class="container">
            <h1 class="display-3 fw-bold animate__animated animate__fadeInDown">TVS Motorcycles</h1>
            <p class="lead animate__animated animate__fadeInUp animate__delay-1s">Experience the thrill of performance and reliability</p>
        </div>
    </section>

    <!-- Motorcycle Models Section -->
    <section class="container py-5">
        <div class="text-center mb-5">
            <h2 class="section-title">Our Motorcycle Range</h2>
            <p class="lead">Choose from our wide range of high-performance motorcycles designed for every rider</p>
        </div>
        
        <div class="row">
            <?php 
            if ($result->num_rows > 0): 
                while($row = $result->fetch_assoc()): 
            ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="model-card fade-in">
                    <img src="image/<?php echo $row['motor_img']; ?>" 
                         alt="<?php echo $row['motor_name']; ?>" class="img-fluid model-img">
                    <div class="p-4">
                        <h3 class="model-name"><?php echo $row['motor_name']; ?></h3>
                        <p><?php echo $row['motor_headline']; ?></p>
                        <a href="details.php?id=<?php echo $row['motor_id']; ?>" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            </div>
            <?php 
                endwhile; 
            else: 
            ?>
            <div class="col-12">
                <p class="text-center">No motorcycles available right now.</p>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Scooter Models Section -->
    <section class="container py-5">
        <div class="text-center mb-5">
            <h2 class="section-title">Our Scooter Range</h2>
            <p class="lead">Discover our range of feature-packed scooters designed for comfort and convenience</p>
        </div>
        
        <div class="row">
            <?php 
            if ($result_scooter->num_rows > 0): 
                while($row = $result_scooter->fetch_assoc()): 
            ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="model-card fade-in">
                    <img src="image/<?php echo $row['scooter_img']; ?>" 
                         alt="<?php echo $row['scooter_name']; ?>" class="img-fluid model-img">
                    <div class="p-4">
                        <h3 class="model-name"><?php echo $row['scooter_name']; ?></h3>
                        <p><?php echo $row['scooter_headline']; ?></p>
                        <a href="scooter_details.php?id=<?php echo $row['scooter_id']; ?>" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            </div>
            <?php 
                endwhile; 
            else: 
            ?>
            <div class="col-12">
                <p class="text-center">No scooters available right now.</p>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Moped Models Section -->
    <section class="container py-5">
        <div class="text-center mb-5">
            <h2 class="section-title">Our Moped Range</h2>
            <p class="lead">Choose from our range of rugged and fuel-efficient mopeds designed for work and daily commuting</p>
        </div>
        
        <div class="row">
            <?php 
            if ($result_moped->num_rows > 0): 
                while($row = $result_moped->fetch_assoc()): 
            ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="model-card fade-in">
                    <img src="image/<?php echo $row['moped_img']; ?>" 
                         alt="<?php echo $row['moped_name']; ?>" class="img-fluid model-img">
                    <div class="p-4">
                        <h3 class="model-name"><?php echo $row['moped_name']; ?></h3>
                        <p><?php echo $row['moped_headline']; ?></p>
                        <a href="moped_details.php?id=<?php echo $row['moped_id']; ?>" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            </div>
            <?php 
                endwhile; 
            else: 
            ?>
            <div class="col-12">
                <p class="text-center">No mopeds available right now.</p>
            </div>
            <?php endif; ?>
        </div>
    </section>
            
            
    <!-- Test Ride CTA -->
    <section class="test-ride-cta">
        <div class="container text-center">
            <h2 class="mb-4">Experience the Thrill Firsthand</h2>
            <p class="mb-4">Book a test ride today and feel the power of TVS motorcycles</p>
            <a href="Testride.php" class="btn btn-test-ride">Book a Test Ride</a>
        </div>
    </section>

    <?php include_once ('footer.php'); ?>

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

        // Smooth scrolling for anchor links
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // Fade-in animation for elements
            const fadeElements = document.querySelectorAll('.fade-in');
            
            function checkFade() {
                const windowHeight = window.innerHeight;
                const triggerPoint = windowHeight / 5 * 4;
                
                fadeElements.forEach(element => {
                    const elementTop = element.getBoundingClientRect().top;
                    
                    if (elementTop < triggerPoint) {
                        element.classList.add('visible');
                    }
                });
            }
            
            window.addEventListener('scroll', checkFade);
            checkFade(); // Run on initial load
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
<?php $conn->close(); ?>