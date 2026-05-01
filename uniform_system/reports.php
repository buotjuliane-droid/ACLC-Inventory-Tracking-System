<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'inventory';

$types_result = mysqli_query($conn, "SELECT DISTINCT type FROM uniforms ORDER BY type");
$sizes_result = mysqli_query($conn, "SELECT DISTINCT size FROM uniforms ORDER BY size");

$where = "1=1";
if(isset($_GET['type']) && $_GET['type'] != '') {
    $type_filter = mysqli_real_escape_string($conn, $_GET['type']);
    $where .= " AND type = '$type_filter'";
}

if(isset($_GET['size']) && $_GET['size'] != '') {
    $size_filter = mysqli_real_escape_string($conn, $_GET['size']);
    $where .= " AND size = '$size_filter'";
}

if(isset($_GET['level']) && $_GET['level'] != '') {
    if($_GET['level'] == 'low') {
        $where .= " AND quantity <= 5";
    } else {
        $where .= " AND quantity > 5";
    }
}
$stats_query = mysqli_query($conn, "SELECT 
    COUNT(*) as total_records,
    SUM(quantity) as total_stock,
    SUM(CASE WHEN quantity <= 5 THEN 1 ELSE 0 END) as low_stock
    FROM uniforms WHERE $where");
$stats = mysqli_fetch_assoc($stats_query);

$inventory_query = mysqli_query($conn, "SELECT * FROM uniforms WHERE $where ORDER BY type, size");

$issued_query = mysqli_query($conn, "SELECT 
    i.*,
    s.name as student_name,
    s.student_id,
    u.type,
    u.size,
    i.date_issued
    FROM issuance i
    JOIN students s ON i.student_id = s.student_id
    JOIN uniforms u ON i.uniform_id = u.id
    ORDER BY i.date_issued DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Uniform Inventory System</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
        #searchInput {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 250px;
            font-size: 14px;
            margin-left: 10px;
        }

        #searchInput:focus {
            border-color: #009efb;
            outline: none;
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
                <li class="active">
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
                <h2>Reports</h2>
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

            <div class="tabs">
                <a href="?tab=inventory" class="tab <?php echo $tab == 'inventory' ? 'active' : ''; ?>">
                    Inventory Summary
                </a>
                <a href="?tab=issued" class="tab <?php echo $tab == 'issued' ? 'active' : ''; ?>">
                    Issued Uniforms
                </a>
            </div>

            <div class="filter-actions">
                <div class="filter-group">
                    <label>Uniform Type</label>
                    <select class="filter-select" onchange="applyFilter(this.value)">
    <option value="">All Types</option>
    <?php while($type = mysqli_fetch_assoc($types_result)) { ?>
        <option value="<?php echo $type['type']; ?>" <?php echo (isset($_GET['type']) && $_GET['type'] == $type['type']) ? 'selected' : ''; ?>>
            <?php echo $type['type']; ?>
        </option>
    <?php } ?>
</select>
                </div>

    <div class="filter-group">
        <label>Size</label>
        <select class="filter-select" onchange="applySizeFilter(this.value)">
            <option value="">All Sizes</option>
            <?php while($size = mysqli_fetch_assoc($sizes_result)) { ?>
                <option value="<?php echo $size['size']; ?>" <?php echo (isset($_GET['size']) && $_GET['size'] == $size['size']) ? 'selected' : ''; ?>>
                    <?php echo $size['size']; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="filter-group">
        <label>Stock Level</label>
        <select class="filter-select" onchange="applyLevelFilter(this.value)">
            <option value="">All Levels</option>
            <option value="good" <?php echo (isset($_GET['level']) && $_GET['level'] == 'good') ? 'selected' : ''; ?>>Good Stock</option>
            <option value="low" <?php echo (isset($_GET['level']) && $_GET['level'] == 'low') ? 'selected' : ''; ?>>Low Stock</option>
        </select>
    </div>

    <?php if($tab == 'issued') { ?>
<div class="filter-group">
    <label>Search Student Name</label>
    <input type="text" id="searchInput" placeholder="Type name here..." onkeyup="searchTable()">
</div>
<?php } ?>
                
                <div class="action-buttons">
                    <button class="btn-print" onclick="window.print()">
                        <i class="fas fa-print"></i> Print Report
                    </button>
                    <button class="btn-generate" onclick="generateReport()">
                        <i class="fas fa-file-alt"></i> Generate Report
                    </button>
                </div>
            </div>

            <?php if($tab == 'inventory') { ?>
                <div class="stats-cards">
                    <div class="stat-box">
                        <h4>Total Records</h4>
                        <p class="number"><?php echo $stats['total_records']; ?></p>
                    </div>
                    <div class="stat-box">
                        <h4>Total Stock</h4>
                        <p class="number text-success"><?php echo $stats['total_stock']; ?></p>
                    </div>
                    <div class="stat-box">
                        <h4>Low Stock Items</h4>
                        <p class="number text-warning"><?php echo $stats['low_stock']; ?></p>
                    </div>
                </div>

                <div class="report-container">
                    <div class="report-header">
                        <div>
                            <h3>Inventory Summary Report</h3>
                            <p>AMA Computer Learning Center – Northbay • Generated: <?php echo date('F d, Y'); ?></p>
                        </div>
                        <span class="record-count"><?php echo $stats['total_records']; ?> records</span>
                    </div>

                    <table class="report-table">
                        <thead>
    <tr>
        <th>#</th>
        <th>UNIFORM TYPE</th>
        <th>SIZE</th>
        <th>AVAILABLE QTY</th>
        <th>STOCK LEVEL</th>
        <th>DATE ADDED</th>
    </tr>
</thead>
                        <tbody>
                            <?php 
                            $counter = 1;
                            while($row = mysqli_fetch_assoc($inventory_query)) { 
                                $status = $row['quantity'] <= 5 ? 'Low' : 'Good';
                                $status_class = $row['quantity'] <= 5 ? 'status-low' : 'status-good';
                            ?>
                            <tr>
                                <td><?php echo $counter++; ?></td>
                                <td><?php echo $row['type']; ?></td>
                                <td><span class="size-badge"><?php echo $row['size']; ?></span></td>
                                <td><?php echo $row['quantity']; ?></td>
                                <td><span class="status-badge <?php echo $status_class; ?>"><?php echo $status; ?></span></td>
                                <td><?php echo date('Y-m-d', strtotime($row['date_added'])); ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

            <?php } else { ?>
                <div class="report-container">
                    <div class="report-header">
                        <div>
                            <h3>Issued Uniforms Report</h3>
                            <p>AMA Computer Learning Center – Northbay • Generated: <?php echo date('F d, Y'); ?></p>
                        </div>
                        <span class="record-count"><?php echo mysqli_num_rows($issued_query); ?> records</span>
                    </div>

                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>STUDENT NAME</th>
                                <th>STUDENT ID</th>
                                <th>UNIFORM TYPE</th>
                                <th>SIZE</th>
                                <th>QTY</th>
                                <th>DATE ISSUED</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $counter = 1;
                            while($row = mysqli_fetch_assoc($issued_query)) { 
                            ?>
                            <tr>
                                <td><?php echo $counter++; ?></td>
                                <td><?php echo $row['student_name']; ?></td>
                                <td><?php echo $row['student_id']; ?></td>
                                <td><?php echo $row['type']; ?></td>
                                <td><span class="size-badge"><?php echo $row['size']; ?></span></td>
                                <td><?php echo $row['quantity']; ?></td>
                                <td><?php echo date('Y-m-d', strtotime($row['date_issued'])); ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </div>
    </div>

   <script>
    function applyFilter(type) {
    const currentTab = '<?php echo $tab; ?>';
    const currentSize = '<?php echo isset($_GET["size"]) ? $_GET["size"] : ""; ?>';
    const currentLevel = '<?php echo isset($_GET["level"]) ? $_GET["level"] : ""; ?>';
    window.location.href = '?tab=' + currentTab + '&type=' + type + '&size=' + currentSize + '&level=' + currentLevel;
}

function applySizeFilter(size) {
    const currentTab = '<?php echo $tab; ?>';
    const currentType = '<?php echo isset($_GET["type"]) ? $_GET["type"] : ""; ?>';
    const currentLevel = '<?php echo isset($_GET["level"]) ? $_GET["level"] : ""; ?>';
    window.location.href = '?tab=' + currentTab + '&type=' + currentType + '&size=' + size + '&level=' + currentLevel;
}

function applyLevelFilter(level) {
    const currentTab = '<?php echo $tab; ?>';
    const currentType = '<?php echo isset($_GET["type"]) ? $_GET["type"] : ""; ?>';
    const currentSize = '<?php echo isset($_GET["size"]) ? $_GET["size"] : ""; ?>';
    window.location.href = '?tab=' + currentTab + '&type=' + currentType + '&size=' + currentSize + '&level=' + level;
}

    function generateReport() {
        alert('Report generated successfully!');
    }

    function searchTable() {
        var input, filter, table, tr, td, i, txtValue;
        input = document.getElementById("searchInput");
        filter = input.value.toUpperCase();
        table = document.querySelector(".report-table");
        tr = table.getElementsByTagName("tr");

        for (i = 0; i < tr.length; i++) {
            td = tr[i].getElementsByTagName("td")[1];
            if (td) {
                txtValue = td.textContent || td.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }
</script>
</body>
</html>