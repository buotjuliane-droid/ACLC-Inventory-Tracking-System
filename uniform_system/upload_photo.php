<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$message = "";
$photo_path = "uploads/admin_photo.png";

if(isset($_POST['delete_photo'])) {
    if(file_exists($photo_path)) {
        unlink($photo_path);
        $message = "Photo deleted successfully!";
        echo "<script>window.location.href='upload_photo.php';</script>";
        exit();
    } else {
        $message = "No photo to delete!";
    }
}

if(isset($_POST['upload'])) {
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $target_file = $photo_path;
    
    $check = getimagesize($_FILES["photo"]["tmp_name"]);
    if($check !== false) {
        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            $message = "Photo uploaded successfully!";
            echo "<script>window.location.href='upload_photo.php';</script>";
            exit();
        } else {
            $message = "Sorry, there was an error uploading your file.";
        }
    } else {
        $message = "File is not an image.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Profile Photo</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
.profile-avatar {
    width: 120px !important;
    height: 120px !important;
    border-radius: 50% !important;
    background: linear-gradient(135deg, #009efb, #007bff);
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    margin: 0 auto 20px !important;
    overflow: hidden !important;
    border: 4px solid #fff !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
}

.profile-avatar img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    border-radius: 50% !important;
}

.form-card {
    background: #fff;
    border-radius: 10px;
    padding: 30px;
    margin: 20px 0;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #333;
}

.form-group input[type="file"] {
    padding: 10px;
    border: 1px dashed #ddd;
    border-radius: 5px;
    background: #f9f9f9;
    width: 100%;
    cursor: pointer;
}

.btn-save {
    background: linear-gradient(135deg, #009efb, #007bff);
    color: white;
    border: none;
    width: 170px;
    padding: 12px 25px;
    border-radius: 5px;
    font-size: 15px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-delete {
    background: linear-gradient(135deg, #dc3545, #c82333);
    color: white;
    border: none;
    width: 170px;
    padding: 12px 25px;
    border-radius: 5px;
    font-size: 15px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.alert {
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
}

.alert.success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

a[href="settings.php"] {
    display: inline-block;
    margin-top: 20px !important;
    color: #009efb !important;
    font-size: 16px !important;
    text-decoration: none !important;
    transition: all 0.3s ease;
}

a[href="settings.php"]:hover {
    color: #007bff !important;
    text-decoration: underline !important;
}

</style>
</head>
<body>
    <div class="wrapper">
        <div class="main-content">
            <div class="header">
                <h2>Upload Profile Photo</h2>
            </div>

            <div class="form-card">
                <?php if($message != "") { ?>
                    <div class="alert success"><?php echo $message; ?></div>
                <?php } ?>

                <div class="profile-avatar">
                    <?php if(file_exists($photo_path)) { ?>
                        <img src="<?php echo $photo_path; ?>?v=<?php echo time(); ?>" alt="Admin">
                    <?php } else { ?>
                        <i class="fas fa-user" style="font-size: 50px; color: white;"></i>
                    <?php } ?>
                </div>

                <form method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Choose Photo</label>
                        <input type="file" name="photo" accept="image/*" required>
                    </div>
                    
                    <button type="submit" name="upload" class="btn-save">
                        <i class="fas fa-upload"></i> Upload Photo
                    </button>
                </form>

                <?php if(file_exists($photo_path)) { ?>
                    <form method="post" style="display: inline;">
                        <button type="submit" name="delete_photo" class="btn-delete">
                            <i class="fas fa-trash"></i> Delete Photo
                        </button>
                    </form>
                <?php } ?>

                <br><br>
                <a href="settings.php">← Back to Settings</a>
            </div>
        </div>
    </div>
</body>
</html>