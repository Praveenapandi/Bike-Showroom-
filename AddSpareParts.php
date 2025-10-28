<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: Admin_login.php");
    exit();
}

// Logout functionality
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: Admin_login.php");
    exit();
}
?>
<?php
include "Connectiondb.php";

// Initialize variables
$error = '';
$success = '';

// Add Spare Part
if (isset($_POST['add'])) {
    $part_no = trim($_POST['part_no']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $mrp = floatval($_POST['mrp']);
    
    // Validate inputs
    if (empty($part_no) || empty($description) || empty($category) || $mrp <= 0) {
        $error = "Please fill in all required fields with valid data.";
    } else {
        // Use prepared statement to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO spare_parts (part_no, description, category, mrp, created_at, updated_at) VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)");
        $stmt->bind_param("sssd", $part_no, $description, $category, $mrp);
        
        if ($stmt->execute()) {
            $success = "Spare part added successfully!";
            header("Location: ".$_SERVER['PHP_SELF']."?success=".urlencode($success));
            exit();
        } else {
            $error = "Error adding spare part: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Update Spare Part
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $part_no = trim($_POST['part_no']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $mrp = floatval($_POST['mrp']);
    
    // Validate inputs
    if (empty($part_no) || empty($description) || empty($category) || $mrp <= 0) {
        $error = "Please fill in all required fields with valid data.";
    } else {
        $stmt = $conn->prepare("UPDATE spare_parts SET part_no=?, description=?, category=?, mrp=?, updated_at=CURRENT_TIMESTAMP WHERE id=?");
        $stmt->bind_param("sssdi", $part_no, $description, $category, $mrp, $id);
        
        if ($stmt->execute()) {
            $success = "Spare part updated successfully!";
            header("Location: ".$_SERVER['PHP_SELF']."?success=".urlencode($success));
            exit();
        } else {
            $error = "Error updating spare part: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Delete Spare Part
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    $stmt = $conn->prepare("DELETE FROM spare_parts WHERE id=?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $success = "Spare part deleted successfully!";
        header("Location: ".$_SERVER['PHP_SELF']."?success=".urlencode($success));
        exit();
    } else {
        $error = "Error deleting spare part: " . $stmt->error;
    }
    $stmt->close();
}

// Get spare part data for editing
$edit_part = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM spare_parts WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_part = $result->fetch_assoc();
    $stmt->close();
}

// Check for success message from redirect
if (isset($_GET['success'])) {
    $success = $_GET['success'];
}

// Pagination
$limit = 9; 
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($page < 1) $page = 1;
$start = ($page - 1) * $limit;

// Filter by category
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$where_clause = $category_filter ? "WHERE category = ?" : "";

// Get total count
if ($category_filter) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM spare_parts WHERE category = ?");
    $stmt->bind_param("s", $category_filter);
    $stmt->execute();
    $totalResult = $stmt->get_result();
    $total = $totalResult->fetch_assoc()['total'];
    $stmt->close();
} else {
    $totalResult = $conn->query("SELECT COUNT(*) AS total FROM spare_parts");
    $total = $totalResult->fetch_assoc()['total'];
}

$pages = ceil($total / $limit);

// Adjust page if out of bounds
if ($page > $pages && $pages > 0) {
    $page = $pages;
    $start = ($page - 1) * $limit;
}

// Get spare parts for current page
if ($category_filter) {
    $stmt = $conn->prepare("SELECT * FROM spare_parts WHERE category = ? ORDER BY id DESC LIMIT ?, ?");
    $stmt->bind_param("sii", $category_filter, $start, $limit);
} else {
    $stmt = $conn->prepare("SELECT * FROM spare_parts ORDER BY id DESC LIMIT ?, ?");
    $stmt->bind_param("ii", $start, $limit);
}
$stmt->execute();
$result = $stmt->get_result();
$spare_parts = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spare Parts Management Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
         :root {
            --primary: #2c3e50;
            --secondary: #34495e;
            --accent: #3498db;
            --light: #ecf0f1;
            --success: #2ecc71;
            --danger: #e74c3c;
            --warning: #f39c12;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            background-color: var(--primary);
            color: white;
            height: 100vh;
            position: fixed;
            padding-top: 20px;
            width: 250px;
        }
        
        .sidebar a {
            color: #bdc3c7;
            padding: 15px 20px;
            text-decoration: none;
            display: block;
            transition: all 0.3s;
        }
        
        .sidebar a:hover, .sidebar a.active {
            color: white;
            background-color: var(--secondary);
        }
        
        .sidebar a i {
            margin-right: 10px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-actions {
            padding: 15px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
        }
        
        .btn-primary {
            background-color: var(--accent);
            border: none;
        }
        
        .btn-success {
            background-color: var(--success);
            border: none;
        }
        
        .btn-danger {
            background-color: var(--danger);
            border: none;
        }
        
        .btn-warning {
            background-color: var(--warning);
            border: none;
        }
        
        .stats-card {
            text-align: center;
            padding: 20px;
        }
        
        .stats-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary);
        }
        
        .pagination .page-item.active .page-link {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .form-container {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .section-title {
            border-bottom: 2px solid var(--primary);
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: var(--primary);
        }
        
        .part-code {
            background-color: var(--primary);
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .alert-fixed {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
            min-width: 300px;
        }

        .category-badge {
            font-size: 0.75rem;
            padding: 4px 10px;
        }

        .category-motorcycle {
            background-color: #e74c3c;
        }

        .category-scooter {
            background-color: #3498db;
        }

        .category-moped {
            background-color: #2ecc71;
        }

        .part-card-body {
            min-height: 180px;
        }

        .price-tag {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--success);
        }

        .logout-btn {
            background-color: var(--danger);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .logout-btn:hover {
            background-color: #c0392b;
            color: white;
        }

        .admin-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 15px 0;
            margin-bottom: 20px;
            border-radius: 10px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background-color: var(--accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
    </style>
</head>
<body>

<!-- Success/Error Messages -->
<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show alert-fixed" role="alert">
        <i class="fas fa-check-circle me-2"></i> <?php echo htmlspecialchars($success); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show alert-fixed" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($error); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar d-none d-md-block">
            <h3 class="text-center mb-4">MotoAdmin</h3>

            <!-- Category Dropdown -->
            <div class="dropdown">
                <a class="d-flex align-items-center justify-content-between dropdown-toggle" 
                   href="#" id="categoryMenu" data-bs-toggle="dropdown" aria-expanded="false">
                    <span><i class="fas fa-list me-2"></i> Category</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="categoryMenu">
                    <li><a class="dropdown-item" href="AddMotorCycle.php"><i class="fas fa-motorcycle me-2"></i> Motorcycle</a></li>
                    <li><a class="dropdown-item" href="AddScooters.php"><i class="fas fa-biking me-2"></i> Scooters</a></li>
                    <li><a class="dropdown-item" href="AddMoped.php"><i class="fas fa-bicycle me-2"></i> Moped</a></li>
                </ul>
            </div>

            <!-- Products Dropdown -->
            <div class="dropdown mt-2">
                <a class="d-flex align-items-center justify-content-between dropdown-toggle" 
                   href="#" id="productMenu" data-bs-toggle="dropdown" aria-expanded="false">
                    <span><i class="fas fa-boxes me-2"></i> Products</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="productMenu">
                    <li><a class="dropdown-item" href="motor_product.php"><i class="fas fa-cogs me-2"></i> Motor Products</a></li>
                    <li><a class="dropdown-item" href="scooter_product.php"><i class="fas fa-tools me-2"></i> Scooter Products</a></li>
                    <li><a class="dropdown-item" href="Moped_product.php"><i class="fas fa-cog me-2"></i> Moped Products</a></li>
                </ul>
            </div>

            <a href="AddSpareParts.php" class=""><i class="fas fa-wrench"></i> Spare Parts</a>
            
            <!-- Logout Button in Sidebar -->
            <div class="mt-auto p-3">
                <a href="?logout=true" class="logout-btn d-block text-center" onclick="return confirm('Are you sure you want to logout?');">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 main-content">
            <!-- Admin Header with User Info -->
            <div class="admin-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0"><i class="fas fa-wrench me-2"></i> Spare Parts Management</h2>
                    <div class="user-info">
                        <div class="user-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <div class="fw-bold">Admin User</div>
                            <small>Administrator</small>
                        </div>
                        <!-- Mobile Logout Button -->
                        <a href="?logout=true" class="logout-btn d-md-none" onclick="return confirm('Are you sure you want to logout?');">
                            <i class="fas fa-sign-out-alt"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <span class="badge bg-primary"><?php echo $total; ?> Total Parts</span>
                    <span class="badge bg-danger ms-2"><?php echo getCountByCategory($conn, 'motorcycle'); ?> Motorcycle</span>
                    <span class="badge bg-primary ms-2"><?php echo getCountByCategory($conn, 'scooter'); ?> Scooter</span>
                    <span class="badge bg-success ms-2"><?php echo getCountByCategory($conn, 'moped'); ?> Moped</span>
                </div>
            </div>

            <!-- Add/Edit Form -->
            <div class="form-container">
                <h4 class="section-title"><?php echo isset($edit_part) ? 'Edit Spare Part' : 'Add New Spare Part'; ?></h4>
                <form method="post">
                    <?php if (isset($edit_part)): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_part['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Part Number <span class="text-danger">*</span></label>
                                <input type="text" name="part_no" class="form-control" 
                                    value="<?php echo isset($edit_part) ? htmlspecialchars($edit_part['part_no']) : ''; ?>" required
                                    placeholder="e.g., BP-12345">
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="mb-3">
                                <label class="form-label">Description <span class="text-danger">*</span></label>
                                <input type="text" name="description" class="form-control" 
                                    value="<?php echo isset($edit_part) ? htmlspecialchars($edit_part['description']) : ''; ?>" required
                                    placeholder="Part description">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select name="category" class="form-control" required>
                                    <option value="">Select...</option>
                                    <option value="motorcycle" <?php echo (isset($edit_part) && $edit_part['category'] == 'motorcycle') ? 'selected' : ''; ?>>Motorcycle</option>
                                    <option value="scooter" <?php echo (isset($edit_part) && $edit_part['category'] == 'scooter') ? 'selected' : ''; ?>>Scooter</option>
                                    <option value="moped" <?php echo (isset($edit_part) && $edit_part['category'] == 'moped') ? 'selected' : ''; ?>>Moped</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label class="form-label">MRP (₹) <span class="text-danger">*</span></label>
                                <input type="number" name="mrp" class="form-control" step="0.01" min="0"
                                    value="<?php echo isset($edit_part) ? htmlspecialchars($edit_part['mrp']) : ''; ?>" required
                                    placeholder="0.00">
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <?php if (isset($edit_part)): ?>
                            <button type="submit" name="update" class="btn btn-primary me-2"><i class="fas fa-save me-1"></i> Update</button>
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-secondary"><i class="fas fa-times me-1"></i> Cancel</a>
                        <?php else: ?>
                            <button type="submit" name="add" class="btn btn-success"><i class="fas fa-plus me-1"></i> Add Spare Part</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Filter by Category -->
            <div class="form-container">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="section-title mb-0">Manage Spare Parts</h4>
                    <div>
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-sm btn-outline-secondary <?php echo empty($category_filter) ? 'active' : ''; ?>">All</a>
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?category=motorcycle" class="btn btn-sm btn-outline-danger <?php echo $category_filter == 'motorcycle' ? 'active' : ''; ?>">Motorcycle</a>
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?category=scooter" class="btn btn-sm btn-outline-primary <?php echo $category_filter == 'scooter' ? 'active' : ''; ?>">Scooter</a>
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?category=moped" class="btn btn-sm btn-outline-success <?php echo $category_filter == 'moped' ? 'active' : ''; ?>">Moped</a>
                    </div>
                </div>
                
                <?php if (count($spare_parts) > 0): ?>
                    <div class="row">
                        <?php foreach ($spare_parts as $part): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body part-card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <span class="part-code"><?php echo htmlspecialchars($part['part_no']); ?></span>
                                            <span class="badge category-badge category-<?php echo htmlspecialchars($part['category']); ?>">
                                                <?php echo ucfirst($part['category']); ?>
                                            </span>
                                        </div>
                                        <h5 class="card-title"><?php echo htmlspecialchars($part['description']); ?></h5>
                                        <div class="mt-3">
                                            <div class="price-tag">₹<?php echo number_format($part['mrp'], 2); ?></div>
                                            <small class="text-muted">MRP</small>
                                        </div>
                                    </div>
                                    <div class="card-actions">
                                        <a href="?edit=<?php echo $part['id']; ?><?php echo $category_filter ? '&category='.$category_filter : ''; ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </a>
                                        <a href="?delete=<?php echo $part['id']; ?><?php echo $category_filter ? '&category='.$category_filter : ''; ?>" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Are you sure you want to delete this spare part?');">
                                            <i class="fas fa-trash me-1"></i> Delete
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i> No spare parts found. Add your first spare part above.
                    </div>
                <?php endif; ?>

                <!-- Pagination -->
                <?php if ($pages > 1): ?>
                    <nav class="d-flex justify-content-center mt-4">
                        <ul class="pagination">
                            <li class="page-item <?php if($page == 1) echo 'disabled'; ?>">
                                <a class="page-link" href="?page=<?php echo $page-1; ?><?php echo $category_filter ? '&category='.$category_filter : ''; ?>">Previous</a>
                            </li>
                            
                            <?php for ($i = 1; $i <= $pages; $i++): ?>
                                <li class="page-item <?php if($page == $i) echo 'active'; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?><?php echo $category_filter ? '&category='.$category_filter : ''; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                            
                            <li class="page-item <?php if($page == $pages) echo 'disabled'; ?>">
                                <a class="page-link" href="?page=<?php echo $page+1; ?><?php echo $category_filter ? '&category='.$category_filter : ''; ?>">Next</a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Auto-dismiss alerts after 5 seconds
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
</script>
</body>
</html>

<?php
// Helper function to get count by category
function getCountByCategory($conn, $category) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS count FROM spare_parts WHERE category = ?");
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->fetch_assoc()['count'];
    $stmt->close();
    return $count;
}
?>