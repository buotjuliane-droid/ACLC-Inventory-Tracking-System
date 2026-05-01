<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$where = "1=1";
if(isset($_GET['type']) && $_GET['type'] != '') {
    $type = mysqli_real_escape_string($conn, $_GET['type']);
    $where .= " AND type = '$type'";
}
if(isset($_GET['size']) && $_GET['size'] != '') {
    $size = mysqli_real_escape_string($conn, $_GET['size']);
    $where .= " AND size = '$size'";
}
if(isset($_GET['stock']) && $_GET['stock'] != '') {
    if($_GET['stock'] == 'low') {
        $where .= " AND quantity <= 5";
    } elseif($_GET['stock'] == 'good') {
        $where .= " AND quantity > 5";
    }
}

$types_result = mysqli_query($conn, "SELECT DISTINCT type FROM uniforms ORDER BY type");
$sizes_result = mysqli_query($conn, "SELECT DISTINCT size FROM uniforms ORDER BY size");

$query = mysqli_query($conn, "SELECT * FROM uniforms WHERE $where ORDER BY type, size");
$total_records = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory List - Uniform Inventory System</title>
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
                <li class="active">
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
                <h2>Inventory List</h2>
                <div class="header-actions">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search..." id="searchInput">
                    </div>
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
</div>

            <div class="top-bar">
                <a href="add-item.php" class="btn-add">
                    <i class="fas fa-plus"></i> Add New Uniform
                </a>
                
                <div class="filters">
                    <select class="filter-select" id="typeFilter" onchange="applyFilters()">
    <option value="">All Types</option>
    <?php while($type = mysqli_fetch_assoc($types_result)) { ?>
        <option value="<?php echo $type['type']; ?>" <?php echo (isset($_GET['type']) && $_GET['type'] == $type['type']) ? 'selected' : ''; ?>>
            <?php echo $type['type']; ?>
        </option>
    <?php } ?>
</select>

                    
                    <select class="filter-select" id="sizeFilter" onchange="applyFilters()">
    <option value="">All Sizes</option>
    <?php while($size = mysqli_fetch_assoc($sizes_result)) { ?>
        <option value="<?php echo $size['size']; ?>" <?php echo (isset($_GET['size']) && $_GET['size'] == $size['size']) ? 'selected' : ''; ?>>
            <?php echo $size['size']; ?>
        </option>
    <?php } ?>
</select>
                    
                    <select class="filter-select" id="stockFilter" onchange="applyFilters()">
                        <option value="">All Stock Levels</option>
                        <option value="good" <?php echo (isset($_GET['stock']) && $_GET['stock'] == 'good') ? 'selected' : ''; ?>>Good Stock</option>
                        <option value="low" <?php echo (isset($_GET['stock']) && $_GET['stock'] == 'low') ? 'selected' : ''; ?>>Low Stock</option>
                    </select>
                </div>
                
                <div class="records-count">
                    <?php echo $total_records; ?> records found
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <table class="data-table" id="inventoryTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>UNIFORM TYPE</th>
                                <th>SIZE</th>
                                <th>QUANTITY</th>
                                <th>DATE ADDED</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $counter = 1;
                            while($row = mysqli_fetch_assoc($query)) { 
                                $stock_status = $row['quantity'] <= 5 ? 'Low' : 'Good';
                                $status_class = $row['quantity'] <= 5 ? 'low' : 'good';
                            ?>
                            <tr>
                                <td><?php echo $counter++; ?></td>
                                <td><?php echo $row['type']; ?></td>
                                <td><span class="size-badge"><?php echo $row['size']; ?></span></td>
                                <td>
                                    <span class="quantity <?php echo $status_class; ?>">
                                        <?php echo $row['quantity']; ?>
                                    </span>
                                    <span class="status-label <?php echo $status_class; ?>"><?php echo $stock_status; ?></span>
                                </td>
                                <td><?php echo date('Y-m-d', strtotime($row['date_added'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="edit-item.php?id=<?php echo $row['id']; ?>" class="btn-action edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="issue.php?id=<?php echo $row['id']; ?>" class="btn-action issue">
                                            <i class="fas fa-arrow-right"></i> Issue
                                        </a>
                                        <a href="delete-item.php?id=<?php echo $row['id']; ?>" class="btn-action delete" onclick="return 						confirm('Are you sure you want to delete this item?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
    function applyFilters() {
        const type = document.getElementById('typeFilter').value;
        const size = document.getElementById('sizeFilter').value;
        const stock = document.getElementById('stockFilter').value;
        
        let url = 'inventory.php?';
        if(type) url += `type=${type}&`;
        if(size) url += `size=${size}&`;
        if(stock) url += `stock=${stock}&`;
        
        window.location.href = url.slice(0, -1);
    }

    const searchInput = document.getElementById('searchInput');
    if(searchInput) {
        searchInput.addEventListener('keyup', function() {
            const input = this.value.toLowerCase();
            const table = document.getElementById('inventoryTable');
            const tr = table.getElementsByTagName('tr');
            
            for(let i = 1; i < tr.length; i++) {
                const td = tr[i].getElementsByTagName('td');
                let found = false;
                
                for(let j = 0; j < td.length; j++) {
                    if(td[j].textContent.toLowerCase().includes(input)) {
                        found = true;
                        break;
                    }
                }
                
                tr[i].style.display = found ? '' : 'none';
            }
        });
    }
</script>
</body>
</html>