<?php
// sidebar.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
.sidebar-dropdown {
    background-color: var(--secondary);
    border: none;
    margin: 0;
    padding: 0;
}

.sidebar .dropdown-menu a {
    color: #bdc3c7;
    padding: 12px 20px;
    border-left: 3px solid transparent;
}

.sidebar .dropdown-menu a:hover {
    background-color: rgba(255,255,255,0.1);
    color: white;
    border-left: 3px solid var(--accent);
}

.sidebar .dropdown-toggle {
    cursor: pointer;
}

.sidebar .dropdown-toggle::after {
    float: right;
    margin-top: 8px;
}
</style>
</head>
<body>
    <div class="col-md-2 sidebar d-none d-md-block">
    <h3 class="text-center mb-4">MotoAdmin</h3>
    <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
    
    <!-- Category Dropdown -->
    <div class="dropdown">
        <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fas fa-list"></i> Category
        </a>
        <ul class="dropdown-menu sidebar-dropdown">
            <li>
                <a class="dropdown-item" href="motorcycles.php">
                    <i class="fas fa-motorcycle me-2"></i> Motorcycles
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="scooters.php">
                    <i class="fas fa-scooter me-2"></i> Scooters
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="mopeds.php">
                    <i class="fas fa-bicycle me-2"></i> Mopeds
                </a>
            </li>
        </ul>
    </div>
    
    <!-- Products Dropdown -->
    <div class="dropdown">
        <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fas fa-box"></i> Products
        </a>
        <ul class="dropdown-menu sidebar-dropdown">
            <li>
                <a class="dropdown-item" href="motor-products.php">
                    <i class="fas fa-cog me-2"></i> Motor Products
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="scooter-products.php">
                    <i class="fas fa-cogs me-2"></i> Scooter Products
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="moped-products.php">
                    <i class="fas fa-tools me-2"></i> Moped Products
                </a>
            </li>
        </ul>
    </div>
    
    <!-- Other menu items -->
    <a href="users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
        <i class="fas fa-users"></i> Users
    </a>
    <a href="analytics.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'analytics.php' ? 'active' : ''; ?>">
        <i class="fas fa-chart-bar"></i> Analytics
    </a>
    <a href="settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
        <i class="fas fa-cog"></i> Settings
    </a>
</div>
</body>
</html>


