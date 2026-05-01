<?php
session_start();

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    if($username == "admin" && $password == "admin123") {
        $_SESSION['user_id'] = 1;
        $_SESSION['username'] = "admin";
        $_SESSION['fullname'] = "Administrator";
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Uniform Inventory System</title>
    <link rel="stylesheet" href="styles.css">

<style>
    html, body {
        height: 100%;
        margin: 0;
        padding: 0;
    }
    .login-container {
        width: 100vw;
        height: 100vh;
        display: flex;
    }
    .login-left, .login-right {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
</style>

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
            <p>School Uniform Inventory Tracking System</p>
            <div class="features">
                <div class="feature-item">
                    <div class="feature-icon">📦</div>
                    <span>Inventory Tracking</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">📋</div>
                    <span>Issuance Records</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">📊</div>
                    <span>Report Generation</span>
                </div>
            </div>
        </div>
        
        <div class="login-right">
            <div class="login-form">
                <h2>Welcome Back</h2>
                <p>Sign in to access the uniform management system</p>
                
                <?php if(isset($error)) { ?>
                    <div class="alert error"><?php echo $error; ?></div>
                <?php } ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" placeholder="Enter your username" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Enter your password" required>
                    </div>
                    
                    <button type="submit" name="login" class="btn-login">Sign In</button>
                </form>
                
            </div>
        </div>
    </div>
</body>
</html>