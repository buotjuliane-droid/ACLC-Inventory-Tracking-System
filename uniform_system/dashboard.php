<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$types_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM uniforms");
$types_count = mysqli_fetch_assoc($types_query)['total'];

$stock_query = mysqli_query($conn, "SELECT SUM(quantity) as total FROM uniforms");
$total_stock = mysqli_fetch_assoc($stock_query)['total'] ?? 0;

$issued_query = mysqli_query($conn, "SELECT SUM(quantity) as total FROM issuance");
$total_issued = mysqli_fetch_assoc($issued_query)['total'] ?? 0;

$low_stock_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM uniforms WHERE quantity <= 5");
$low_stock_count = mysqli_fetch_assoc($low_stock_query)['total'];

$today = date('Y-m-d');

$added_today_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM uniforms WHERE DATE(date_added) = '$today'");
$added_today = mysqli_fetch_assoc($added_today_query)['count'];

$issued_today_query = mysqli_query($conn, "SELECT SUM(quantity) as count FROM issuance WHERE DATE(date_issued) = '$today'");
$issued_today = mysqli_fetch_assoc($issued_today_query)['count'] ?? 0;

$recent_query = mysqli_query($conn, "SELECT i.*, s.name as student_name, u.type, u.size 
                                     FROM issuance i
                                     JOIN students s ON i.student_id = s.student_id
                                     JOIN uniforms u ON i.uniform_id = u.id
                                     ORDER BY i.date_issued DESC LIMIT 5");

$low_stock_items = mysqli_query($conn, "SELECT * FROM uniforms WHERE quantity <= 5 ORDER BY quantity ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Uniform Inventory System</title>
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
                <li class="active">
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
                <h2>Dashboard</h2>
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

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $types_count; ?></h3>
                        <p>Uniform Types</p>
                        <span class="stat-change <?php echo $added_today > 0 ? 'positive' : 'neutral'; ?>">
    <?php echo $added_today; ?> today
</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_stock; ?></h3>
                        <p>Total Stock Available</p>
                        <span class="stat-change <?php echo $added_today > 0 ? 'positive' : 'neutral'; ?>">
    <?php echo $added_today; ?> today
</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_issued; ?></h3>
                        <p>Total Uniforms Issued</p>
                        <span class="stat-change <?php echo $issued_today > 0 ? 'positive' : 'neutral'; ?>">
    <?php echo $issued_today; ?> today
</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $low_stock_count; ?></h3>
                        <p>Low Stock Alerts</p>
                        <span class="stat-change <?php echo $low_stock_count > 0 ? 'negative' : 'neutral'; ?>">
    <?php echo $low_stock_count > 0 ? 'Needs attention' : 'All good'; ?>
</span>
                    </div>
                </div>
            </div>

            <div class="content-grid">
                <div class="card">
                    <div class="card-header">
                        <h3>Recent Uniform Issuances</h3>
                        <a href="#" class="view-all">View All</a>
                    </div>
                    <div class="card-body">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>STUDENT</th>
                                    <th>UNIFORM TYPE</th>
                                    <th>SIZE</th>
                                    <th>QTY</th>
                                    <th>DATE</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($recent_query)) { ?>
                                <tr>
                                    <td>
                                        <div class="student-info">
                                            <span class="student-name"><?php echo $row['student_name']; ?></span>
                                            <span class="student-id"><?php echo $row['student_id']; ?></span>
                                        </div>
                                    </td>
                                    <td><?php echo $row['type']; ?></td>
                                    <td><span class="size-badge"><?php echo $row['size']; ?></span></td>
                                    <td><?php echo $row['quantity']; ?></td>
                                    <td><?php echo date('Y-m-d', strtotime($row['date_issued'])); ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-exclamation-triangle"></i> Low Stock Alerts</h3>
                        <span class="badge"><?php echo $low_stock_count; ?> items</span>
                    </div>
                    <div class="card-body">
                        <div class="alert-list">
                           <?php while($item = mysqli_fetch_assoc($low_stock_items)) { ?>
<div class="alert-item">
    <div class="alert-icon">
        <i class="fas fa-exclamation-circle"></i>
    </div>
    <div class="alert-info">
        <h4><?php echo $item['type']; ?></h4>
        <p>Size: <?php echo $item['size']; ?> • Only <?php echo $item['quantity']; ?> left</p>
    </div>
    <button onclick="restockItem(<?php echo $item['id']; ?>)" class="btn-restock">Restock</button>
</div>
<?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script>
function restockItem(itemId) {
    var quantity = prompt("Enter number of items to restock:");
    
    if(quantity != null && !isNaN(quantity) && quantity > 0) {
        window.location.href = "restock.php?id=" + itemId + "&add=" + quantity;
    } else if(quantity != null) {
        alert("Please enter a valid number!");
    }
}
</script>
</body>
</html>