<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: Admin_login.php");
    exit();
}
?>
<?php
include "Connectiondb.php";

// Initialize variables
$error = '';
$success = '';

// Add Moped
if (isset($_POST['add'])) {
    $name = trim($_POST['moped_name']);
    $code = trim($_POST['moped_code']);
    $headline = trim($_POST['moped_headline']);
    $status = intval($_POST['status']);
    
    // Validate inputs
    if (empty($name) || empty($code) || empty($headline)) {
        $error = "Please fill in all required fields.";
    } else {
        // Handle image upload
        $image = '';
        if (!empty($_FILES['moped_img']['name'])) {
            $image = $_FILES['moped_img']['name'];
            $tmp_name = $_FILES['moped_img']['tmp_name'];
            $upload_dir = "image/";
            
            // Create directory if it doesn't exist
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            // Validate image file
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            $file_extension = strtolower(pathinfo($image, PATHINFO_EXTENSION));
            
            if (in_array($file_extension, $allowed_types)) {
                move_uploaded_file($tmp_name, $upload_dir . $image);
            } else {
                $error = "Invalid image format. Please upload JPG, JPEG, PNG, or GIF files.";
            }
        }
        
        if (empty($error)) {
            // Use prepared statement to prevent SQL injection
            $stmt = $conn->prepare("INSERT INTO moped (moped_name, moped_code, moped_headline, moped_img, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssi", $name, $code, $headline, $image, $status);
            
            if ($stmt->execute()) {
                $success = "Moped added successfully!";
                header("Location: ".$_SERVER['PHP_SELF']."?success=".urlencode($success));
                exit();
            } else {
                $error = "Error adding moped: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

// Update Moped
if (isset($_POST['update'])) {
    $id = intval($_POST['moped_id']); // Fixed: removed extra space
    $name = trim($_POST['moped_name']);
    $code = trim($_POST['moped_code']);
    $headline = trim($_POST['moped_headline']);
    $status = intval($_POST['status']);
    
    // Validate inputs
    if (empty($name) || empty($code) || empty($headline)) {
        $error = "Please fill in all required fields.";
    } else {
        // Handle image upload if a new image is provided
        $image_update = "";
        $image = "";
        if (!empty($_FILES['moped_img']['name'])) {
            $image = $_FILES['moped_img']['name'];
            $tmp_name = $_FILES['moped_img']['tmp_name'];
            $upload_dir = "image/";
            
            // Validate image file
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            $file_extension = strtolower(pathinfo($image, PATHINFO_EXTENSION));
            
            if (in_array($file_extension, $allowed_types)) {
                move_uploaded_file($tmp_name, $upload_dir . $image);
                $image_update = ", moped_img = ?";
            } else {
                $error = "Invalid image format. Please upload JPG, JPEG, PNG, or GIF files.";
            }
        }
        
        if (empty($error)) {
            if (!empty($image_update)) {
                // Update with new image
                $stmt = $conn->prepare("UPDATE moped SET moped_name=?, moped_code=?, moped_headline=?, status=? $image_update WHERE moped_id=?");
                $stmt->bind_param("sssisi", $name, $code, $headline, $status, $image, $id);
            } else {
                // Update without changing image
                $stmt = $conn->prepare("UPDATE moped SET moped_name=?, moped_code=?, moped_headline=?, status=? WHERE moped_id=?");
                $stmt->bind_param("sssii", $name, $code, $headline, $status, $id);
            }
            
            if ($stmt->execute()) {
                $success = "Moped updated successfully!";
                header("Location: ".$_SERVER['PHP_SELF']."?success=".urlencode($success));
                exit();
            } else {
                $error = "Error updating moped: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

// Delete Moped (soft delete by setting status to 0)
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    $stmt = $conn->prepare("UPDATE moped SET status=0 WHERE moped_id=?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $success = "Moped deleted successfully!";
        header("Location: ".$_SERVER['PHP_SELF']."?success=".urlencode($success));
        exit();
    } else {
        $error = "Error deleting moped: " . $stmt->error;
    }
    $stmt->close();
}

// Get moped data for editing
$edit_moped = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM moped WHERE moped_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_moped = $result->fetch_assoc();
    $stmt->close();
}

// Check for success message from redirect
if (isset($_GET['success'])) {
    $success = $_GET['success'];
}

// Pagination
$limit = 6; 
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($page < 1) $page = 1;
$start = ($page - 1) * $limit;

// Get total count
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM moped WHERE status=1");
$total = $totalResult->fetch_assoc()['total'];
$pages = ceil($total / $limit);

// Adjust page if out of bounds
if ($page > $pages && $pages > 0) {
    $page = $pages;
    $start = ($page - 1) * $limit;
}

// Get mopeds for current page
$stmt = $conn->prepare("SELECT * FROM moped WHERE status=1 ORDER BY moped_id DESC LIMIT ?, ?");
$stmt->bind_param("ii", $start, $limit);
$stmt->execute();
$result = $stmt->get_result();
$mopeds = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moped Management Dashboard</title>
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
        
        .card-img-top {
            height: 350px;
            object-fit: cover;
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
        
        .moped-code {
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

</div>

        <!-- Main Content -->
        <div class="col-md-10 main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Moped Management</h2>
                <div>
                    <span class="badge bg-primary"><?php echo $total; ?> Active Mopeds</span>
                </div>
            </div>

            

            <!-- Add/Edit Form -->
            <div class="form-container">
                <h4 class="section-title"><?php echo isset($edit_moped) ? 'Edit Moped' : 'Add New Moped'; ?></h4>
                <form method="post" enctype="multipart/form-data">
                    <?php if (isset($edit_moped)): ?>
                        <input type="hidden" name="moped_id" value="<?php echo $edit_moped['moped_id']; ?>"> <!-- Fixed: removed extra space -->
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Moped Code <span class="text-danger">*</span></label>
                                <input type="text" name="moped_code" class="form-control" 
                                    value="<?php echo isset($edit_moped) ? htmlspecialchars($edit_moped['moped_code']) : ''; ?>" required
                                    placeholder="e.g., TVSXL100, HONDADIO">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Moped Name <span class="text-danger">*</span></label>
                                <input type="text" name="moped_name" class="form-control" 
                                    value="<?php echo isset($edit_moped) ? htmlspecialchars($edit_moped['moped_name']) : ''; ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Headline <span class="text-danger">*</span></label>
                                <input type="text" name="moped_headline" class="form-control" 
                                    value="<?php echo isset($edit_moped) ? htmlspecialchars($edit_moped['moped_headline']) : ''; ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Image <?php echo !isset($edit_moped) ? '<span class="text-danger">*</span>' : ''; ?></label>
                                <input type="file" name="moped_img" class="form-control" accept="image/*" <?php echo !isset($edit_moped) ? 'required' : ''; ?>>
                                <?php if (isset($edit_moped) && !empty($edit_moped['moped_img'])): ?>
                                    <div class="mt-2">
                                        <small class="text-muted">Current image: <?php echo htmlspecialchars($edit_moped['moped_img']); ?></small>
                                        <br>
                                        <img src="image/<?php echo htmlspecialchars($edit_moped['moped_img']); ?>" alt="Current image" class="img-thumbnail mt-1" style="max-height: 100px;">
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-control">
                                    <option value="1" <?php echo (isset($edit_moped) && $edit_moped['status'] == 1) ? 'selected' : ''; ?>>Active</option>
                                    <option value="0" <?php echo (isset($edit_moped) && $edit_moped['status'] == 0) ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <?php if (isset($edit_moped)): ?>
                            <button type="submit" name="update" class="btn btn-primary me-2"><i class="fas fa-save me-1"></i> Update</button>
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-secondary"><i class="fas fa-times me-1"></i> Cancel</a>
                        <?php else: ?>
                            <button type="submit" name="add" class="btn btn-success"><i class="fas fa-plus me-1"></i> Add Moped</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Mopeds Grid -->
            <div class="form-container">
                <h4 class="section-title">Manage Mopeds</h4>
                
                <?php if (count($mopeds) > 0): ?>
                    <div class="row">
                        <?php foreach ($mopeds as $moped): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100">
                                    <?php if (!empty($moped['moped_img'])): ?>
                                        <img src="image/<?php echo htmlspecialchars($moped['moped_img']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($moped['moped_name']); ?>">
                                    <?php else: ?>
                                        <div class="card-img-top d-flex align-items-center justify-content-center bg-light">
                                            <i class="fas fa-motorcycle fa-5x text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <span class="moped-code"><?php echo htmlspecialchars($moped['moped_code']); ?></span>
                                            <span class="badge bg-<?php echo $moped['status'] == 1 ? 'success' : 'secondary'; ?>">
                                                <?php echo $moped['status'] == 1 ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </div>
                                        <h5 class="card-title"><?php echo htmlspecialchars($moped['moped_name']); ?></h5>
                                        <p class="card-text"><?php echo htmlspecialchars($moped['moped_headline']); ?></p>
                                    </div>
                                    <div class="card-actions">
                                        <a href="?edit=<?php echo $moped['moped_id']; ?>" class="btn btn-sm btn-warning"> <!-- Fixed: removed extra space -->
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </a>
                                       <a href="?delete=<?php echo $moped['moped_id']; ?>" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Are you sure you want to delete this mopsof')>">
                                        <i class="fas fa-trash me-1"></i> Delete
                                    </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i> No mopeds found. Add your first moped above.
                    </div>
                <?php endif; ?>

                <!-- Pagination -->
                <?php if ($pages > 1): ?>
                    <nav class="d-flex justify-content-center mt-4">
                        <ul class="pagination">
                            <li class="page-item <?php if($page == 1) echo 'disabled'; ?>">
                                <a class="page-link" href="?page=<?php echo $page-1; ?>">Previous</a>
                            </li>
                            
                            <?php for ($i = 1; $i <= $pages; $i++): ?>
                                <li class="page-item <?php if($page == $i) echo 'active'; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                            
                            <li class="page-item <?php if($page == $pages) echo 'disabled'; ?>">
                                <a class="page-link" href="?page=<?php echo $page+1; ?>">Next</a>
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