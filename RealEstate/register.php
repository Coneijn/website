<?php
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Subscription.php'; // You'll need to create this
require_once __DIR__ . '/leadconnector-integration.php';
session_start();
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

$errors = [];
$formData = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'password' => '',
    'plan' => 'monthly',
    'payment_method' => 'card'
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = array_merge($formData, $_POST);
    
    // Validation
    if (empty($formData['name'])) $errors['name'] = 'Name is required';
    if (empty($formData['email'])) {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email format';
    } elseif (User::getByEmail($formData['email'])) {
        $errors['email'] = 'Email already registered';
    }
    
    if (empty($formData['password'])) {
        $errors['password'] = 'Password is required';
    } elseif (strlen($formData['password']) < 8) {
        $errors['password'] = 'Password must be at least 8 characters';
    }
    
    if (empty($formData['agree_terms'])) {
        $errors['agree_terms'] = 'You must agree to the terms';
    }
    
    if (empty($errors)) {
         // Send to LeadConnector
            
            $leadConnectorData = [
                'email' => $formData['email'],
                'firstName' => explode(' ', $formData['name'], 2)[0],
                'lastName' => explode(' ', $formData['name'], 2)[1] ?? '',
                'phone' => $formData['phone'] ?? ''
            ];
            
            $lcResponse = sendToLeadConnector($leadConnectorData);
            
            if ($lcResponse && isset($lcResponse['contact']['id'])) {
                // Add FPSeller tag
                $tagResponse = addLeadConnectorTag($lcResponse['contact']['id'], 'FPSeller');
                
                if (!$tagResponse) {
                    error_log("Failed to add FPSeller tag for contact: " . $lcResponse['contact']['id']);
                }
            } elseif (!$lcResponse) {
                error_log("Failed to send to LeadConnector: " . print_r($leadConnectorData, true));
            }
        // Process registration and subscription
        $userId = User::create([
            'name' => $formData['name'],
            'email' => $formData['email'],
            'password' => $formData['password'],
            'phone' => $formData['phone'],
            'role' => 'subscriber'
        ]);
        
        if ($userId) {
            // Create trial subscription
            $subscriptionId = Subscription::createTrial($userId, $formData['plan']);
            
            if ($subscriptionId) {
                // Log user in and redirect
                $_SESSION['user'] = User::getById($userId);
                header('Location: index.php');
                exit();
            } else {
                $errors['general'] = 'Failed to create subscription. Please contact support.';
            }
        } else {
            $errors['general'] = 'Registration failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Real Estate Platform</title>
    <link rel="stylesheet" href="assets/style.css">
    
    <script src="assets/register.js"></script>
</head>
<body class="auth-page">
    <div class="auth-container register-container">
        <div class="auth-header">
            <h1>Start Your 30-Day Free Trial</h1>
            <p>No credit card required to start. Cancel anytime.</p>
        </div>
        
        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($errors['general']); ?></div>
        <?php endif; ?>
        
        <form method="POST" class="auth-form multi-step-form" id="registrationForm">
            <!-- Step 1: Account Information -->
            <div class="form-step active" data-step="1">
                <h2 class="step-title">Account Information</h2>
                
                <div class="form-group <?php echo isset($errors['name']) ? 'has-error' : ''; ?>">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($formData['name']); ?>" required>
                    <?php if (isset($errors['name'])): ?>
                        <span class="error-message"><?php echo htmlspecialchars($errors['name']); ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="form-group <?php echo isset($errors['email']) ? 'has-error' : ''; ?>">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($formData['email']); ?>" required>
                    <?php if (isset($errors['email'])): ?>
                        <span class="error-message"><?php echo htmlspecialchars($errors['email']); ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="form-group <?php echo isset($errors['password']) ? 'has-error' : ''; ?>">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                    <span class="form-hint">Minimum 8 characters</span>
                    <?php if (isset($errors['password'])): ?>
                        <span class="error-message"><?php echo htmlspecialchars($errors['password']); ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number (Optional)</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($formData['phone']); ?>">
                </div>
                
                <div class="step-actions">
                    <button type="button" class="action-button next-step" data-next="2">Continue</button>
                </div>
            </div>
            
            <!-- Step 2: Subscription Plan -->
            <div class="form-step" data-step="2">
                <h2 class="step-title">Choose Your Plan</h2>
                <p class="step-description">All plans include a 30-day free trial</p>
                
                <div class="plan-options">
                    <div class="plan-option <?php echo $formData['plan'] === 'monthly' ? 'selected' : ''; ?>">
                        <input type="radio" id="plan-monthly" name="plan" value="monthly" <?php echo $formData['plan'] === 'monthly' ? 'checked' : ''; ?>>
                        <label for="plan-monthly">
                            <h3>Monthly Plan</h3>
                            <div class="plan-price">$29<span>/month</span></div>
                            <ul class="plan-features">
                                <li>Full access to all properties</li>
                                <li>Advanced search filters</li>
                                <li>Saved searches</li>
                                <li>Priority support</li>
                            </ul>
                        </label>
                    </div>
                    
                    <div class="plan-option <?php echo $formData['plan'] === 'annual' ? 'selected' : ''; ?>">
                        <input type="radio" id="plan-annual" name="plan" value="annual" <?php echo $formData['plan'] === 'annual' ? 'checked' : ''; ?>>
                        <label for="plan-annual">
                            <h3>Annual Plan</h3>
                            <div class="plan-price">$299<span>/year</span></div>
                            <div class="plan-savings">Save $49 (16%)</div>
                            <ul class="plan-features">
                                <li>Everything in Monthly</li>
                                <li>2 months free</li>
                                <li>Exclusive market reports</li>
                            </ul>
                        </label>
                    </div>
                </div>
                
                <div class="step-actions">
                    <button type="button" class="action-button secondary prev-step" data-prev="1">Back</button>
                    <button type="button" class="action-button next-step" data-next="3">Continue</button>
                </div>
            </div>
            
            <!-- Step 3: Payment Information -->
            <div class="form-step" data-step="3">
                <h2 class="step-title">Payment Method</h2>
                <p class="step-description">Your card won't be charged until after your 30-day trial</p>
                
                <div class="payment-methods">
                    <div class="payment-method <?php echo $formData['payment_method'] === 'card' ? 'selected' : ''; ?>">
                        <input type="radio" id="payment-card" name="payment_method" value="card" <?php echo $formData['payment_method'] === 'card' ? 'checked' : ''; ?>>
                        <label for="payment-card">
                            <span class="payment-icon">💳</span>
                            <span>Credit/Debit Card</span>
                        </label>
                    </div>
                    
                    <div class="payment-method <?php echo $formData['payment_method'] === 'paypal' ? 'selected' : ''; ?>">
                        <input type="radio" id="payment-paypal" name="payment_method" value="paypal" <?php echo $formData['payment_method'] === 'paypal' ? 'checked' : ''; ?>>
                        <label for="payment-paypal">
                            <span class="payment-icon">🔵</span>
                            <span>PayPal</span>
                        </label>
                    </div>
                </div>
                
                <div class="card-details <?php echo $formData['payment_method'] !== 'card' ? 'hidden' : ''; ?>">
                    <div class="form-group">
                        <label for="card-number">Card Number</label>
                        <input type="text" id="card-number" name="card_number" placeholder="1234 5678 9012 3456">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="card-expiry">Expiry Date</label>
                            <input type="text" id="card-expiry" name="card_expiry" placeholder="MM/YY">
                        </div>
                        
                        <div class="form-group">
                            <label for="card-cvc">CVC</label>
                            <input type="text" id="card-cvc" name="card_cvc" placeholder="123">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="card-name">Name on Card</label>
                        <input type="text" id="card-name" name="card_name">
                    </div>
                </div>
                
                <div class="form-group terms-group <?php echo isset($errors['agree_terms']) ? 'has-error' : ''; ?>">
                    <input type="checkbox" id="agree_terms" name="agree_terms" <?php echo !empty($formData['agree_terms']) ? 'checked' : ''; ?>>
                    <label for="agree_terms">
                        I agree to the <a href="terms.php" target="_blank">Terms of Service</a> and 
                        <a href="privacy.php" target="_blank">Privacy Policy</a>. I understand that my subscription 
                        will automatically renew after the trial unless I cancel.
                    </label>
                    <?php if (isset($errors['agree_terms'])): ?>
                        <span class="error-message"><?php echo htmlspecialchars($errors['agree_terms']); ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="trial-notice">
                    <h3>30-Day Free Trial</h3>
                    <p>You won't be charged during your trial period. After 30 days, your subscription will automatically continue at the regular price.</p>
                </div>
                
                <div class="step-actions">
                    <button type="button" class="action-button secondary prev-step" data-prev="2">Back</button>
                    <button type="submit" class="action-button">Start Free Trial</button>
                </div>
            </div>
        </form>
        
        <div class="auth-footer">
            <p>Already have an account? <a href="login.php">Sign in</a></p>
        </div>
    </div>
    
</body>
</html>