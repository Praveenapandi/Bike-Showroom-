<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TVS Spare Parts - Genuine Parts & Accessories</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Animate CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root {
            --tvs-navy: #001f3f;
            --tvs-navy-dark: #00152b;
            --tvs-navy-light: #003366;
            --tvs-red: #e4002b;
            --tvs-dark: #1a1a1a;
            --tvs-light: #f8f9fa;
            --tvs-motorcycle: #4a90e2;
            --tvs-scooter: #50c878;
            --tvs-moped: #ff6b35;
            --tvs-all: #9b59b6;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            overflow-x: hidden;
        }

        /* Page Header with Animation */
        .page-header {
            background: linear-gradient(rgba(0, 15, 40, 0.8), rgba(0, 15, 40, 0.8)), 
                        url('https://www.tvsmotor.com/-/media/Project/Websites/TVS-Motor/TVS-Motor-New/Images/Motorcycles/apache-series/apache-rtr-160/hero-banner.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            text-align: center;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, var(--tvs-navy) 0%, transparent 100%);
            opacity: 0.7;
            z-index: 1;
        }

        .page-header .container {
            position: relative;
            z-index: 2;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.6);
            margin-bottom: 1rem;
            animation: fadeInUp 1s ease;
        }

        .page-header p {
            font-size: 1.2rem;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.5);
            animation: fadeInUp 1.2s ease;
        }

        /* Category Filter Buttons */
        .category-filter {
            margin-bottom: 30px;
            animation: fadeIn 0.8s ease;
        }

        .category-buttons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .category-btn {
            padding: 15px 30px;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .category-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: all 0.6s ease;
        }

        .category-btn:hover::before {
            left: 100%;
        }

        .category-btn i {
            margin-right: 10px;
            transition: transform 0.3s ease;
        }

        .category-btn:hover i {
            transform: translateY(-3px);
        }

        .category-btn.active {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .category-btn.active i {
            transform: rotate(15deg);
        }

        .btn-all {
            background: linear-gradient(45deg, var(--tvs-all), #8e44ad);
            color: white;
        }

        .btn-motorcycle {
            background: linear-gradient(45deg, var(--tvs-motorcycle), #2a6fc5);
            color: white;
        }

        .btn-scooter {
            background: linear-gradient(45deg, var(--tvs-scooter), #3a9d5d);
            color: white;
        }

        .btn-moped {
            background: linear-gradient(45deg, var(--tvs-moped), #e55a2a);
            color: white;
        }

        /* Search Section with Animation */
        .search-section {
            background-color: #f8f9fa;
            padding: 30px 0;
            margin-bottom: 40px;
            animation: slideInUp 0.8s ease;
        }

        .search-box {
            position: relative;
            max-width: 600px;
            margin: 0 auto;
        }

        .search-input {
            width: 100%;
            padding: 15px 20px;
            border-radius: 50px;
            border: 2px solid #e9ecef;
            font-size: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--tvs-navy);
            box-shadow: 0 4px 15px rgba(0, 31, 63, 0.2);
        }

        .search-btn {
            position: absolute;
            right: 5px;
            top: 5px;
            background: var(--tvs-navy);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 10px 20px;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            background: var(--tvs-navy-dark);
            transform: scale(1.05);
        }

        /* Parts Table with Animation */
        .parts-table-container {
            margin-bottom: 40px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border-radius: 10px;
            overflow: hidden;
            animation: fadeIn 1s ease;
        }

        .parts-table {
            width: 100%;
            border-collapse: collapse;
        }

        .parts-table th {
            background-color: var(--tvs-navy);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        .parts-table td {
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .parts-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .parts-table tr {
            transition: all 0.3s ease;
        }

        .parts-table tr:hover {
            background-color: #e9ecef;
            transform: translateX(5px);
        }

        .parts-table tr:hover td {
            padding-left: 20px;
        }

        .part-number {
            font-weight: 600;
            color: var(--tvs-navy);
        }

        .part-price {
            font-weight: 600;
            color: #28a745;
        }
        
        .buy-btn {
            background-color: #25D366; /* WhatsApp green */
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .buy-btn:hover {
            background-color: #128C7E;
            transform: scale(1.05);
        }
        
        .buy-btn i {
            margin-right: 5px;
        }

        .no-results {
            text-align: center;
            padding: 40px;
            color: #6c757d;
            animation: fadeIn 0.5s ease;
        }

        .loading-spinner {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes fadeInUp {
            from { 
                opacity: 0;
                transform: translateY(20px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInUp {
            from { 
                opacity: 0;
                transform: translateY(50px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .page-header {
                padding: 70px 0;
            }
            
            .page-header h1 {
                font-size: 2rem;
            }
            
            .category-btn {
                padding: 12px 20px;
                font-size: 1rem;
            }
            
            .parts-table th, 
            .parts-table td {
                padding: 10px;
                font-size: 14px;
            }
            
            .buy-btn {
                padding: 6px 10px;
                font-size: 12px;
            }
        }
        
    </style>
</head>
<body>
    <!-- Enhanced Header -->
    <?php include_once ('header.php'); ?>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Genuine TVS Spare Parts</h1>
            <p>Find the right parts for your TVS vehicle with our comprehensive parts catalog</p>
        </div>
    </section>

    <!-- Category Filter Buttons -->
    <section class="category-filter">
        <div class="container">
            <div class="category-buttons">
                <button class="category-btn btn-all active" data-category="all">
                    <i class="fas fa-boxes"></i> All Parts
                </button>
                <button class="category-btn btn-motorcycle" data-category="motorcycle">
                    <i class="fas fa-motorcycle"></i> Motorcycle
                </button>
                <button class="category-btn btn-scooter" data-category="scooter">
                    <i class="fas fa-scooter"></i> Scooter
                </button>
                <button class="category-btn btn-moped" data-category="moped">
                    <i class="fas fa-bicycle"></i> Moped
                </button>
            </div>
        </div>
    </section>

    <!-- Search Section -->
    <section class="search-section">
        <div class="container">
            <div class="search-box">
                <input type="text" id="partsSearch" class="search-input" placeholder="Search by part number or description...">
                <button class="search-btn">Search</button>
            </div>
        </div>
    </section>

    <!-- Parts Table -->
    <section class="container">
        <div class="parts-table-container">
            <table class="parts-table">
                <thead>
                    <tr>
                        <th>PART NO</th>
                        <th>PART DESCRIPTION</th>
                        <th>CATEGORY</th>
                        <th>MRP (₹)</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody id="partsTableBody">
                    <!-- Loading indicator -->
                    <tr id="loadingRow">
                        <td colspan="5" class="loading-spinner">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <span class="ms-2">Loading parts data...</span>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div id="noResults" class="no-results" style="display: none;">
                <i class="fas fa-search fa-3x mb-3"></i>
                <h4>No parts found</h4>
                <p>Try different search terms or browse all parts</p>
            </div>
        </div>
    </section>

    <?php include_once ('footer.php'); ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Current filter state
        let currentCategory = 'all';
        let currentSearchTerm = '';
        let partsData = [];

        // Function to handle WhatsApp button click
        function handleWhatsAppClick(partNo, description, price) {
            // Create WhatsApp message
            const message = `Hello! I would like to purchase the following TVS spare part:\n\nPart No: ${partNo}\nDescription: ${description}\nPrice: ₹${price}\n\nPlease let me know about availability and payment details.`;
            
            // Encode message for URL
            const encodedMessage = encodeURIComponent(message);
            
            // Open WhatsApp with pre-filled message
            window.open(`https://wa.me/916383710401?text=${encodedMessage}`, '_blank');
        }

        // Function to populate the table with parts data
        function populatePartsTable(parts) {
            const tableBody = document.getElementById('partsTableBody');
            const noResults = document.getElementById('noResults');
            
            // Clear the table
            tableBody.innerHTML = '';
            
            if (parts.length === 0) {
                // Show no results message
                noResults.style.display = 'block';
                return;
            }
            
            // Hide no results message
            noResults.style.display = 'none';
            
            // Add parts to the table
            parts.forEach(part => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td><span class="part-number">${part.part_no}</span></td>
                    <td>${part.description}</td>
                    <td><span class="badge bg-${getCategoryBadgeClass(part.category)}">${part.category.toUpperCase()}</span></td>
                    <td><span class="part-price">₹${part.mrp}</span></td>
                    <td>
                        <button class="buy-btn" data-part="${part.part_no}" data-description="${part.description}" data-price="${part.mrp}">
                            <i class="fab fa-whatsapp"></i> Buy
                        </button>
                    </td>
                `;
                tableBody.appendChild(row);
            });
            
            // Add event listeners to all buy buttons using event delegation
            document.getElementById('partsTableBody').addEventListener('click', function(e) {
                if (e.target.classList.contains('buy-btn') || e.target.closest('.buy-btn')) {
                    const button = e.target.classList.contains('buy-btn') ? e.target : e.target.closest('.buy-btn');
                    const partNo = button.getAttribute('data-part');
                    const description = button.getAttribute('data-description');
                    const price = button.getAttribute('data-price');
                    
                    handleWhatsAppClick(partNo, description, price);
                }
            });
        }

        // Function to get badge class based on category
        function getCategoryBadgeClass(category) {
            switch(category) {
                case 'motorcycle': return 'primary';
                case 'scooter': return 'success';
                case 'moped': return 'warning';
                default: return 'secondary';
            }
        }

        // Function to filter parts based on category and search term
        function filterParts() {
            let filteredParts = partsData;
            
            // Apply category filter
            if (currentCategory !== 'all') {
                filteredParts = filteredParts.filter(part => part.category === currentCategory);
            }
            
            // Apply search filter
            if (currentSearchTerm.trim() !== '') {
                filteredParts = filteredParts.filter(part => 
                    part.part_no.toLowerCase().includes(currentSearchTerm) || 
                    part.description.toLowerCase().includes(currentSearchTerm)
                );
            }
            
            // Update the table with filtered results
            populatePartsTable(filteredParts);
        }

        // Function to search parts
        function searchParts() {
            currentSearchTerm = document.getElementById('partsSearch').value.toLowerCase();
            filterParts();
        }

        // Function to handle category filter
        function filterByCategory(category) {
            currentCategory = category;
            
            // Update active button state
            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            document.querySelector(`.category-btn[data-category="${category}"]`).classList.add('active');
            
            filterParts();
        }

        // Function to fetch parts data from the server
        function fetchPartsData() {
            fetch('fetch_parts.php')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    partsData = data;
                    // Hide loading indicator
                    document.getElementById('loadingRow').style.display = 'none';
                    // Populate the table with all parts initially
                    populatePartsTable(partsData);
                })
                .catch(error => {
                    console.error('Error fetching parts data:', error);
                    document.getElementById('loadingRow').innerHTML = `
                        <td colspan="5" class="text-center text-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Error loading parts data. Please try again later.
                        </td>
                    `;
                });
        }

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            // Fetch parts data from the database
            fetchPartsData();
            
            // Add event listener to search input
            document.getElementById('partsSearch').addEventListener('input', searchParts);
            document.querySelector('.search-btn').addEventListener('click', searchParts);
            
            // Add event listeners to category buttons
            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    filterByCategory(this.getAttribute('data-category'));
                });
            });
        });
    </script>
</body>
</html>