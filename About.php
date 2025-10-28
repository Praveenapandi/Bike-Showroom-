<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About TVS Motor Company</title>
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

        /* Enhanced Header Design */
        .tvs-header {
            background: linear-gradient(135deg, var(--tvs-navy) 0%, var(--tvs-navy-dark) 100%);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 0.5rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
            padding:10px;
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
        }

        .nav-link:hover, .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white !important;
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

        /* About Hero Section */
        .about-hero {
            background: linear-gradient(rgba(0, 15, 40, 0.8), rgba(0, 15, 40, 0.8)), 
                        url('https://www.tvsmotor.com/-/media/Project/Websites/TVS-Motor/TVS-Motor-New/Images/About-Us/company-overview.jpg');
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

        .about-hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.6);
            margin-bottom: 1rem;
            animation: fadeInDown 1s ease;
        }

        .about-hero p {
            font-size: 1.5rem;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.5);
            animation: fadeInUp 1s ease 0.3s both;
        }

        /* Section Styles */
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

        /* Timeline Animation */
        .timeline {
            position: relative;
            padding-left: 50px;
            margin-top: 30px;
        }

        .timeline:before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background-color: var(--tvs-navy);
            transform: scaleY(0);
            transform-origin: top;
            animation: timelineGrow 2s ease forwards;
        }

        @keyframes timelineGrow {
            to { transform: scaleY(1); }
        }

        .timeline-item {
            position: relative;
            margin-bottom: 30px;
            opacity: 0;
            transform: translateX(-20px);
            transition: all 0.5s ease;
        }

        .timeline-item.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .timeline-item:before {
            content: '';
            position: absolute;
            left: -38px;
            top: 5px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background-color: var(--tvs-navy);
            border: 3px solid white;
            box-shadow: 0 0 0 4px var(--tvs-navy);
            transform: scale(0);
            transition: transform 0.5s ease;
        }

        .timeline-item.visible:before {
            transform: scale(1);
        }

        /* Values Cards Animation */
        .values-card {
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-bottom: 30px;
            background: white;
            transform: translateY(50px);
            opacity: 0;
        }

        .values-card.visible {
            transform: translateY(0);
            opacity: 1;
        }

        .values-card:hover {
            transform: translateY(-10px) scale(1.02) !important;
            box-shadow: 0 15px 30px rgba(0, 31, 63, 0.2);
        }

        .values-icon {
            width: 60px;
            height: 60px;
            margin-bottom: 15px;
            transition: all 0.5s ease;
        }

        .values-card:hover .values-icon {
            transform: rotateY(180deg) scale(1.2);
        }

        /* Leadership Team Animation */
        .team-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-bottom: 30px;
            background: white;
            transform: perspective(1000px) rotateY(90deg);
            opacity: 0;
            transform-origin: left;
        }

        .team-card.visible {
            transform: perspective(1000px) rotateY(0);
            opacity: 1;
        }

        .team-img {
            height: 250px;
            object-fit: cover;
            transition: all 0.5s ease;
            filter: grayscale(30%);
        }

        .team-card:hover .team-img {
            filter: grayscale(0%);
            transform: scale(1.05);
        }

        /* Global Presence Image Styles - CORRECTED */
.global-presence-img {
    position: relative;
    overflow: hidden;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transform: scale(0.9);
    opacity: 0;
    transition: all 1s ease;
    width: 636px; /* Changed from auto to 636px */
    height: 300px; /* Changed from auto to 300px */
    margin: 0 auto; /* Center the container */
}

.global-presence-img img {
    width: 100%; /* Changed from 300px to 100% */
    height: 100%; /* Changed from 300px to 100% */
    object-fit: cover; /* Ensures image fills container properly */
}

/* Keep the existing animation classes */
.global-presence-img.visible {
    transform: scale(1);
    opacity: 1;
}

.global-presence-img::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, rgba(0, 31, 63, 0.3), transparent);
    opacity: 0;
    transition: opacity 0.5s ease;
}

