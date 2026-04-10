<?php
session_start();
require_once __DIR__ . '/../config.php';

$token = $_GET['token'] ?? '';
$valid = false;

if ($token) {
    require_once __DIR__ . '/../models/User.php';
    $userId = User::validateResetToken($token);
    $valid = (bool)$userId;
    
    if (!$valid) {
        $_SESSION['error'] = "Invalid or expired token.";
        header("Location: request-reset.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Set New Password</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="auth-page">
        <div class="auth-container">
            <div class="auth-header">
                <h1>Set New Password</h1>
            </div>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= $_SESSION['error'] ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
            
            <?php if ($valid): ?>
                <form method="POST" action="recovery.php" class="auth-form">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                    
                    <div class="form-group">
                        <label for="password">New Password</label>
                        <input type="password" id="password" name="password" required minlength="8" class="form-control">
                        <span class="form-hint">Minimum 8 characters with 1 uppercase and 1 number</span>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required minlength="8" class="form-control">
                    </div>
                    
                    <button type="submit" name="reset_password" class="action-button">
                        <i class="fas fa-key"></i> Update Password
                    </button>
                </form>
            <?php else: ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    Invalid password reset link.
                </div>
                <div class="auth-footer">
                    <a href="request-reset.php" class="action-button secondary">
                        <i class="fas fa-redo"></i> Request New Link
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</body>
</html>