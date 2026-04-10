<?php
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Property.php'; // You'll need to create this
require_once __DIR__ . '/models/Offer.php';    // You'll need to create this

session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

$user = $_SESSION['user'];
$success = '';
$error = '';

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];
    
    // Verify current password
    if (!User::verify($user->email, $currentPassword)) {
        $error = "Current password is incorrect";
    } elseif ($newPassword !== $confirmPassword) {
        $error = "New passwords don't match";
    } elseif (strlen($newPassword) < 8) {
        $error = "Password must be at least 8 characters";
    } else {
        // Update password
        if (User::updatePassword($user->id, $newPassword)) {
            $success = "Password updated successfully";
        } else {
            $error = "Failed to update password";
        }
    }
}

// Get user's posted properties
$postedProperties = Property::getByUserId($user->id);

// Get offers received on user's properties
$receivedOffers = Offer::getReceivedOffers($user->id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account | Real Estate Platform</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        
    </style>
    <head>
    <!-- Other meta tags -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
</head>
<bodyz>
    <div class="top-bar">
        <a href="index.php" class="logo">FP Leads</a>
        <div class="user-menu">
            <span><?php echo htmlspecialchars($user->name); ?></span>
            <div class="user-avatar">
                <?php echo strtoupper(substr($user->name, 0, 1)); ?>
            </div>
        </div>
    </div>
    
    <div class="main-container">
        <!-- Sidebar/Navigation -->
        <div class=" user-sidebar">
            <div class="user-profile">
                <div class="user-avatar large">
                    <?php echo strtoupper(substr($user->name, 0, 1)); ?>
                </div>
                <h3><?php echo htmlspecialchars($user->name); ?></h3>
                <p><?php echo htmlspecialchars($user->email); ?></p>
                <p><?php echo htmlspecialchars($user->phone); ?></p>
            </div>
            
            <nav class="user-nav">
    <a href="#profile" class="nav-link active">My Profile</a>
    <a href="#properties" class="nav-link">My Properties</a>
    <a href="#offers" class="nav-link">Received Offers</a>
    <a href="#closed-deals" class="nav-link">Closed Deals</a>
    <a href="logout.php" class="nav-link2">Logout</a>
</nav>
        </div>
        
        <!-- Main Content -->
        <div class="content-area user-content">
            <!-- Profile Section -->
<section id="profile" class="content-section active">
    <div class="section-header">
        <h2>Profile Settings</h2>
    </div>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <div class="profile-section">
        <div class="form-card">
            <h3>Account Information</h3>
            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user->name); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user->email); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user->phone); ?>">
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="action-button">Update Profile</button>
                </div>
            </form>
        </div>
        
        <div class="form-card">
            <h3>Change Password</h3>
            <form method="POST" class="auth-form">
                <input type="hidden" name="change_password" value="1">
                
                <div class="form-group <?php echo isset($error) && strpos($error, 'Current password') !== false ? 'has-error' : ''; ?>">
                    <label for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password" required>
                </div>
                
                <div class="form-group <?php echo isset($error) && strpos($error, 'New passwords') !== false ? 'has-error' : ''; ?>">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" required>
                    <span class="form-hint">Minimum 8 characters</span>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="action-button">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</section>
