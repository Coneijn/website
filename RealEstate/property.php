<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/env-loader.php';
require_once __DIR__ . '/models/Property.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Offer.php';
require_once __DIR__ . '/leadconnector-integration.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Get property ID from URL
$propertyId = $_GET['id'] ?? null;

if (!$propertyId) {
    header('Location: index.php');
    exit();
}

// Get property details
$property = Property::getById($propertyId);

if (!$property) {
    header('Location: index.php?error=Property not found');
    exit();
}

// Handle offer submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_offer'])) {
    $buyerName  = htmlspecialchars(strip_tags($_POST['buyer_name']));
    $buyerEmail = htmlspecialchars(strip_tags($_POST['buyer_email']));
    $buyerPhone = htmlspecialchars(strip_tags($_POST['buyer_phone']));
    $amount     = floatval($_POST['amount']);
    $message    = htmlspecialchars(strip_tags($_POST['message']));
    
    $errors = [];

    if (empty($buyerName)) {
        $errors[] = "Full name is required";
    }

    if (empty($buyerEmail) || !filter_var($buyerEmail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }

    if (empty($buyerPhone)) {
        $errors[] = "Phone number is required";
    }

    if ($amount <= 0) {
        $errors[] = "Offer amount must be positive";
    }

    if (empty($errors)) {
         // First, try to send to LeadConnector
        $leadConnectorData = [
            'email' => $buyerEmail,
            'firstName' => explode(' ', $buyerName, 2)[0],
            'lastName' => explode(' ', $buyerName, 2)[1] ?? '',
            'phone' => $buyerPhone
        ];
        
       
    $lcResponse = sendToLeadConnector($leadConnectorData);
    
    if ($lcResponse && isset($lcResponse['contact']['id'])) {
        // Add FPBuyer tag if contact was created successfully
        $tagResponse = addLeadConnectorTag($lcResponse['contact']['id'], 'FPBuyer');
        
        if (!$tagResponse) {
            error_log("Failed to add FPBuyer tag for contact: " . $lcResponse['contact']['id']);
        }
    } elseif (!$lcResponse) {
        error_log("Failed to send to LeadConnector: " . print_r($leadConnectorData, true));
    }
        
        $buyerId = Offer::getOrCreateBuyer($buyerName, $buyerEmail, $buyerPhone);

        if ($buyerId) {
            $offerId = Offer::create($propertyId, $buyerId, $amount, $message);

            if ($offerId) {
                require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
                require_once __DIR__ . '/PHPMailer/src/SMTP.php';
                require_once __DIR__ . '/PHPMailer/src/Exception.php';

                $seller = User::getById($property['user_id']);

                if ($seller && !empty($seller->email)) {
                    $mail = new PHPMailer(true);
                    try {
                        $mail->isSMTP();
                        $mail->Host       = $_ENV['MAIL_HOST'];
                        $mail->SMTPAuth   = true;
                        $mail->Username   = $_ENV['MAIL_USERNAME'];
                        $mail->Password   = $_ENV['MAIL_PASSWORD'];
                        $mail->SMTPSecure = $_ENV['MAIL_ENCRYPTION'];
                        $mail->Port       = $_ENV['MAIL_PORT'];

                        $mail->setFrom($_ENV['MAIL_FROM'], $_ENV['MAIL_FROM_NAME']);
                        $mail->addAddress($seller->email, $seller->name);

                        $mail->isHTML(true);
                        $mail->Subject = 'New offer received for your property';
                        $mail->Body = "
                            <h2>You have received a new offer</h2>
                            <p><strong>Property:</strong> {$property['title']}</p>
                            <p><strong>Buyer:</strong> {$buyerName}</p>
                            <p><strong>Email:</strong> {$buyerEmail}</p>
                            <p><strong>Phone:</strong> {$buyerPhone}</p>
                            <p><strong>Offered amount:</strong> $" . number_format($amount, 2) . "</p>
                            <p><strong>Message:</strong> " . nl2br($message) . "</p>
                        ";

                        $mail->send();
                        $success = "Your offer has been submitted successfully! The seller has been notified.";
                    } catch (Exception $e) {
                        error_log("Email error: {$mail->ErrorInfo}");
                        $success = "Your offer was submitted, but we couldn¡¯t notify the seller via email.";
                    }
                }
            } else {
                $error = "Failed to submit offer. Please try again.";
            }
        } else {
            $error = "Failed to create buyer record. Please try again.";
        }
    } else {
        $error = implode("<br>", $errors);
    }
}

require __DIR__ . '/header.php';
?>


<head>
    <!-- Other meta tags --><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<div class="property-detail-container">
    <div class="property-gallery">
        <?php if (!empty($property['images'])): ?>
            <div class="main-image">
                <img src="<?= htmlspecialchars($property['images'][0]['url']) ?>" alt="<?= htmlspecialchars($property['title']) ?>">
            </div>
            <div class="thumbnail-container">
                <?php foreach ($property['images'] as $image): ?>
                    <div class="thumbnail">
                        <img src="<?= htmlspecialchars($image['url']) ?>" alt="<?= htmlspecialchars($property['title']) ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="property-info">
        <h1><?= htmlspecialchars($property['title']) ?></h1>
       <div class="property-meta">
    <span><i class="fas fa-map-marker-alt"></i> 
        <?= htmlspecialchars($property['city'] . ', ' . $property['state'] . ' ' . $property['zip_code']) ?>
        <button id="viewFullAddress" class="view-address-button">View full address</button>
        <span id="fullAddress" style="display:none;"><?= htmlspecialchars($property['address']) ?></span>
    </span>
    <span><i class="fas fa-dollar-sign"></i> <?= number_format($property['price']) ?></span>
    <span><i class="fas fa-ruler-combined"></i> <?= number_format($property['size']) ?> sq ft</span>
    <span><i class="fas fa-bed"></i> <?= $property['bedrooms'] ?> beds</span>
    <span><i class="fas fa-bath"></i> <?= $property['bathrooms'] ?> baths</span>
