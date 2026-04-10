<?php
session_start();
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['reset_success'])) {
    header("Location: request-reset.php");
    exit;
}

$message = $_SESSION['reset_success'];
unset($_SESSION['reset_success']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Password Reset Success</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="auth-page">
        <div class="auth-container">
            <div class="auth-header">
                <h1>Password Updated</h1>
            </div>
            
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?= $message ?>
                <p>You can now log in with your new password.</p>
            </div>
            
            <div class="auth-footer">
                <a href="../login.php" class="action-button">
                    <i class="fas fa-sign-in-alt"></i> Go to Login
                </a>
            </div>
        </div>
    </div>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    
    <!-- Auto-redirect after 5 seconds -->
    <script>
        setTimeout(() => {
            window.location.href = '../login.php';
        }, 5000);
    </script>
</body>
</html>