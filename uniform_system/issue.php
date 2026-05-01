<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if(isset($_POST['issue'])) {
    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $uniform_type = mysqli_real_escape_string($conn, $_POST['type']);
    $size = mysqli_real_escape_string($conn, $_POST['size']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $date_issued = mysqli_real_escape_string($conn, $_POST['date_issued']);
    
    $check_student = mysqli_query($conn, "SELECT * FROM students WHERE student_id = '$student_id'");
    if(mysqli_num_rows($check_student) == 0) {
        $insert_student = mysqli_query($conn, "INSERT INTO students (name, student_id) VALUES ('$student_name', '$student_id')");
        if(!$insert_student) {
            $error = "Error adding student: " . mysqli_error($conn);
        }
    }
    
    $uniform_query = mysqli_query($conn, "SELECT id, quantity FROM uniforms 
                                         WHERE LOWER(type) = LOWER('$uniform_type') AND LOWER(size) = LOWER('$size')");
    $uniform = mysqli_fetch_assoc($uniform_query);
    
    if(!$uniform) {
        $error = "This uniform type and size is not available in inventory!";
    } elseif($uniform['quantity'] < $quantity) {
        $error = "Not enough stock available! Only {$uniform['quantity']} items left.";
    } else {
        $new_quantity = $uniform['quantity'] - $quantity;
        $update = mysqli_query($conn, "UPDATE uniforms SET quantity = $new_quantity WHERE id = {$uniform['id']}");
        
        if($update) {
            $insert_issue = mysqli_query($conn, "INSERT INTO issuance (student_id, uniform_id, quantity, date_issued) 
                                                VALUES ('$student_id', {$uniform['id']}, $quantity, '$date_issued')");
            
            if($insert_issue) {
                $success = "Uniform issued successfully!";
                $_POST = array();
            } else {
                $error = "Error saving record: " . mysqli_error($conn);
            }
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
$types_result = mysqli_query($conn, "SELECT DISTINCT type FROM uniforms ORDER BY type");
$types = array();
while($t = mysqli_fetch_assoc($types_result)) {
    $types[] = $t['type'];
}

$sizes = array("XS", "S", "M", "L", "XL", "XXL", "XXXL");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Uniform - Uniform Inventory System</title>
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
                <li>
                    <a href="add-item.php">
                        <i class="fas fa-plus-square"></i>
                        <span>Add Item</span>
                    </a>
                </li>
                <li class="active">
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
                <h2>Issue Uniform</h2>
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
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="form-title">
                        <h3>Uniform Issuance Form</h3>
                        <p>Record the distribution of uniforms to a student</p>
                    </div>
                </div>

                <?php if(isset($error)) { ?>
                    <div class="alert error"><?php echo $error; ?></div>
                <?php } ?>
                <?php if(isset($success)) { ?>
                    <div class="alert success"><?php echo $success; ?></div>
                <?php } ?>

                <form method="POST" action="" id="issueForm">
                    <div class="form-row">
                        <div class="form-group half">
                            <label>Student Name <span class="required">*</span></label>
                            <input type="text" name="student_name" class="form-input" 
                                   placeholder="Full name" required
                                   value="<?php echo isset($_POST['student_name']) ? $_POST['student_name'] : ''; ?>">
                        </div>

                        <div class="form-group half">
                            <label>Student ID <span class="required">*</span></label>
                            <input type="text" name="student_id" class="form-input" 
                                   placeholder="e.g., 24001500700" required
                                   value="<?php echo isset($_POST['student_id']) ? $_POST['student_id'] : ''; ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Uniform Type <span class="required">*</span></label>
                        <select name="type" class="form-select" id="uniformType" required onchange="updateSizes()">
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
                            <select name="size" class="form-select" id="sizeSelect" required>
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
                                   placeholder="e.g., 2" min="1" required
                                   value="<?php echo isset($_POST['quantity']) ? $_POST['quantity'] : ''; ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Date Issued <span class="required">*</span></label>
                        <input type="date" name="date_issued" class="form-input" required
                               value="<?php echo isset($_POST['date_issued']) ? $_POST['date_issued'] : date('Y-m-d'); ?>">
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn-cancel" onclick="clearForm()">Clear Form</button>
                        <button type="submit" name="issue" class="btn-save">
                            <i class="fas fa-paper-plane"></i> Issue Uniform
                        </button>
                    </div>
                </form>
            </div>

            <div class="info-section">
                <h4><i class="fas fa-info-circle"></i> Issuance Guidelines</h4>
                <p>• All fields marked with <span class="required">*</span> are required</p>
                <p>• Student information will be saved automatically if not found</p>
                <p>• Inventory will be automatically updated after successful issuance</p>
                <p>• System will check stock availability before processing</p>
            </div>
        </div>
    </div>

    <script>
        function clearForm() {
            document.getElementById('issueForm').reset();
        }

        function updateSizes() {
            const type = document.getElementById('uniformType').value;
        }
    </script>
</body>
</html>