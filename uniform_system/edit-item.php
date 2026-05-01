<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: inventory.php");
    exit();
}

$uniform_id = mysqli_real_escape_string($conn, $_GET['id']);

$query = mysqli_query($conn, "SELECT * FROM uniforms WHERE id = '$uniform_id'");
$uniform_data = mysqli_fetch_assoc($query);

if (!$uniform_data) {
    header("Location: inventory.php");
    exit();
}

if (isset($_POST['update_item'])) {
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $size = mysqli_real_escape_string($conn, $_POST['size']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);

    $update_query = "UPDATE uniforms SET type = '$type', size = '$size', quantity = '$quantity', notes = '$notes' WHERE id = '$uniform_id'";

    if (mysqli_query($conn, $update_query)) {
        $success = "Uniform record updated successfully!";
        $query = mysqli_query($conn, "SELECT * FROM uniforms WHERE id = '$uniform_id'");
        $uniform_data = mysqli_fetch_assoc($query);
    } else {
        $error = "Error updating record: " . mysqli_error($conn);
    }
}

$types_result = mysqli_query($conn, "SELECT DISTINCT type FROM uniforms ORDER BY type");
$types = [];
while ($row = mysqli_fetch_assoc($types_result)) {
    $types[] = $row['type'];
}

$sizes = ["XS", "S", "M", "L", "XL", "XXL", "XXXL"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Uniform - Uniform Inventory System</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                <h2>Edit Uniform Record</h2>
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
                        <i class="fas fa-pencil-alt"></i>
                    </div>
                    <div class="form-title">
                        <h3>Uniform Information</h3>
                        <p>Modify the details of this uniform record</p>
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
                            <?php foreach($types as $t) { ?>
                                <option value="<?php echo $t; ?>" <?php echo ($uniform_data['type'] == $t) ? 'selected' : ''; ?>>
                                    <?php echo $t; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group half">
                            <label>Size <span class="required">*</span></label>
                            <select name="size" class="form-select" required>
                                <?php foreach($sizes as $s) { ?>
                                    <option value="<?php echo $s; ?>" <?php echo ($uniform_data['size'] == $s) ? 'selected' : ''; ?>>
                                        <?php echo $s; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-group half">
                            <label>Quantity <span class="required">*</span></label>
                            <input type="number" name="quantity" class="form-input" 
                                   placeholder="e.g., 20" min="0" required
                                   value="<?php echo $uniform_data['quantity']; ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Notes (optional)</label>
                        <textarea name="notes" class="form-textarea" 
                                  placeholder="Any additional notes about this uniform batch..."
                                  maxlength="500"><?php echo $uniform_data['notes']; ?></textarea>
                        <div class="char-count">0/500</div>
                    </div>

                    <div class="form-actions">
                        <a href="inventory.php" class="btn-cancel">Cancel</a>
                        <button type="submit" name="update_item" class="btn-save">
                            <i class="fas fa-save"></i> Update Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    const notesTextarea = document.querySelector('textarea[name="notes"]');
    const charCount = document.querySelector('.char-count');

    if (notesTextarea && charCount) {
        notesTextarea.addEventListener('input', () => {
            const currentLength = notesTextarea.value.length;
            charCount.textContent = `${currentLength}/500`;
        });
        notesTextarea.dispatchEvent(new Event('input'));
    }
</script>
</body>
</html>