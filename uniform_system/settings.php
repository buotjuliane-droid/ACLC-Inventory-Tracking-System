<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'profile';

$user_id = $_SESSION['user_id'];
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user = mysqli_fetch_assoc($user_query);

if(isset($_POST['save_profile'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    $update = mysqli_query($conn, "UPDATE users SET fullname = '$fullname', email = '$email' WHERE id = '$user_id'");
    
    if($update) {
        $success = "Profile updated successfully!";
        $_SESSION['fullname'] = $fullname;
        $user_query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
        $user = mysqli_fetch_assoc($user_query);
    } else {
        $error = "Something went wrong. Please try again.";
    }
}

if(isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if(!password_verify($current_password, $user['password'])) {
        $error = "Current password is incorrect!";
    } elseif($new_password != $confirm_password) {
        $error = "New passwords do not match!";
    } elseif(strlen($new_password) < 6) {
        $error = "Password must be at least 6 characters long!";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update = mysqli_query($conn, "UPDATE users SET password = '$hashed_password' WHERE id = '$user_id'");
        
        if($update) {
            $success = "Password changed successfully!";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Uniform Inventory System</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
.change-photo-link {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: #009efb;
    font-size: 18px;
    text-decoration: none;
    margin-bottom: 25px;
    transition: all 0.3s ease;
    font-weight: 500;
}

.change-photo-link i {
    font-size: 20px;
}

.change-photo-link:hover {
    color: #007bff;
    text-decoration: underline;
}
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
                <li class="active">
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
                <h2>Settings</h2>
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

            <!-- CHANGE PROFILE PHOTO LINK -->
            <a href="upload_photo.php" class="change-photo-link">
                <i class="fas fa-image"></i> Change Profile Photo
            </a>

            <div class="settings-tabs">
                <a href="?tab=profile" class="tab-btn <?php echo $tab == 'profile' ? 'active' : ''; ?>">
                    <i class="fas fa-user"></i> Profile
                </a>
                <a href="?tab=security" class="tab-btn <?php echo $tab == 'security' ? 'active' : ''; ?>">
                    <i class="fas fa-shield-alt"></i> Security
                </a>
                <a href="?tab=system" class="tab-btn <?php echo $tab == 'system' ? 'active' : ''; ?>">
                    <i class="fas fa-info-circle"></i> System Info
                </a>
            </div>

            <?php if(isset($success)) { ?>
                <div class="alert success"><?php echo $success; ?></div>
            <?php } ?>
            <?php if(isset($error)) { ?>
                <div class="alert error"><?php echo $error; ?></div>
            <?php } ?>

            <?php if($tab == 'profile') { ?>
                <div class="settings-card">
                    <div class="profile-header">
                        <div class="profile-avatar">
    <?php 
    $photo_path = "uploads/admin_photo.png";
    if(file_exists($photo_path)) { ?>
        <img src="<?php echo $photo_path; ?>?v=<?php echo time(); ?>" alt="Admin">
    <?php } else { ?>
        <i class="fas fa-user"></i>
    <?php } ?>
</div>
                        <div class="profile-info">
                            <h3><?php echo $user['fullname']; ?></h3>
                            <p>Admission Officer</p>
                            <span class="email"><?php echo $user['email'] ?? 'admin@ama-northbay.edu'; ?></span>
                        </div>
                    </div>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="fullname" class="form-input" 
                                   value="<?php echo $user['fullname']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" class="form-input" 
                                   value="<?php echo $user['email'] ?? ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Role</label>
                            <input type="text" class="form-input" value="Admission Officer" readonly>
                        </div>

                        <button type="submit" name="save_profile" class="btn-save">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </form>
                </div>

            <?php } elseif($tab == 'security') { ?>
                <div class="settings-card">
                    <h3 class="section-title">Change Password</h3>
                    <p class="section-desc">Update your password to keep your account secure</p>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" name="current_password" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" name="new_password" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label>Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-input" required>
                        </div>

                        <button type="submit" name="change_password" class="btn-save">
                            <i class="fas fa-key"></i> Change Password
                        </button>
                    </form>
                </div>

            <?php } else { ?>
                <div class="settings-card">
                    <h3 class="section-title">System Information</h3>
                    
                    <div class="info-grid">
                        <div class="info-item">
                            <label>System Name</label>
                            <p>School Uniform Inventory Tracking System</p>
                        </div>
                        <div class="info-item">
                            <label>Version</label>
                            <p>1.0.0</p>
                        </div>
                        <div class="info-item">
                            <label>School</label>
                            <p>AMA Computer Learning Center - Northbay</p>
                        </div>
                        <div class="info-item">
                            <label>Developed By</label>
                            <p>System Development Team</p>
                        </div>
                        <div class="info-item">
                            <label>Database</label>
                            <p>MySQL</p>
                        </div>
                        <div class="info-item">
                            <label>Server</label>
                            <p>Localhost / XAMPP</p>
                        </div>
                        <div class="info-item">
                            <label>PHP Version</label>
                            <p><?php echo phpversion(); ?></p>
                        </div>
                        <div class="info-item">
                            <label>Last Updated</label>
                            <p><?php echo date('F d, Y'); ?></p>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>