</div>
        
        <div class="property-description">
            <h2>Description</h2>
            <p><?= nl2br(htmlspecialchars($property['description'])) ?></p>
        </div>
        
        <div class="property-features">
            <h2>Features</h2>
            <ul>
                <?php foreach ($property['features'] as $feature): ?>
                    <li><i class="fas <?= htmlspecialchars($feature['icon']) ?>"></i> <?= htmlspecialchars($feature['name']) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        
        <!-- Make Offer Button -->
        <div class="make-offer-button-container">
            <button id="openOfferModal" class="action-button">Make an Offer</button>
        </div>
    </div>
</div>

<!-- Offer Modal -->
<div id="offerModal" class="modal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php else: ?>
            <h2>Make an Offer</h2>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            
            <div class="offer-disclaimer">
                <p><strong>Important:</strong> By submitting an offer, you acknowledge that this is a serious offer to purchase the property. 
                The seller may accept your offer, which could lead to a legally binding agreement. Please ensure all information is accurate.</p>
            </div>
            
            <form method="POST" action="property.php?id=<?= $propertyId ?>">
                <div class="form-group">
                    <label for="buyer_name">Full Name</label>
                    <input type="text" id="buyer_name" name="buyer_name" required>
                </div>
                
                <div class="form-group">
                    <label for="buyer_email">Email Address</label>
                    <input type="email" id="buyer_email" name="buyer_email" required>
                </div>
                
                <div class="form-group">
                    <label for="buyer_phone">Phone Number</label>
                    <input type="tel" id="buyer_phone" name="buyer_phone" required>
                </div>
                
                <div class="form-group">
                    <label for="amount">Your Offer ($)</label>
                    <input type="number" id="amount" name="amount" min="1" step="0.01" required>
                </div>
                
                <div class="form-group">
                    <label for="message">Additional Message (Optional)</label>
                    <textarea id="message" name="message" rows="4"></textarea>
                </div>
                
                <button type="submit" name="submit_offer" class="action-button">Submit Offer</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<style>
.view-address-button {
    background: none;
    border: none;
    color: #0066cc;
    text-decoration: underline;
    cursor: pointer;
    padding: 0;
    margin-left: 5px;
    font-size: 14px;
}

.view-address-button:hover {
    color: #004499;
}
    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.4);
    }
    
    .modal-content {
        background-color: #fefefe;
        margin: 10% auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
        max-width: 600px;
        border-radius: 5px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .close-modal {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
    }
    
    .close-modal:hover {
        color: black;
    }
    
    .make-offer-button-container {
        margin: 30px 0;
        text-align: center;
    }
</style>

<script>
    // Modal functionality
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('offerModal');
        const btn = document.getElementById('openOfferModal');
        const span = document.querySelector('.close-modal');
        
        // Open modal when button is clicked
        btn.onclick = function() {
            modal.style.display = 'block';
        }
        
        // Close modal when X is clicked
        span.onclick = function() {
            modal.style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
        
        // If there's an error or success message, show the modal automatically
        <?php if (isset($error) || isset($success)): ?>
            modal.style.display = 'block';
        <?php endif; ?>
    });
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const viewAddressBtn = document.getElementById('viewFullAddress');
    const fullAddressSpan = document.getElementById('fullAddress');
    
    if (viewAddressBtn && fullAddressSpan) {
        viewAddressBtn.addEventListener('click', function() {
            // Show disclaimer alert
            const accepted = confirm('DISCLAIMER: This address information is provided for legitimate property inquiry purposes only. Any misuse of this information may result in legal action and fines. Do you agree to use this information appropriately?');
            
            if (accepted) {
                // Show full address and hide the button
                fullAddressSpan.style.display = 'inline';
                viewAddressBtn.style.display = 'none';
                
                // Optional: Add the full address before the hidden span for better flow
                fullAddressSpan.insertAdjacentHTML('beforebegin', '<br>Full address: ');
            }
        });
    }
});
document.addEventListener('DOMContentLoaded', function() {
    // Get all thumbnail elements and the main image container
    const thumbnails = document.querySelectorAll('.thumbnail img');
    const mainImage = document.querySelector('.main-image img');

    // Add click event listener to each thumbnail
    thumbnails.forEach(thumbnail => {
        thumbnail.addEventListener('click', function() {
            // When a thumbnail is clicked:
            
            // 1. Get the clicked thumbnail's image source
            const newSrc = this.src;
            
            // 2. Get the current main image source (for smooth transition)
            const oldSrc = mainImage.src;
            
            // 3. Apply fade-out effect
            mainImage.style.opacity = '0';
            
            // 4. After fade-out completes, change the image source
            setTimeout(() => {
                mainImage.src = newSrc;
                
                // 5. Apply fade-in effect
                mainImage.style.opacity = '1';
                
                // Optional: Update alt text if needed
                mainImage.alt = this.alt;
            }, 200); // This timeout matches the CSS transition duration
            
            // Optional: Highlight the active thumbnail
            thumbnails.forEach(t => t.parentElement.classList.remove('active-thumbnail'));
            this.parentElement.classList.add('active-thumbnail');
        });
    });
    
    // Initialize the first thumbnail as active
    if (thumbnails.length > 0) {
        thumbnails[0].parentElement.classList.add('active-thumbnail');
    }
});
</script>
<?php
require __DIR__ . '/footer.php';
?>