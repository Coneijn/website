<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Buyer.php';
require_once __DIR__ . '/models/Offer.php';
require_once __DIR__ . '/models/Property.php';
require_once __DIR__ . '/env-loader.php';

                    // Send notification email to buyer
                    require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
                    require_once __DIR__ . '/PHPMailer/src/SMTP.php';
                    require_once __DIR__ . '/PHPMailer/src/Exception.php';

                    use PHPMailer\PHPMailer\PHPMailer;
                    use PHPMailer\PHPMailer\Exception;
session_start();
// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$user = $_SESSION['user'];
$error = '';
$success = '';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate required fields
    if (empty($_POST['offer_id']) || empty($_POST['action'])) {
        $error = "Missing required fields";
    } else {
        $offerId = (int)$_POST['offer_id'];
        $action = $_POST['action'];
        
        // Get the offer details
        $offer = Offer::getById($offerId);
        
        // Validate offer exists and user owns the property
        if (!$offer) {
            $error = "Offer not found";
        } elseif ($offer['property_owner_id'] != $user->id) {
            $error = "You don't have permission to manage this offer";
        } else {
            // Process the action
            $newStatus = '';
            
            if ($action === 'accept') {
                $newStatus = 'accepted';
                
                // Get all other pending offers for this property
                $otherOffers = Offer::getByProperty($offer['property_id']);
                
                // Reject all other pending offers
                foreach ($otherOffers as $otherOffer) {
                    if ($otherOffer['id'] != $offerId && $otherOffer['status'] == 'pending') {
                        Offer::updateStatus($otherOffer['id'], 'rejected');
                    }
                }
                
                // Optional: Mark property as sold or inactive (0)
             //   Property::updateStatus($offer['property_id'], 0);
                
            } elseif ($action === 'reject') {
                $newStatus = 'rejected';
            } else {
                $error = "Invalid action";
            }
            
            // Update the offer status if no errors
            if (empty($error)) {
                if (Offer::updateStatus($offerId, $newStatus)) {
                    $success = "Offer has been " . $newStatus . " successfully";
                    

                    $buyer = Buyer::getById($offer['buyer_id']);
                    $property = Property::getById($offer['property_id']);

                    if ($buyer && !empty($buyer['email'])) {
                        
                        $mail = new PHPMailer(true);
                        try {
                             $mail->isSMTP();
                        $mail->Host       = $_ENV['MAIL_HOST'];
                        $mail->SMTPAuth   = true;
                        $mail->Username   = $_ENV['MAIL_USERNAME'];
                        $mail->Password   = $_ENV['MAIL_PASSWORD'];
                        $mail->SMTPSecure = $_ENV['MAIL_ENCRYPTION'];
                        $mail->Port       = $_ENV['MAIL_PORT'];


                            $mail->setFrom($_ENV['MAIL_FROM'] ?? 'noreply@yourdomain.com', $_ENV['MAIL_FROM_NAME'] ?? 'RealEstate');
                            $mail->addAddress($buyer['email'], $buyer['name']);

                            $mail->isHTML(true);

                            if ($newStatus === 'accepted') {
                                $mail->Subject = 'Your offer has been accepted!';
                                $mail->Body = "
                                    <h2>Congratulations!</h2>
                                    <p>Your offer on the property <strong>{$property['title']}</strong> has been <strong>accepted</strong> by the seller.</p>
                                    <p>The seller will contact you soon to proceed with the next steps.</p>
                                    <p>Thank you for using our service!</p>
                                ";
                            } elseif ($newStatus === 'rejected') {
                                $mail->Subject = 'Your offer has been declined';
                                $mail->Body = "
                                    <h2>Update on your offer</h2>
                                    <p>We regret to inform you that your offer on the property <strong>{$property['title']}</strong> was <strong>rejected</strong> by the seller.</p>
                                    <p>Feel free to continue browsing for other properties or submit new offers.</p>
                                    <p>Thank you for your interest!</p>
                                ";
                            }

                            $mail->send();
                            
                        } catch (Exception $e) {
                            error_log("Email error: {$mail->ErrorInfo}");
                            // Aquí podrías agregar manejo adicional del error si quieres
                        }
                    }

                    $_SESSION['success_message'] = $success;
                    header('Location: user.php#offers');
                    exit();
                } else {
                    $error = "Failed to update offer status";
                }
            }
        }
    }
}

// If we got here, there was an error
$_SESSION['error_message'] = $error ?: "Invalid request";
header('Location: user.php#offers');
exit();
