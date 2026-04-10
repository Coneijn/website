<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/includes/mailer.php';

// Handle password reset request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_reset'])) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    
    // Check if user exists (without revealing result)
    $user = User::getByEmail($email);
    
    if ($user) {
        // Check rate limiting
        if (!User::canRequestReset($email)) {
            $_SESSION['error'] = "Too many reset requests. Please try again later.";
            header("Location: request-reset.php");
            exit;
        }
        
        // Generate reset token
        $token = User::createResetToken($user->id);
        
        if ($token) {
            // Send reset email
            $resetLink = "https://alexiscerda.com.mx/RealEstate/password-recovery/reset-password.php?token=" . urlencode($token);
            
            try {
                $mail->addAddress($email);
                $mail->Subject = 'Password Reset Request';
                $mail->Body = "
                    <h2>Password Reset Request</h2>
                    <p>Click the button below to reset your password:</p>
                    <a href='$resetLink' style='
                        display: inline-block;
                        padding: 10px 20px;
                        background-color: #3498db;
                        color: white;
                        text-decoration: none;
                        border-radius: 4px;
                        margin: 10px 0;
                    '>Reset Password</a>
                    <p>This link will expire in 1 hour.</p>
                    <p>If you didn't request this, please ignore this email.</p>
                ";
                
                if ($mail->send()) {
                    $_SESSION['message'] = "If an account exists with this email, a reset link has been sent.";
                    header("Location: request-reset.php");
                    exit;
                }
            } catch (Exception $e) {
                error_log("Mailer Error: " . $mail->ErrorInfo);
            }
        }
        
        $_SESSION['error'] = "Failed to generate reset token.";
    } else {
        // Still show success to prevent email enumeration
        $_SESSION['message'] = "If an account exists with this email, a reset link has been sent.";
    }
    
    header("Location: request-reset.php");
    exit;
}

// Handle password reset submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {
    $token = $_POST['token'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    
    // Validate passwords match
    if ($password !== $confirm) {
        $_SESSION['error'] = "Passwords don't match.";
        header("Location: reset-password.php?token=$token");
        exit;
    }
    
    // Validate password strength
    if (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $_SESSION['error'] = "Password must be at least 8 characters with 1 uppercase letter and 1 number";
        header("Location: reset-password.php?token=$token");
        exit;
    }
    
    // Validate token
    $userId = User::validateResetToken($token);
    
    if (!$userId) {
        $_SESSION['error'] = "Invalid or expired token.";
        header("Location: request-reset.php");
        exit;
    }
    
    // Update password
    // In the password reset success section:
if (User::updatePassword($userId, $password)) {
    User::markTokenUsed($token);
    $_SESSION['reset_success'] = "Your password has been updated successfully!";
    header("Location: reset-success.php"); // Redirect to dedicated success page
    exit;
} else {
        $_SESSION['error'] = "Failed to update password. Please try again.";
        header("Location: reset-password.php?token=$token");
        exit;
    }
}
// If someone accesses this file directly, redirect to request form
header("Location: request-reset.php");
exit;
?>