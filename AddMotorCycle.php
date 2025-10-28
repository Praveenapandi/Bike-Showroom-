<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: Admin_login.php");
    exit();
}
?>
<?php
include "Connectiondb.php";

// Add Motorcycle
if (isset($_POST['add'])) {
    $name      = $_POST['motor_name'];
    $code      = $_POST['motor_code'];
    $headline  = $_POST['motor_headline'];
    $status    = $_POST['status'];
    $image     = $_FILES['motor_img']['name'];
    $tmp_name  = $_FILES['motor_img']['tmp_name'];
    move_uploaded_file($tmp_name, "image/" . $image);

    // Remove motor_id from the INSERT statement since it's auto-increment
    $sql = "INSERT INTO motor_cycle (motor_name, motor_code, motor_headline, motor_img, status) 
            VALUES ('$name', '$code', '$headline', '$image', '$status')";
    $conn->query($sql);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Update Motorcycle
if (isset($_POST['update'])) {
    $id        = $_POST['motor_id'];
    $name      = $_POST['motor_name'];
    $code      = $_POST['motor_code'];
    $headline  = $_POST['motor_headline'];
    $status    = $_POST['status'];
    
    if (!empty($_FILES['motor_img']['name'])) {
        $image     = $_FILES['motor_img']['name'];
        $tmp_name  = $_FILES['motor_img']['tmp_name'];
        move_uploaded_file($tmp_name, "image/" . $image);
        $sql = "UPDATE motor_cycle SET motor_name='$name', motor_code='$code', motor_headline='$headline', 
                motor_img='$image', status='$status' WHERE motor_id=$id";
    } else {
        $sql = "UPDATE motor_cycle SET motor_name='$name', motor_code='$code', motor_headline='$headline', 
                status='$status' WHERE motor_id=$id";
    }
    
    $conn->query($sql);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Delete Motorcycle
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "UPDATE motor_cycle SET status=0 WHERE motor_id=$id";
    $conn->query($sql);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Get motorcycle data for editing
$edit_motor = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM motor_cycle WHERE motor_id=$id");
    $edit_motor = $result->fetch_assoc();
}

// Pagination
$limit = 6; 
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$result = $conn->query("SELECT * FROM motor_cycle WHERE status=1 ORDER BY motor_id DESC LIMIT $start, $limit");
$motors = $result->fetch_all(MYSQLI_ASSOC);

$totalResult = $conn->query("SELECT COUNT(*) AS total FROM motor_cycle WHERE status=1");
$total = $totalResult->fetch_assoc()['total'];
$pages = ceil($total / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Motorcycle Management Dashboard</title>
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
        
        .motor-code {
            background-color: var(--primary);
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: bold;
        }
    </style>
</head>
<body>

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
                <h2>Motorcycle Management</h2>
                <div>
                    <span class="badge bg-primary"><?php echo $total; ?> Active Motorcycles</span>
                </div>
            </div>

            

            <!-- Add/Edit Form -->
            <div class="form-container">
                <h4 class="section-title"><?php echo isset($edit_motor) ? 'Edit Motorcycle' : 'Add New Motorcycle'; ?></h4>
                <form method="post" enctype="multipart/form-data">
                    <?php if (isset($edit_motor)): ?>
                        <input type="hidden" name="motor_id" value="<?php echo $edit_motor['motor_id']; ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Motorcycle Code</label>
                                <input type="text" name="motor_code" class="form-control" 
                                    value="<?php echo isset($edit_motor) ? $edit_motor['motor_code'] : ''; ?>" required
                                    placeholder="e.g., RTR160, RR310">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Motorcycle Name</label>
                                <input type="text" name="motor_name" class="form-control" 
                                    value="<?php echo isset($edit_motor) ? $edit_motor['motor_name'] : ''; ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Headline</label>
                                <input type="text" name="motor_headline" class="form-control" 
                                    value="<?php echo isset($edit_motor) ? $edit_motor['motor_headline'] : ''; ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" name="motor_img" class="form-control" <?php echo !isset($edit_motor) ? 'required' : ''; ?>>
                                <?php if (isset($edit_motor)): ?>
                                    <small class="text-muted">Leave empty to keep current image</small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-control">
                                    <option value="1" <?php echo (isset($edit_motor) && $edit_motor['status'] == 1) ? 'selected' : ''; ?>>Active</option>
                                    <option value="0" <?php echo (isset($edit_motor) && $edit_motor['status'] == 0) ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <?php if (isset($edit_motor)): ?>
                            <button type="submit" name="update" class="btn btn-primary me-2"><i class="fas fa-save me-1"></i> Update</button>
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-secondary"><i class="fas fa-times me-1"></i> Cancel</a>
                        <?php else: ?>
                            <button type="submit" name="add" class="btn btn-success"><i class="fas fa-plus me-1"></i> Add Motorcycle</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Motorcycles Grid -->
            <div class="form-container">
                <h4 class="section-title">Manage Motorcycles</h4>
                
                <?php if (count($motors) > 0): ?>
                    <div class="row">
                        <?php foreach ($motors as $motor): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100">
                                    <img src="image/<?php echo $motor['motor_img']; ?>" class="card-img-top" alt="<?php echo $motor['motor_name']; ?>">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <span class="motor-code"><?php echo $motor['motor_code']; ?></span>
                                            <span class="badge bg-<?php echo $motor['status'] == 1 ? 'success' : 'secondary'; ?>">
                                                <?php echo $motor['status'] == 1 ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </div>
                                        <h5 class="card-title"><?php echo $motor['motor_name']; ?></h5>
                                        <p class="card-text"><?php echo $motor['motor_headline']; ?></p>
                                    </div>
                                    <div class="card-actions">
                                        <a href="?edit=<?php echo $motor['motor_id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </a>
                                        <a href="?delete=<?php echo $motor['motor_id']; ?>" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Are you sure you want to delete this motorcycle?')">
                                            <i class="fas fa-trash me-1"></i> Delete
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i> No motorcycles found. Add your first motorcycle above.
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
</body>
</html>