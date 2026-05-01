<?php
include "config.php";

if(isset($_POST['register'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if(mysqli_num_rows($check) > 0) {
        $error = "Username already exists";
    } else {
        $query = mysqli_query($conn, "INSERT INTO users (fullname, username, password) VALUES ('$fullname', '$username', '$password')");
        
        if($query) {
            $success = "Account created successfully! You can now login.";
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
    <title>Register - Uniform Inventory System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
   <div class="login-body">
    <div class="login-container">
        <div class="login-left">
            <div class="logo">
                <img src="ama-logo.png" alt="AMA Logo">
            </div>
            <h1>AMA Computer Learning Center</h1>
            <h2>Northbay Campus</h2>
        </div>
        
        <div class="login-right">
            <div class="login-form">
                <h2>Create Account</h2>
                <p>Register to access the uniform management system</p>
                
                <?php if(isset($error)) { ?>
                    <div class="alert error"><?php echo $error; ?></div>
                <?php } ?>
                <?php if(isset($success)) { ?>
                    <div class="alert success"><?php echo $success; ?></div>
                <?php } ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="fullname" placeholder="Enter your full name" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" placeholder="Choose a username" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Choose a password" required>
                    </div>
                    
                    <button type="submit" name="register" class="btn-login">Create Account</button>
                </form>
                
                <div class="register-link">
                    Already have an account? <a href="index.php">Sign In</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>