.global-presence-img:hover::after {
    opacity: 1;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .global-presence-img {
        width: 100%; /* Full width on mobile */
        height: auto; /* Auto height to maintain aspect ratio */
        max-width: 636px; /* Maximum width */
    }
    
    .global-presence-img img {
        height: auto; /* Auto height on mobile */
    }
}

        /* Awards Animation */
        .award-card {
            transition: all 0.5s ease;
            transform: scale(0.95);
            opacity: 0;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            background: white;
        }

        .award-card.visible {
            transform: scale(1);
            opacity: 1;
        }

        .award-card:hover {
            transform: scale(1.05) !important;
            box-shadow: 0 15px 30px rgba(0, 31, 63, 0.2);
        }

        .award-icon {
            width: 60px;
            height: 60px;
            transition: all 0.5s ease;
        }

        .award-card:hover .award-icon {
            transform: rotate(15deg) scale(1.2);
        }

        /* CSR Animation */
        .csr-img {
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transform: translateX(-50px);
            opacity: 0;
            transition: all 1s ease;
        }

        .csr-img.visible {
            transform: translateX(0);
            opacity: 1;
        }

        .csr-content {
            transform: translateX(50px);
            opacity: 0;
            transition: all 1s ease 0.3s;
        }

        .csr-content.visible {
            transform: translateX(0);
            opacity: 1;
        }

        /* Button Styles */
        .btn-tvs {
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

        .btn-tvs:hover {
            background-color: var(--tvs-navy-dark);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 31, 63, 0.3);
        }

        .btn-tvs-outline {
            background-color: transparent;
            border: 2px solid var(--tvs-navy);
            color: var(--tvs-navy);
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-tvs-outline:hover {
            background-color: var(--tvs-navy);
            color: white;
            transform: translateY(-2px);
        }

        
    </style>
</head>
<body>
    <!-- Enhanced Header -->
    <?php include_once ('header.php'); ?>

    <!-- Hero Section -->
    <section class="about-hero">
        <div class="container">
            <h1 class="display-3 fw-bold animate__animated animate__fadeInDown">About TVS Motor Company</h1>
            <p class="lead animate__animated animate__fadeInUp animate__delay-1s">A century of innovation, quality, and customer trust</p>
        </div>
    </section>

    <!-- Company Overview -->
    <section class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title">Our Story</h2>
                <p>With over <b>30 years of excellence, Vijai TVS</b> is a trusted name in <b>two-wheeler sales and service in Chidambaram and Tamil Nadu.</b> As an<b> authorised TVS dealership,</b> we are committed to <b>customer satisfaction, employee growth, and service quality.</b> </p>
                <p>Our legacy as the<b> No.1 choice for TVS bikes and scooters</b> comes from delivering <b>reliable vehicles, transparent service, and long-lasting trust</b>. At Vijai TVS, we believe that<b> happy customers and empowered employees</b> are the true drivers of success.</p>
                <a href="#history" class="btn btn-tvs">Explore Our History</a>
            </div>
            <div class="col-lg-6 text-center">
                <img src="image/Our Story Image.jpg" alt="TVS Factory" class="story-img">
            </div>
        </div>
    </section>

    <!-- History Timeline -->
    <section id="history" class="bg-light py-5">
        <div class="container">
            <h2 class="section-title text-center">Our Journey</h2>
            <div class="timeline">                
                <div class="timeline-item">
                    <h4>1993</h4>
                    <p><b>Our journey began when our founder entered the two-wheeler automobile sector as an in-charge at the Kinetic branch in Chidambaram.</b>.</p>
                </div>
                <div class="timeline-item">
                    <h4>1996</h4>
                    <p><b>Established our own venture Vijai Motors (Sales & Service), as an authorized Kinetic two-wheeler dealer.</b></p>
                </div>
                <div class="timeline-item">
                    <h4>2001</h4>
                    <p><b>Achieved No.1 Performance Dealer in Tamil Nadu (excluding metro cities) in the Kinetic segment.</b></p>
                </div>
                <div class="timeline-item">
                    <h4>2005</h4>
                    <p><b>Expanded into the TVS two-wheeler business.</b></p>
                </div>
                <div class="timeline-item">
                    <h4>2006</h4>
                    <p><b>Became an Authorized Dealer for TVS Motor Company, marking a new era of growth.</b></p>
                </div>
                <div class="timeline-item">
                    <h4>2007</h4>
                    <p><b>Emerged as a prominent and consistent market leader in Chidambaram and nearby regions</b></p>
                </div>
                <div class="timeline-item">
                    <h4>2011</h4>
                    <p><b>Elevated to Authorized Main Dealer status and launched Sri Vijay Agencies under our banner.</b></p>
                </div>
                <div class="timeline-item">
                    <h4>2017</h4>
                    <p><b>Opened a new branch at Vandigate, Chidambaram (Cuddalore Bypass Road).</b></p>
                </div>
                <div class="timeline-item">
                    <h4>2018</h4>
                    <p><b>Expanded further with our second branch in Kattumannarkoil.</b></p>
                </div>
                <div class="timeline-item">
                    <h4>2025(Present)</h4>
                    <p><b>Proudly continuing as the No.1 TVS dealer in Chidambaram, leading in two-wheeler sales, service excellence, and customer satisfaction.</b></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values -->
    <section class="container py-5">
        <h2 class="section-title text-center">Our Core Values</h2>
        <div class="row mt-4">
            <div class="col-md-4 mb-4">
                <div class="card values-card p-4">
                    <div class="text-center">
                        <img src="https://cdn-icons-png.flaticon.com/512/1001/1001271.png" alt="Innovation" class="values-icon">
                        <h4>Innovation</h4>
                    </div>
                    <p>We constantly push boundaries to develop cutting-edge technology and design that enhances the riding experience.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card values-card p-4">
                    <div class="text-center">
                        <img src="https://cdn-icons-png.flaticon.com/512/1001/1001286.png" alt="Quality" class="values-icon">
                        <h4>Quality</h4>
                    </div>
                    <p>Every TVS product undergoes rigorous testing to ensure it meets our high standards of quality and reliability.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card values-card p-4">
                    <div class="text-center">
                        <img src="https://cdn-icons-png.flaticon.com/512/1001/1001292.png" alt="Customer Focus" class="values-icon">
                        <h4>Customer Focus</h4>
                    </div>
                    <p>Our customers are at the heart of everything we do, from product development to after-sales service.</p>
                    <br>
                   
                </div>
            </div>
        </div>
    </section>

    <!-- Leadership Team -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="section-title text-center">Leadership Team</h2>
            <div class="row mt-4">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card team-card">
                        <img src="https://www.tvsmotor.com/-/media/Project/Websites/TVS-Motor/TVS-Motor-New/Images/About-Us/leadership/sudarshan-venu.jpg" class="card-img-top team-img" alt="Sudarshan Venu">
                        <div class="card-body">
                            <h5 class="card-title">Sudarshan Venu</h5>
                            <p class="card-text text-muted">Joint Managing Director</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card team-card">
                        <img src="https://www.tvsmotor.com/-/media/Project/Websites/TVS-Motor/TVS-Motor-New/Images/About-Us/leadership/kn-radhakrishnan.jpg" class="card-img-top team-img" alt="K.N. Radhakrishnan">
                        <div class="card-body">
                            <h5 class="card-title">K.N. Radhakrishnan</h5>
                            <p class="card-text text-muted">Director & CEO</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card team-card">
                        <img src="https://www.tvsmotor.com/-/media/Project/Websites/TVS-Motor/TVS-Motor-New/Images/About-Us/leadership/s-g-murali.jpg" class="card-img-top team-img" alt="S.G. Murali">
                        <div class="card-body">
                            <h5 class="card-title">S.G. Murali</h5>
                            <p class="card-text text-muted">Executive Vice President - Finance</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card team-card">
                        <img src="https://www.tvsmotor.com/-/media/Project/Websites/TVS-Motor/TVS-Motor-New/Images/About-Us/leadership/aniruddha-haldar.jpg" class="card-img-top team-img" alt="Aniruddha Haldar">
                        <div class="card-body">
                            <h5 class="card-title">Aniruddha Haldar</h5>
                            <p class="card-text text-muted">Senior Vice President - Marketing</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Global Presence -->
    <section class="container py-5">
        <h2 class="section-title text-center">Global Presence</h2>
        <div class="row mt-4 align-items-center">
            <div class="col-lg-6 text-center">
                <div class="global-presence-img">
                    <img src="image/global_presence.png" alt="TVS Global Presence" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-6">
                <p>TVS Motor Company has established a strong global footprint with operations in over 60 countries across Asia, Africa, and Latin America. Our international journey began in 1980s and today we have manufacturing facilities in Indonesia and assembly plants in multiple countries.</p>
                <p>Our global strategy focuses on understanding local customer needs and delivering products that offer superior performance, reliability, and value. This approach has helped us become one of the fastest growing two-wheeler brands in several emerging markets.</p>
                <ul>
                    <li>Manufacturing facilities in India and Indonesia</li>
                    <li>Assembly operations in Africa and Latin America</li>
                    <li>Extensive distribution and service network</li>
                    <li>R&D centers in India, UK, and Indonesia</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Awards & Recognition -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="section-title text-center">Awards & Recognition</h2>
            <div class="row mt-4">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 award-card">
                        <div class="card-body text-center">
                            <img src="https://cdn-icons-png.flaticon.com/512/1001/1001273.png" alt="Trophy" class="award-icon mb-3">
                            <h4>JD Power Awards</h4>
                            <p>Ranked highest in customer satisfaction for after-sales service for 5 consecutive years.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 award-card">
                        <div class="card-body text-center">
                            <img src="https://cdn-icons-png.flaticon.com/512/1001/1001280.png" alt="Medal" class="award-icon mb-3">
                            <h4>Design Excellence</h4>
                            <p>Apache RR 310 won the 'Best Design of the Year' award at the Indian Motorcycle Awards.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 award-card">
                        <div class="card-body text-center">
                            <img src="https://cdn-icons-png.flaticon.com/512/1001/1001285.png" alt="Award" class="award-icon mb-3">
                            <h4>Manufacturing Excellence</h4>
                            <p>Received the 'Best Plant Award' from the Japanese Institute of Plant Maintenance.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CSR Initiatives -->
    <section class="container py-5">
        <h2 class="section-title text-center">Corporate Social Responsibility</h2>
        <div class="row mt-4">
            <div class="col-lg-6 csr-content">
                <p>At <b>Vijai TVS</b>, we believe that true business success is not just about sales but also about <b>community development, sustainability, and social impact</b>. Our commitment to <b>Corporate Social Responsibility (CSR)</b> reflects our values of giving back to society while leading as a trusted <b>two-wheeler dealership in Chidambaram.</b></p>
                <ul>
                   
                    <li><strong> Skill Development & Employment:</strong> We provide internship opportunities and hands-on training to polytechnic and ITI students, empowering the next generation with two-wheeler servicing skills and employability.</li>
                   <br>
                    <li><strong>Environmental Welfare:</strong> Our Founder, Mr. C.R. Ravichandran, serves as the Vice President of Rotary Club of Chidambaram Midtown, reinforcing our pledge to sustainability. Through tree plantation drives, electric mobility promotion, and eco-friendly initiatives, we work towards a greener tomorrow.</li>
                   <br>
                    <li><strong>Road Safety Programs:</strong> With initiatives like bike rallies, helmet distribution campaigns, and rider awareness programs, we aim to make roads safer for everyone.</li>
                   <br>
                    <li><strong>Community Development:</strong> We actively support local schools, healthcare initiatives, free service camps in villages, and education support for financially challenged students, improving lives at the grassroots.</li>
                </ul>
                <a href="#" class="btn btn-tvs-outline">Learn About Our CSR Initiatives</a>
            </div>
            <div class="col-lg-6 text-center">
                <div class="csr-img">
                    <img src="image/Corporat.jpg" alt="TVS CSR" class="img-fluid">
                </div>
            </div>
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

            // Animation for timeline items
            const timelineItems = document.querySelectorAll('.timeline-item');
            
            function checkTimeline() {
                const windowHeight = window.innerHeight;
                const triggerPoint = windowHeight / 5 * 4;
                
                timelineItems.forEach((item, index) => {
                    const itemTop = item.getBoundingClientRect().top;
                    
                    if (itemTop < triggerPoint) {
                        setTimeout(() => {
                            item.classList.add('visible');
                        }, index * 200);
                    }
                });
            }
            
            window.addEventListener('scroll', checkTimeline);
            checkTimeline(); // Run on initial load

            // Animation for values cards
            const valuesCards = document.querySelectorAll('.values-card');
            
            function checkValuesCards() {
                const windowHeight = window.innerHeight;
                const triggerPoint = windowHeight / 5 * 4;
                
                valuesCards.forEach((card, index) => {
                    const cardTop = card.getBoundingClientRect().top;
                    
                    if (cardTop < triggerPoint) {
                        setTimeout(() => {
                            card.classList.add('visible');
                        }, index * 200);
                    }
                });
            }
            
            window.addEventListener('scroll', checkValuesCards);
            checkValuesCards();

            // Animation for team cards
            const teamCards = document.querySelectorAll('.team-card');
            
            function checkTeamCards() {
                const windowHeight = window.innerHeight;
                const triggerPoint = windowHeight / 5 * 4;
                
                teamCards.forEach((card, index) => {
                    const cardTop = card.getBoundingClientRect().top;
                    
                    if (cardTop < triggerPoint) {
                        setTimeout(() => {
                            card.classList.add('visible');
                        }, index * 200);
                    }
                });
            }
            
            window.addEventListener('scroll', checkTeamCards);
            checkTeamCards();

            // Animation for global presence image
            const globalImg = document.querySelector('.global-presence-img');
            
            function checkGlobalImg() {
                const windowHeight = window.innerHeight;
                const triggerPoint = windowHeight / 5 * 4;
                const imgTop = globalImg.getBoundingClientRect().top;
                
                if (imgTop < triggerPoint) {
                    globalImg.classList.add('visible');
                }
            }
            
            window.addEventListener('scroll', checkGlobalImg);
            checkGlobalImg();

            // Animation for award cards
            const awardCards = document.querySelectorAll('.award-card');
            
            function checkAwardCards() {
                const windowHeight = window.innerHeight;
                const triggerPoint = windowHeight / 5 * 4;
                
                awardCards.forEach((card, index) => {
                    const cardTop = card.getBoundingClientRect().top;
                    
                    if (cardTop < triggerPoint) {
                        setTimeout(() => {
                            card.classList.add('visible');
                        }, index * 200);
                    }
                });
            }
            
            window.addEventListener('scroll', checkAwardCards);
            checkAwardCards();

            // Animation for CSR section
            const csrImg = document.querySelector('.csr-img');
            const csrContent = document.querySelector('.csr-content');
            
            function checkCSR() {
                const windowHeight = window.innerHeight;
                const triggerPoint = windowHeight / 5 * 4;
                const csrTop = csrImg.getBoundingClientRect().top;
                
                if (csrTop < triggerPoint) {
                    csrImg.classList.add('visible');
                    csrContent.classList.add('visible');
                }
            }
            
            window.addEventListener('scroll', checkCSR);
            checkCSR();
            
            // JavaScript for floating buttons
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