<!-- Properties Section -->
<section id="properties" class="content-section">
    <div class="section-header">
        <h2>My Properties</h2>
        <a href="add-property.php" class="action-button prop">
            <i class="fas fa-plus"></i> Add New Property
        </a>
    </div>
    
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Property</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Date Posted</th>
                    <th style="width: 200px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($postedProperties)): ?>
                    <tr>
                        <td colspan="5" class="empty-message">You haven't posted any properties yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($postedProperties as $property): ?>
                        <tr>
                            <td>
                                <a href="property.php?id=<?php echo $property['id']; ?>" class="property-link">
                                    <?php echo htmlspecialchars($property['title']); ?>
                                </a>
                                <div class="property-address">
                                    <?php echo htmlspecialchars($property['address']); ?>
                                </div>
                            </td>
                            <td>$<?php echo number_format($property['price']); ?></td>
                            <td>
                                <span class="status-badge <?php echo $property['active'] ? 'active' : 'inactive'; ?>">
                                    <?php echo $property['active'] ? 'Available' : 'Unavailable'; ?>
                                </span>
                            </td>
                            <td><?php echo date('M j, Y', strtotime($property['created_at'])); ?></td>
                            <td class="actions" style="white-space: nowrap;">
                                <?php if ($property['active']): ?>
                                    <div class="actions-buttons" style="display: flex; gap: 10px;">
                                        <!-- View -->
                                        <a href="property.php?id=<?php echo $property['id']; ?>" 
                                           class="action-icon" 
                                           title="View"
                                           style="color: #3498db; font-size: 16px;">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        <!-- Add Photos -->
                                        <a href="add-photos.php?property_id=<?php echo $property['id']; ?>" 
                                           class="action-icon" 
                                           title="Add Photos"
                                           style="color: #3498db; font-size: 16px;">
                                            <i class="fas fa-camera"></i>
                                        </a>
                                        
                                        <!-- Toggle Availability -->
                                        <form method="POST" action="toggle-availability.php" class="inline-form">
                                            <input type="hidden" name="property_id" value="<?php echo $property['id']; ?>">
                                            <button onclick="return confirm('Are you sure? This cannot be undone.')" type="submit" 
                                                    class="action-icon" 
                                                    title="Close Deal"
                                                    style="color: #e74c3c; font-size: 16px; background: none; border: none; padding: 0; cursor: pointer;">
                                                <i class="fas fa-times-circle"></i>
                                            </button  >
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <span class="inactive-message" style="color: #999; font-style: italic;">
                                        Property Inactive
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

            <!-- Offers Section -->
            <section id="offers" class="content-section">
                <div class="section-header">
                    <h2>Received Offers</h2>
                </div>
                
                <div class="offers-container">
                    <?php if (empty($receivedOffers)): ?>
                        <div class="empty-message">You haven't received any offers yet.</div>
                    <?php else: ?>
                        <?php foreach ($receivedOffers as $offer): ?>
                            <div class="offer-card">
                                <div class="offer-header">
                                    <h3>
                                        <a href="property.php?id=<?php echo $offer['property_id']; ?>">
                                            <?php echo htmlspecialchars($offer['property_title']); ?>
                                        </a>
                                    </h3>
                                    <span class="offer-date"><?php echo date('M j, Y g:i a', strtotime($offer['created_at'])); ?></span>
                                </div>
                                
                                <div class="offer-details">
                                    <div class="offer-amount">
                                        <strong>Offer Amount:</strong> 
                                        $<?php echo number_format($offer['amount']); ?>
                                        <?php if ($offer['property_price'] > 0): ?>
                                            (<?php echo round(($offer['amount'] / $offer['property_price']) * 100); ?>% of asking price)
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="offer-meta">
                                        <div class="buyer-info">
                                            <strong>From:</strong> 
                                            <?php echo htmlspecialchars($offer['buyer_name']); ?>
                                            <?php if ($offer['buyer_phone']): ?>
                                                | <a href="tel:<?php echo htmlspecialchars($offer['buyer_phone']); ?>">
                                                    <?php echo htmlspecialchars($offer['buyer_phone']); ?>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="offer-status">
                                            <strong>Status:</strong>
                                            <span class="status-badge <?php echo strtolower($offer['status']); ?>">
                                                <?php echo htmlspecialchars($offer['status']); ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="offer-message">
                                        <strong>Message:</strong>
                                        <p><?php echo nl2br(htmlspecialchars($offer['message'])); ?></p>
                                    </div>
                                </div>
                                
                                <div class="offer-actions">
                                    <?php if ($offer['status'] === 'pending'): ?>
                                        <form method="POST" action="process-offer.php" class="inline-form">
                                            <input type="hidden" name="offer_id" value="<?php echo $offer['id']; ?>">
                                            <input type="hidden" name="action" value="accept">
                                            <button onclick="return confirm('Are you sure? This cannot be undone.')" type="submit" class="action-button small success">
                                                <i class="fas fa-check"></i> Accept
                                            </button>
                                        </form>
                                        
                                        <form method="POST" action="process-offer.php" class="inline-form">
                                            <input type="hidden" name="offer_id" value="<?php echo $offer['id']; ?>">
                                            <input type="hidden" name="action" value="reject">
                                            <button onclick="return confirm('Are you sure? This cannot be undone.')" type="submit" class="action-button small secondary">
                                                <i class="fas fa-times"></i> Reject
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    
                                    <a href="contact.php?user_id=<?php echo $offer['buyer_id']; ?>&property_id=<?php echo $offer['property_id']; ?>" class="action-button small">
                                        <i class="fas fa-envelope"></i> Contact Buyer
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
            
            <!-- Closed Deals Section -->
<section id="closed-deals" class="content-section">
    <div class="section-header">
        <h2>Closed Deals</h2>
    </div>
    
    <div class="closed-deals-container">
        <?php 
        // Get accepted offers
        $closedDeals = array_filter($receivedOffers, function($offer) {
            return $offer['status'] === 'accepted';
        });
        
        if (empty($closedDeals)): ?>
            <div class="empty-message">You haven't closed any deals yet.</div>
        <?php else: ?>
            <?php foreach ($closedDeals as $deal): ?>
                <div class="deal-card">
                    <div class="deal-header">
                        <h3>
                            <a href="property.php?id=<?php echo $deal['property_id']; ?>">
                                <?php echo htmlspecialchars($deal['property_title']); ?>
                            </a>
                        </h3>
                        <span class="deal-date">Closed on <?php echo date('M j, Y', strtotime($deal['updated_at'])); ?></span>
                    </div>
                    
                    <div class="deal-details">
                        <div class="deal-amount">
                            <strong>Final Price:</strong> 
                            $<?php echo number_format($deal['amount']); ?>
                        </div>
                        
                        <div class="deal-meta">
                            <div class="buyer-info">
                                <strong>Buyer:</strong> 
                                <?php echo htmlspecialchars($deal['buyer_name']); ?>
                                <?php if ($deal['buyer_email']): ?>
                                    | <a href="mailto:<?php echo htmlspecialchars($deal['buyer_email']); ?>">
                                        <?php echo htmlspecialchars($deal['buyer_email']); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="deal-actions">
                        <a href="generate_agreement.php?offer_id=<?php echo $deal['id']; ?>" class="action-button">
                            <i class="fas fa-file-contract"></i> Download Purchase Agreement
                        </a>
                         <a href="generate_asignment.php?offer_id=<?php echo $deal['id']; ?>" class="action-button">
                            <i class="fas fa-file-contract"></i> Download Asignment of contract
                        </a>
                        <a href="contact.php?user_id=<?php echo $deal['buyer_id']; ?>&property_id=<?php echo $deal['property_id']; ?>" class="action-button secondary">
                            <i class="fas fa-envelope"></i> Contact Buyer
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
        </div>
    </div>
    
    <script src="assets/user.js"></script>
</body>
</html>