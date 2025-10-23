<?php
session_start();
$message = '';

// Simple hardcoded credentials for demonstration
$admin_user = 'admin';
$admin_pass = 'pass123'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $admin_user && $password === $admin_pass) {
        // Successful login
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $message = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="minimal-admin-login-body">
    
    <div class="minimal-login-container">
        <header class="minimal-login-header">
            <div class="shield-icon"><i class="fas fa-shield-alt"></i></div> 
            <h2>Admin Portal</h2>
            <p>Sign in to manage appointments and emergency reports</p>
        </header>

        <form method="POST" action="admin_login.php" class="minimal-login-form">
            <?php if (!empty($message)): ?>
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-icon-wrapper">
                    <i class="fas fa-user"></i>
                    <input type="text" id="username" name="username" placeholder="Enter your username" required>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-icon-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
            </div>
            
            <button type="submit" class="login-button minimal-sign-in"><i class="fas fa-sign-in-alt"></i> Sign In</button>
            <p class="back-to-site"><a href="index.php">Back to Home</a></p>
        </form>
    </div>

</body>
</html>