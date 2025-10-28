<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TVS Motor Company</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Animate CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Racing+Sans+One&display=swap" rel="stylesheet">
    <style>
        /* General Styles */
        :root {
            --primary-color: #001f3f; /* Navy Blue */
            --secondary-color: #003366; /* Darker Navy Blue */
            --accent-color: #0056b3;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --button-red: #d32f2f; /* Red for buttons only */
            --tvs-red: #002366; 
            --tvs-dark: #1a1a1a;
            --tvs-light: #f8f9fa;
            --tvs-accent: #ffc107;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #ffffff; /* White background for entire site */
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
            box-shadow: 0 10px 20px rgba(0, 35, 102, 0.3);
        }
        
        .btn-tvs-outline {
            background-color: transparent;
            border: 2px solid var(--tvs-red);
            color: var(--tvs-red);
        }
        
        .btn-tvs-outline:hover {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 35, 102, 0.3);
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
        
        /* Contact Hero Section */
        .contact-hero {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://www.tvsmotor.com/-/media/Project/Websites/TVS-Motor/TVS-Motor-New/Images/Homepage-Banner/apache-rtr-310-homepage-banner.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 150px 0 100px;
            text-align: center;
            position: relative;
        }
        
        .contact-hero h1 {
            font-family: 'Racing Sans One', cursive;
            font-size: 3.5rem;
            margin-bottom: 20px;
            text-transform: uppercase;
            animation: fadeInDown 1s ease;
        }
        
        .contact-hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 30px;
            animation: fadeInUp 1s ease 0.3s both;
        }
        
        /* Contact Section */
        .contact-section {
            position: relative;
            background-color: var(--tvs-light);
        }
        
        .contact-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            padding: 40px;
            transition: all 0.4s ease;
            height: 100%;
        }
        
        .contact-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.12);
        }
        
        .contact-icon {
            width: 70px;
            height: 70px;
            background-color: var(--tvs-red);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin: 0 auto 25px;
            transition: all 0.4s ease;
        }
        
        .contact-card:hover .contact-icon {
            transform: rotateY(180deg);
        }
        
        .contact-info h4 {
            color: var(--tvs-red);
            margin-bottom: 15px;
        }
        
        .contact-info p {
            margin-bottom: 5px;
        }
        
        .contact-info a {
            color: var(--tvs-dark);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .contact-info a:hover {
            color: var(--tvs-red);
        }
        
        /* Location Section */
        .location-section {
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
        
        /* Contact Form */
        .contact-form {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            padding: 40px;
            transition: all 0.4s ease;
        }
        
        .contact-form:hover {
            transform: translateY(-5px);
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
            box-shadow: 0 0 0 0.25rem rgba(0, 35, 102, 0.25);
        }
        
        textarea.form-control {
            height: auto;
            min-height: 120px;
        }
        
        /* FAQ Section */
        .faq-section {
            background-color: var(--tvs-light);
        }
        
        .accordion-button {
            font-weight: 600;
            padding: 15px 20px;
        }
        
        .accordion-button:not(.collapsed) {
            background-color: rgba(0, 35, 102, 0.1);
            color: var(--tvs-red);
        }
        
        .accordion-button:focus {
            box-shadow: none;
            border-color: rgba(0, 35, 102, 0.25);
        }
        
        .accordion-button::after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23002366'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
        }
        
        /* Carousel Styles */
        .carousel {
            margin-bottom: 30px;
        }

        .carousel-item img {
            object-fit: cover;
        }
        
        .carousel-caption {
            background-color: rgba(0, 31, 63, 0.7); /* Navy Blue background */
            padding: 20px;
            border-radius: 5px;
            bottom: 100px;
        }
        
        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: var(--primary-color); /* Navy Blue */
            padding: 20px;
            border-radius: 50%;
        }

        /* About TVS Section */
        .about-tvs {
            padding: 60px 0;
            background-color: #ffffff; /* White background */
        }

        .about-tvs h2 {
            color: var(--primary-color); /* Navy Blue */
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
        }
        
        .about-tvs h2:after {
            content: '';
            position: absolute;
            width: 50%;
            height: 3px;
            background-color: var(--primary-color); /* Navy Blue */
            bottom: -10px;
            left: 0;
        }

        /* Vehicle Cards */
        .vehicle-card {
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            overflow: hidden;
            border-radius: 10px;
            background-color: #ffffff; /* White background */
        }

        .vehicle-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .vehicle-card img {
            transition: all 0.5s ease;
        }
        
        .vehicle-card:hover img {
            transform: scale(1.05);
        }

        .vehicle-card .card-body {
            text-align: center;
        }
        
        .vehicle-card .card-title {
            color: var(--primary-color); /* Navy Blue */
            font-weight: 600;
        }

        .service-section-redesigned {
            background: #ffffff; /* White background */
            padding: 60px 0;
            border-radius: 15px;
            margin: 40px 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); /* Same as vehicle cards */
        }
        
        .service-image-container {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            height: 100%;
        }
        
        .service-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .service-image-container:hover .service-image {
            transform: scale(1.03);
        }
        
        .service-content {
            padding: 30px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .service-badge {
            background-color: var(--primary-color); /* Navy Blue */
            color: white;
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 20px;
        }
        
        .service-feature-list {
            list-style: none;
            padding: 0;
            margin: 25px 0;
        }
        
        .service-feature-list li {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
        }
        
        .service-feature-list i {
            color: var(--primary-color); /* Navy Blue */
            font-size: 18px;
            margin-right: 15px;
            margin-top: 3px;
            flex-shrink: 0;
        }
        
        .service-cta-button {
            background: linear-gradient(135deg, var(--button-red), #b71c1c); /* Red gradient for buttons */
            border: none;
            padding: 15px 30px;
            font-weight: 600;
            letter-spacing: 0.5px;
            border-radius: 50px;
            box-shadow: 0 5px 15px rgba(211, 47, 47, 0.2);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
            color:white;
        }
        
        .service-cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(211, 47, 47, 0.3);
        }

        /* Button Styles - Changed to red for buttons only */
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

        .btn-outline-primary {
            color: var(--button-red); /* Red */
            border-color: var(--button-red); /* Red */
            padding: 10px 25px;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background-color: var(--button-red); /* Red */
            border-color: var(--button-red); /* Red */
            color: white;
            transform: translateY(-2px);
        }
        
        /* Special button for Visit Us - Navy Blue */
        .btn-navy {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            padding: 10px 25px;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        
        .btn-navy:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            color: white;
            transform: translateY(-2px);
        }
        
        /* Section Headings */
        .section-heading {
            position: relative;
            margin-bottom: 50px;
            text-align: center;
            color: var(--primary-color); /* Navy Blue */
        }
        
        .section-heading:after {
            content: '';
            position: absolute;
            width: 80px;
            height: 3px;
            background-color: var(--primary-color); /* Navy Blue */
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
        }

        /* Forms */
        .form-section {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            margin: 40px 0;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-top: 4px solid var(--primary-color); /* Navy Blue */
        }
        
        .form-section h2 {
            color: var(--primary-color); /* Navy Blue */
            margin-bottom: 30px;
            text-align: center;
        }
        
        .form-control:focus {
            border-color: var(--primary-color); /* Navy Blue */
            box-shadow: 0 0 0 0.25rem rgba(0, 31, 63, 0.25);
        }

        /* Color Options */
        .color-options {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .color-option {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: 1px solid #ddd;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .color-option:hover {
            transform: scale(1.1);
        }

        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .carousel-item img {
                height: 400px;
            }
            
            .section-padding {
                padding: 70px 0;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .contact-hero h1 {
                font-size: 2.5rem;
            }
        }
        
        @media (max-width: 768px) {
            .about-tvs .col-md-6 {
                margin-bottom: 30px;
            }
            
            .carousel-item img {
                height: 300px;
            }
            
            .carousel-caption {
                bottom: 20px;
                padding: 10px;
            }
            
            .navbar-nav .nav-link {
                padding: 0.5rem 0;
                margin: 0;
            }
            
            .section-padding {
                padding: 60px 0;
            }
            
            .contact-card, .contact-form {
                padding: 30px;
            }
            
            .contact-hero {
                padding: 120px 0 80px;
            }
            
            .contact-hero h1 {
                font-size: 2rem;
            }
        }
        
        @media (max-width: 576px) {
            .carousel-item img {
                height: 250px;
            }
            
            .form-section {
                padding: 25px;
            }
            
            .section-padding {
                padding: 50px 0;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .btn-tvs {
                padding: 8px 20px;
                font-size: 13px;
            }
            
            .contact-hero {
                padding: 100px 0 60px;
            }
            
            .contact-hero h1 {
                font-size: 1.8rem;
            }
        }

        /* Location Buttons */
        .location-btn {
            transition: all 0.3s ease;
            min-width: 150px;
            text-align: center;
            border-width: 2px;
            font-weight: 500;
        }
        
        .location-btn.active {
            background-color: var(--primary-color); /* Navy Blue */
            color: white !important;
            border-color: var(--primary-color); /* Navy Blue */
        }
        
        .location-btn:hover:not(.active) {
            background-color: var(--light-color);
            color: var(--primary-color) !important; /* Navy Blue */
        }
        
        .location-card {
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            height: 100%;
            transition: all 0.5s ease;
            border-radius: 10px;
            overflow: hidden;
            background-color: #ffffff; /* White background */
        }
        
        .location-card .card-body {
            padding: 2rem;
        }
        
        .location-card .card-title {
            color: var(--primary-color); /* Navy Blue */
            font-weight: 600;
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .location-card .card-title:after {
            content: '';
            position: absolute;
            width: 50px;
            height: 3px;
            background-color: var(--primary-color); /* Navy Blue */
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

        /* Customer Reviews Section */
        .reviews-section {
            padding: 80px 0;
            background: #ffffff;
            margin: 60px 0;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .review-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .review-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .review-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .review-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
            border: 2px solid var(--primary-color);
        }

        .review-name {
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--primary-color);
        }

        .review-role {
            opacity: 0.8;
            font-size: 0.9rem;
        }

        .review-stars {
            color: #FFD700;
            margin-bottom: 15px;
        }

        .review-text {
            line-height: 1.8;
            font-style: italic;
        }

        /* Reviews Carousel Specific Styles - Fixed */
        #reviewsCarousel {
            position: relative;
        }

        #reviewsCarousel .carousel-indicators {
            bottom: -50px;
        }

        #reviewsCarousel .carousel-indicators button {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: var(--primary-color);
            border: none;
        }

        #reviewsCarousel .carousel-indicators button.active {
            background-color: var(--button-red);
        }

        #reviewsCarousel .carousel-control-prev,
        #reviewsCarousel .carousel-control-next {
            width: 50px;
            height: 50px;
            top: 50%;
            transform: translateY(-50%);
            background-color: var(--primary-color);
            border-radius: 50%;
            opacity: 0.9;
            transition: all 0.3s ease;
            border: none;
        }

        #reviewsCarousel .carousel-control-prev {
            left: 20px;
        }

        #reviewsCarousel .carousel-control-next {
            right: 20px;
        }

        #reviewsCarousel .carousel-control-prev:hover,
        #reviewsCarousel .carousel-control-next:hover {
            background-color: var(--button-red);
            opacity: 1;
            transform: translateY(-50%) scale(1.1);
        }

        /* Font Awesome Icons for Carousel Controls */
        #reviewsCarousel .carousel-control-prev-icon,
        #reviewsCarousel .carousel-control-next-icon {
            background: none !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: auto !important;
            height: auto !important;
            font-size: 20px;
            color: white !important;
        }

        #reviewsCarousel .carousel-control-prev-icon i,
        #reviewsCarousel .carousel-control-next-icon i {
            filter: none !important;
            color: white !important;
        }

        /* Container positioning for better arrow placement */
        #reviewsCarousel .carousel-inner {
            position: relative;
            padding: 0 60px;
        }

        @media (max-width: 768px) {
            #reviewsCarousel .carousel-control-prev {
                left: 10px;
            }
            
            #reviewsCarousel .carousel-control-next {
                right: 10px;
            }
            
            #reviewsCarousel .carousel-control-prev,
            #reviewsCarousel .carousel-control-next {
                width: 40px;
                height: 40px;
            }
            
            #reviewsCarousel .carousel-inner {
                padding: 0 50px;
            }
            
            #reviewsCarousel .carousel-control-prev-icon,
            #reviewsCarousel .carousel-control-next-icon {
                font-size: 16px;
            }
        }

        @media (max-width: 576px) {
            #reviewsCarousel .carousel-control-prev,
            #reviewsCarousel .carousel-control-next {
                width: 35px;
                height: 35px;
            }
            
            #reviewsCarousel .carousel-inner {
                padding: 0 45px;
            }
            
            #reviewsCarousel .carousel-control-prev-icon,
            #reviewsCarousel .carousel-control-next-icon {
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
        
        /* Animation Classes */
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        .animate-float-delay {
            animation: float 6s ease-in-out 1s infinite;
        }
        
        .animate-pulse {
            animation: pulse 2s ease infinite;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>


    <!-- Header -->
    <?php include_once ('header.php'); ?>
    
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

    <!-- Image Slider -->
    <div id="tvsCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#tvsCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#tvsCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#tvsCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            <button type="button" data-bs-target="#tvsCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="image/TVS Orbiter New launch banner.jpg" class="d-block w-100" alt="TVS Motorcycle">
            </div>
            <div class="carousel-item">
                <img src="image/TVS Jupiter 110 Black Edition banner.jpg" class="d-block w-100" alt="TVS Scooter">
            </div>
            <div class="carousel-item">
                <img src="image/TVS Raider Deadpool & Wolverine Edition banner.jpg" class="d-block w-100" alt="TVS Moped">
            </div>
            <div class="carousel-item">
                <img src="image/iQube Hero Banner.jpg" class="d-block w-100" alt="TVS Technology">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#tvsCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#tvsCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Home Section -->
        <section id="home">
            <!-- About TVS Section -->
            <section class="about-tvs row align-items-center">
                <div class="col-md-6">
                    <img src="image/About Us Image.jpg" alt="About TVS" class="img-fluid rounded shadow">
                </div>
                <div class="col-md-6">
                    <h2>About Vijai TVS</h2>
                    <p>Welcome to <b>[Your Showroom Name]</b> – Authorized TVS Dealership, your trusted destination for TVS two-wheelers in [Location/City]. We take pride in being a part of the TVS Motor family, one of India's most respected and innovative two-wheeler manufacturers.</p>
                    <p>At <b>[Your Showroom Name]</b>, we believe in offering more than just vehicles – we provide an experience. From stylish scooters to powerful motorcycles and dependable mopeds, our wide range of TVS two-wheelers is designed to match every customer's lifestyle and needs.</p>
                    <p><b>Wide Range of Models</b>– Explore the complete lineup of TVS motorcycles, scooters, and mopeds under one roof.</p>
                    <p><b>Customer-Centric Service</b> – Our team is committed to guiding you through every step, from selecting the right vehicle to hassle-free financing and insurance support.</p>
                    <p><b>Quality After-Sales Support</b> – With a state-of-the-art service center and genuine TVS spare parts, we ensure your two-wheeler stays in top condition.</p>
                    <p><b>Trust & Transparency</b> – We believe in long-term customer relationships built on trust, honesty, and reliable service.</p>
                    <div class="mt-4">
                        <a href="Contact.php" class="btn btn-navy me-3">Visit Us</a> <!-- Changed to navy blue -->
                        <a href="Testride.php" class="btn btn-outline-primary">Book Test Ride</a>
                    </div>
                </div>
            </section>

            <!-- Our Vehicles Section -->
            <section class="our-vehicles mt-5 pt-5">
                <h2 class="section-heading">Our Vehicles</h2>
                <div class="row">
                    <div class="col-md-4">
                        <div class="card vehicle-card">
                            <img src="image/Motorcycles Image.jpg" class="card-img-top" alt="Motorcycle">
                            <div class="card-body">
                                <h5 class="card-title">Motorcycle</h5>
                                <p class="card-text">Experience power and performance with our range of motorcycles.</p>
                                <a href="Motorecycle.php" class="btn btn-primary">Explore</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card vehicle-card">
                            <img src="image/Scooters Image.jpg" class="card-img-top" alt="Scooter">
                            <div class="card-body">
                                <h5 class="card-title">Scooter</h5>
                                <p class="card-text">Stylish, convenient and fuel-efficient scooters for urban commuting.</p>
                                <a href="Scooter.php" class="btn btn-primary">Explore</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card vehicle-card">
                            <img src="image/Moped Image.jpg" class="card-img-top" alt="Moped">
                            <div class="card-body">
                                <h5 class="card-title">Moped</h5>
                                <p class="card-text">Economical and reliable mopeds for everyday transportation.</p>
                                <a href="Moped.php" class="btn btn-primary">Explore</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </section>

        <!-- Spare Parts Section -->
        <section id="spare-parts" class="mt-5 pt-5">
            <h2 class="section-heading">Spare Parts & Accessories</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 vehicle-card">
                        <img src="image/Motor Spareparts icon.png" class="spare-parts-image" alt="Motorcycle Parts">
                        <div class="card-body text-center">
                            <br>
                            <br>
                            <h5 class="card-title">Motorcycle Parts</h5>
                            <p class="card-text">Genuine spare parts for all TVS motorcycle models.</p>
                            <a href="Spare_parts.php" class="btn btn-primary">Explore</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 vehicle-card">
                        <img src="image/Scooter Spareparts icon.png" class="spare-parts-image" alt="Scooter Parts">
                        <div class="card-body text-center">
                            <h5 class="card-title">Scooter Parts</h5>
                            <p class="card-text">Original spare parts for all TVS scooter models.</p>
                            <a href="Spare_parts.php" class="btn btn-primary">Explore</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 vehicle-card">
                        <img src="image/Moped spare icon.png" class="spare-parts-image" alt="Accessories">
                        <div class="card-body text-center">
                            <h5 class="card-title">Moped Parts</h5>
                            <p class="card-text">Premium spare parts for all TVS Moped models.</p>
                            <a href="Spare_parts.php" class="btn btn-primary">Explore</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Customer Reviews Section -->
        <section class="reviews-section">
            <div class="container">
                <h2 class="section-heading">What Our Customers Say</h2>
                
                <!-- Reviews Carousel -->
                <div id="reviewsCarousel" class="carousel slide" data-bs-ride="carousel">
                    <!-- Carousel Indicators -->
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#reviewsCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#reviewsCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#reviewsCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    </div>
                    
                    <!-- Carousel Items -->
                    <div class="carousel-inner">
                        <!-- Slide 1 -->
                        <div class="carousel-item active">
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <div class="review-card">
                                        <div class="review-header">
                                            <div>
                                                <h5 class="review-name">Sivaranjini V</h5>
                                            </div>
                                        </div>
                                        <div class="review-stars">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                        <p class="review-text">"We had a very good experience with Vijay TVS, Annamalai Nagar. Divya and cashier Balamurugan assisted us in booking and delivering the bike on time—truly excellent service overall."</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Slide 2 -->
                        <div class="carousel-item">
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <div class="review-card">
                                        <div class="review-header">
                                            <div>
                                                <h5 class="review-name">Kadhir Avan</h5>
                                            </div>
                                        </div>
                                        <div class="review-stars">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                        </div>
                                        <p class="review-text">"Good service vijai tvs and service advisor approach is very nice and, very very quickly repaired my vehicle, workshop interaer very nice look and staff all are good response I love vijai tvs"</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Slide 3 -->
                        <div class="carousel-item">
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <div class="review-card">
                                        <div class="review-header">
                                            <div>
                                                <h5 class="review-name">Nithya Rangarajan</h5>
                                            </div>
                                        </div>
                                        <div class="review-stars">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                        <p class="review-text">"Everything very nice . Good Response . Quick delivery . ThankYou Vijai TVS Team ."</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Carousel Controls - Fixed Version -->
                    <button class="carousel-control-prev" type="button" data-bs-target="#reviewsCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true">
                            <i class="fas fa-chevron-left"></i>
                        </span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#reviewsCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
                <!-- End Reviews Carousel -->
            </div>
        </section>

        <!-- Service Section -->
        <section id="service" class="service-section-redesigned">
            <div class="container">
                <h2 class="section-heading">Premium Service Experience</h2>
                <div class="row">
                    <!-- Left Side - HD Image -->
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <div class="service-image-container">
                            <img src="image/Service Image.jpg" alt="TVS Premium Service" class="service-image">
                        </div>
                    </div>
                    
                    <!-- Right Side - Service Content -->
                    <div class="col-lg-6">
                        <div class="service-content">
                            <span class="service-badge">Premium Care</span>
                            <h3 class="mb-4">Expert Service for Your TVS Vehicle</h3>
                            <p class="mb-4">Experience the highest standard of service with TVS-trained technicians using genuine parts and state-of-the-art equipment to keep your vehicle performing at its best.</p>
                            
                            <ul class="service-feature-list">
                                <li>
                                    <i class="fas fa-check-circle"></i>
                                    <div>
                                        <h6 class="mb-1">Genuine TVS Parts</h6>
                                        <p class="mb-0 text-muted">Only authentic components for optimal performance</p>
                                    </div>
                                </li>
                                <li>
                                    <i class="fas fa-check-circle"></i>
                                    <div>
                                        <h6 class="mb-1">Expert Technicians</h6>
                                        <p class="mb-0 text-muted">Factory-trained professionals with years of experience</p>
                                    </div>
                                </li>
                                <li>
                                    <i class="fas fa-check-circle"></i>
                                    <div>
                                        <h6 class="mb-1">Quick Service Turnaround</h6>
                                        <p class="mb-0 text-muted">Most services completed within 4 hours</p>
                                    </div>
                                </li>
                                <li>
                                    <i class="fas fa-check-circle"></i>
                                    <div>
                                        <h6 class="mb-1">Comprehensive Diagnostics</h6>
                                        <p class="mb-0 text-muted">Advanced tools for accurate issue identification</p>
                                    </div>
                                </li>
                            </ul>
                            
                            <a href="Bookservice.php" class="btn service-cta-button">
                                <i class="fas fa-calendar-check me-2"></i> Book a Service Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Test Ride Section -->
        <section id="test-ride" class="form-section">
            <h2>Book a Test Ride</h2>
            <form id="testRideForm" onsubmit="submitTestRideForm(event)">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="testRideModel" class="form-label">Model</label>
                        <select class="form-select" id="testRideModel" name="model" required>
                            <option value="">Select Model</option>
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
                    <div class="col-md-6 mb-3">
                        <label for="testRideName" class="form-label">Name</label>
                        <input type="text" class="form-control" id="testRideName" name="name" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="testRideEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="testRideEmail" name="email" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="testRidePhone" class="form-label">Phone</label>
                        <input type="tel" class="form-control" id="testRidePhone" name="phone" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="testRideLocation" class="form-label">Location</label>
                    <select class="form-select" id="testRideLocation" name="location" required>
                        <option value="">Select Branch</option>
                        <option value="annamalai-nagar">Annamalai Nagar</option>
                        <option value="vandigate">Vandigate</option>
                        <option value="bhuvanagiri">Bhuvanagiri</option>
                        <option value="kattumannarkoil">Kattumannarkoil</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">Submit Request</button>
            </form>
        </section>

       <!-- Location Section -->
    <section id="locations" class="location-section section-padding">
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

    <!-- Contact Form Section -->
    <section id="contact-form" class="section-padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center mb-5">
                    <h2 class="section-title">Send Us a Message</h2>
                    <p class="lead">Fill out the form below and we'll get back to you as soon as possible</p>
                </div>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="contact-form">
                        <form id="contactForm" onsubmit="submitContactForm(event)">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="contactName" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="contactName" name="name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="contactEmail" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="contactEmail" name="email" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="contactPhone" class="form-label">Phone</label>
                                    <input type="tel" class="form-control" id="contactPhone" name="phone" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="contactSubject" class="form-label">Subject</label>
                                    <select class="form-select" id="contactSubject" name="subject" required>
                                        <option value="">Select Subject</option>
                                        <option value="sales">Sales Inquiry</option>
                                        <option value="service">Service Inquiry</option>
                                        <option value="parts">Spare Parts</option>
                                        <option value="feedback">Feedback</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="contactMessage" class="form-label">Message</label>
                                <textarea class="form-control" id="contactMessage" name="message" rows="5" required></textarea>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-tvs btn-tvs-primary">
                                    <i class="fas fa-paper-plane me-2"></i> Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section section-padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center mb-5">
                    <h2 class="section-title">Frequently Asked Questions</h2>
                    <p class="lead">Find answers to common questions about TVS products and services</p>
                </div>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item mb-3 border-0 shadow-sm">
                            <h3 class="accordion-header" id="headingOne">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                    What are your customer service hours?
                                </button>
                            </h3>
                            <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Our customer service team is available Monday through Saturday from 8:00 AM to 8:00 PM. You can reach us by phone, email, or live chat during these hours.
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center mt-5">
                        <p>Didn't find what you're looking for?</p>
                        <a href="#contact-form" class="btn btn-tvs btn-tvs-outline">Ask Your Question</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    </div>

    <!-- Floating Action Buttons -->
    <div class="floating-buttons">
        <a href="Testride.php" class="fab-button test-ride animate__animated animate__fadeInUp">
            <i class="fas fa-motorcycle"></i>
            <span class="fab-tooltip">Book Test Ride</span>
        </a>
        <a href="https://wa.me/919876543210" target="_blank" class="fab-button whatsapp animate__animated animate__fadeInUp">
            <i class="fab fa-whatsapp"></i>
            <span class="fab-tooltip">Chat on WhatsApp</span>
        </a>
    </div>

    <!-- Enhanced Footer -->
    <?php include_once ('footer.php'); ?>

    <!-- Back to Top Button -->
    <a href="#" class="btn btn-tvs btn-tvs-primary position-fixed bottom-0 end-0 m-4" id="back-to-top" style="display: none;">
        <i class="fas fa-arrow-up"></i>
    </a>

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
        function submitContactForm(e) {
            e.preventDefault();
            
            // Show loading state
            const submitBtn = e.target.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Sending...';
            submitBtn.disabled = true;
            
            // Simulate API call
            setTimeout(() => {
                // Show success message
                alert('Your message has been sent successfully! We will contact you shortly.');
                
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

        // Initialize carousel
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize main carousel
            var myCarousel = document.querySelector('#tvsCarousel');
            var carousel = new bootstrap.Carousel(myCarousel, {
                interval: 4000,
                pause: 'hover'
            });

            // Initialize reviews carousel
            var reviewsCarousel = document.querySelector('#reviewsCarousel');
            var reviewsCarouselInstance = new bootstrap.Carousel(reviewsCarousel, {
                interval: 5000,
                pause: 'hover',
                wrap: true
            });

            // Smooth scrolling for anchor links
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

            // Set minimum date for service booking to today
            const today = new Date();
            const dd = String(today.getDate()).padStart(2, '0');
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const yyyy = today.getFullYear();
            
            // Back to top button
            const backToTopButton = document.getElementById('backToTop');
            
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTopButton.style.display = 'block';
                } else {
                    backToTopButton.style.display = 'none';
                }
            });
            
            backToTopButton.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({top: 0, behavior: 'smooth'});
            });
        });

        // Form submission handlers
        function submitTestRideForm(e) {
            e.preventDefault();
            alert('Test ride request submitted successfully!');
            e.target.reset();
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>