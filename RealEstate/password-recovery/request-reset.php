<?php
session_start();
require_once __DIR__ . '/../config.php';

?>

<!DOCTYPE html>
<html>
<head>
    <title>Password Recovery</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="auth-page">
        <div class="auth-container">
            <div class="auth-header">
                <h1>Reset Password</h1>
                <p>Enter your email to receive a reset link</p>
            </div>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= $_SESSION['error'] ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?= $_SESSION['message'] ?>
                    <div class="loading-spinner" style="display: inline-block; margin-left: 10px;">
                        <div class="spinner"></div>
                    </div>
                </div>
                <?php unset($_SESSION['message']); ?>
                <script>
                    // Redirect after 5 seconds if success message shown
                    setTimeout(() => {
                        window.location.href = '../index.php';
                    }, 5000);
                </script>
            <?php else: ?>
                <form method="POST" action="recovery.php" class="auth-form">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required class="form-control" 
                               placeholder="your@email.com">
                    </div>
                    
                    <button type="submit" name="request_reset" class="action-button">
                        <i class="fas fa-paper-plane"></i> Send Reset Link
                    </button>
                </form>
            <?php endif; ?>

            <div class="auth-footer">
                <p>Remember your password? <a href="../login.php">Log in here</a></p>
            </div>
        </div>
    </div>
    
    <!-- Font Awesome for icons (if not already loaded) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</body>
</html>