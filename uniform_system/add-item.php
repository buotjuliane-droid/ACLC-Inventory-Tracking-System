<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if(isset($_POST['save'])) {
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $size = mysqli_real_escape_string($conn, $_POST['size']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);
    
    $check = mysqli_query($conn, "SELECT * FROM uniforms WHERE type = '$type' AND size = '$size'");
    
    if(mysqli_num_rows($check) > 0) {
        $error = "This uniform type and size already exists in inventory!";
    } else {
        $query = mysqli_query($conn, "INSERT INTO uniforms (type, size, quantity, notes, date_added) 
                                      VALUES ('$type', '$size', '$quantity', '$notes', NOW())");
        
        if($query) {
            $success = "Uniform record added successfully!";
            $_POST = array();
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}

$types = array(
    "School Uniform",
    "PE Uniform"
);

$sizes = array("XS", "S", "M", "L", "XL", "XXL", "XXXL");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Uniform - Uniform Inventory System</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
.user-avatar {
    width: 45px !important;
    height: 45px !important;
    border-radius: 50% !important;
    overflow: hidden !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

.user-avatar img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    border-radius: 50% !important;
}

.profile-avatar {
    width: 120px !important;
    height: 120px !important;
    border-radius: 50% !important;
    overflow: hidden !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

.profile-avatar img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    border-radius: 50% !important;
}
</style>
</head>
<body>
    <div class="wrapper">
        <div class="sidebar">
            <div class="sidebar-header">
                <img src="ama-logo.png" alt="AMA Logo" class="logo">
                <h3>AMA Computer Learning Center</h3>
                <p>Northbay Campus</p>
            </div>
            
            <ul class="sidebar-menu">
                <li>
                    <a href="dashboard.php">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="inventory.php">
                        <i class="fas fa-list"></i>
                        <span>Inventory List</span>
                    </a>
                </li>
                <li class="active">
                    <a href="add-item.php">
                        <i class="fas fa-plus-square"></i>
                        <span>Add Item</span>
                    </a>
                </li>
                <li>
                    <a href="issue.php">
                        <i class="fas fa-file-alt"></i>
                        <span>Issue Uniform</span>
                    </a>
                </li>
                <li>
                    <a href="reports.php">
                        <i class="fas fa-chart-bar"></i>
                        <span>Reports</span>
                    </a>
                </li>
                <li>
                    <a href="settings.php">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>
                </li>
                <li class="logout">
                    <a href="logout.php">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h2>Add New Uniform</h2>
                <div class="user-info">
    <div class="user-avatar">
        <?php 
        $photo_path = "uploads/admin_photo.png";
        if(file_exists($photo_path)) { ?>
            <img src="<?php echo $photo_path; ?>?v=<?php echo time(); ?>" alt="Admin">
        <?php } else { ?>
            <i class="fas fa-user"></i>
        <?php } ?>
    </div>
    <span>
        <?php 
        $fullname = $_SESSION['fullname'] ?? $user['fullname'] ?? 'User';
        
        $name_parts = explode(" ", $fullname);
        echo $name_parts[0]; 
        ?>
    </span>
</div>
            </div>

            <div class="form-card">
                <div class="form-header">
                    <div class="form-icon">
                        <i class="fas fa-plus-square"></i>
                    </div>
                    <div class="form-title">
                        <h3>Uniform Information</h3>
                        <p>Fill in the details to add a new uniform record</p>
                    </div>
                </div>

                <?php if(isset($error)) { ?>
                    <div class="alert error"><?php echo $error; ?></div>
                <?php } ?>
                <?php if(isset($success)) { ?>
                    <div class="alert success"><?php echo $success; ?></div>
                <?php } ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label>Uniform Type <span class="required">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="">Select uniform type...</option>
                            <?php foreach($types as $t) { ?>
                                <option value="<?php echo $t; ?>" <?php echo (isset($_POST['type']) && $_POST['type'] == $t) ? 'selected' : ''; ?>>
                                    <?php echo $t; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group half">
                            <label>Size <span class="required">*</span></label>
                            <select name="size" class="form-select" required>
                                <option value="">Select size...</option>
                                <?php foreach($sizes as $s) { ?>
                                    <option value="<?php echo $s; ?>" <?php echo (isset($_POST['size']) && $_POST['size'] == $s) ? 'selected' : ''; ?>>
                                        <?php echo $s; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-group half">
                            <label>Quantity <span class="required">*</span></label>
                            <input type="number" name="quantity" class="form-input" 
                                   placeholder="e.g., 20" min="1" required
                                   value="<?php echo isset($_POST['quantity']) ? $_POST['quantity'] : ''; ?>">
                        </div>
                    </div>

                   
                    <div class="form-actions">
                        <a href="inventory.php" class="btn-cancel">Cancel</a>
                        <button type="submit" name="save" class="btn-save">
                            <i class="fas fa-save"></i> Save Record
                        </button>
                    </div>
                </form>
            </div>

            <div class="info-section">
                <h4><i class="fas fa-info-circle"></i> Adding Uniform Records</h4>
                <p>• All fields marked with <span class="required">*</span> are required</p>
                <p>• Uniform type and size combination must be unique</p>
                <p>• Quantity must be a positive number</p>
                <p>• Notes field is optional and can be used for additional information</p>
            </div>
        </div>
    </div>

    <script>
        const textarea = document.querySelector('.form-textarea');
        const charCount = document.getElementById('charCount');
        
        textarea.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });

        charCount.textContent = textarea.value.length;
    </script>
</body>
</html>