<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/env-loader.php';
require_once __DIR__ . '/models/Property.php';
require_once __DIR__ . '/models/Offer.php';
require_once __DIR__ . '/models/Buyer.php';

// Load PHPMailer
require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

session_start();

// Initialize all variables at the beginning
$currentUser = null;
$recipient = null;
$property = null;
$error = '';
$success = '';
$subject = '';
$message = '';

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$currentUser = $_SESSION['user'];

// Validate required parameters
if (empty($_GET['user_id']) || empty($_GET['property_id'])) {
    $error = "Invalid request parameters";
} else {
    $buyerId = (int)$_GET['user_id'];
    $propertyId = (int)$_GET['property_id'];
    
    // Get buyer details
    $recipient = Buyer::getById($buyerId);
    if (!$recipient) {
        $error = "Buyer not found";
    }
    
    // Get property details
    $property = Property::getById($propertyId);
    if (!$property) {
        $error = "Property not found";
    }
    
    // Prevent users from contacting themselves
    if (isset($recipient['email']) && $recipient['email'] == $currentUser->email) {
        $error = "Cannot send message to yourself";
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Validate input
    if (empty($subject)) {
        $error = "Subject is required";
    } elseif (empty($message)) {
        $error = "Message is required";
    } elseif (strlen($message) > 2000) {
        $error = "Message is too long (max 2000 characters)";
    } else {
        try {
             // Create PHPMailer instance
            $mail = new PHPMailer(true);
            
            // Server settings - using your Gmail credentials
            $mail->isSMTP();
                        $mail->Host       = $_ENV['MAIL_HOST'];
                        $mail->SMTPAuth   = true;
                        $mail->Username   = $_ENV['MAIL_USERNAME'];
                        $mail->Password   = $_ENV['MAIL_PASSWORD'];
                        $mail->SMTPSecure = $_ENV['MAIL_ENCRYPTION'];
                        $mail->Port       = $_ENV['MAIL_PORT'];

                        $mail->setFrom($_ENV['MAIL_FROM'], $_ENV['MAIL_FROM_NAME']);
            $mail->addAddress($recipient['email'], $recipient['name']);
            $mail->addReplyTo($currentUser->email, $currentUser->name);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = "[FP Leads] $subject";
            
            $emailBody = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background-color: #f8f9fa; padding: 15px; text-align: center; }
                    .content { padding: 20px; }
                    .footer { margin-top: 20px; font-size: 0.9em; color: #666; text-align: center; }
                    .property-link { color: #0066cc; text-decoration: none; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>New Message About Property</h2>
                    </div>
                    <div class='content'>
                        <p><strong>From:</strong> {$currentUser->name} ({$currentUser->email})</p>
                        <p><strong>Property:</strong> <a href='property.php?id={$property['id']}' class='property-link'>{$property['title']}</a></p>
                        <p><strong>Subject:</strong> $subject</p>
                        <div style='margin-top: 20px; padding: 15px; background-color: #f5f5f5; border-radius: 5px;'>
                            ".nl2br(htmlspecialchars($message))."
                        </div>
                    </div>
                    <div class='footer'>
                        <p>This message was sent through the FP Leads Real Estate Platform.</p>
                        <p>Please do not reply directly to this email. Use the contact form on the platform.</p>
                    </div>
                </div>
            </body>
            </html>";
            
            $mail->Body = $emailBody;
            $mail->AltBody = strip_tags($emailBody);
            
            // Send email
            $mail->send();
            
            
            $success = "Your message has been sent successfully";
            // Clear form on success
            $subject = '';
            $message = '';
        } catch (Exception $e) {
            $error = "Message could not be sent. Please try again later.";
            error_log("Email sending failed: " . $e->getMessage());
        }
    }
}

// HTML section remains the same but now has all variables properly initialized
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Buyer | FP Leads Real Estate</title>
    <link rel="stylesheet" href="assets/style2.css">
    <link rel="stylesheet" href="assets/cstyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="top-bar">
        <a href="index.php" class="logo">FP Leads</a>
        <div class="user-menu">
            <?php if (isset($currentUser)): ?>
                <span><?php echo htmlspecialchars($currentUser->name); ?></span>
                <div class="user-avatar">
                    <?php echo strtoupper(substr($currentUser->name, 0, 1)); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="main-container">
        <div class="content-area">
            <div class="page-header">
                <h1>Contact Buyer</h1>
                <a href="user.php" class="back-button"><i class="fas fa-arrow-left"></i> Back</a>
            </div>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if (empty($error) && isset($recipient) && isset($property)): ?>
                <div class="contact-card">
                    <div class="contact-info">
                        <div class="contact-avatar">
                            <?php echo strtoupper(substr($recipient['name'], 0, 1)); ?>
                        </div>
                        <div class="contact-details">
                            <h3><?php echo htmlspecialchars($recipient['name']); ?></h3>
                            <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($recipient['email']); ?></p>
                            <?php if (!empty($recipient['phone'])): ?>
                                <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($recipient['phone']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="property-reference">
                        <h4>Regarding Property:</h4>
                        <a href="property.php?id=<?php echo $property['id']; ?>" class="property-link">
                            <?php echo htmlspecialchars($property['title']); ?>
                        </a>
                        <p><?php echo htmlspecialchars($property['address']); ?></p>
                    </div>
                    
                    <form method="POST" class="contact-form">
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($subject); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" rows="8" required><?php echo htmlspecialchars($message); ?></textarea>
                            <div class="char-count"><span id="char-counter">0</span>/2000 characters</div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="action-button">
                                <i class="fas fa-paper-plane"></i> Send Message
                            </button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Character counter for message textarea
        document.getElementById('message').addEventListener('input', function() {
            const charCount = this.value.length;
            document.getElementById('char-counter').textContent = charCount;
            
            if (charCount > 2000) {
                document.getElementById('char-counter').style.color = 'red';
            } else {
                document.getElementById('char-counter').style.color = '';
            }
        });
    </script>
</body>
</html>