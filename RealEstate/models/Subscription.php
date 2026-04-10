<?php
require_once __DIR__ . '/../config.php';

class Subscription {
    // Create a new trial subscription
    public static function createTrial($userId, $planType) {
        $conn = getDBConnection();
        
        $trialEndDate = date('Y-m-d H:i:s', strtotime('+30 days'));
        
        $query = "INSERT INTO subscriptions (user_id, plan_type, status, trial_ends_at, created_at, updated_at) 
                 VALUES (?, ?, 'trialing', ?, NOW(), NOW())";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('iss', $userId, $planType, $trialEndDate);
        
        $result = $stmt->execute();
        $subscriptionId = $stmt->insert_id;
        
        $stmt->close();
        $conn->close();
        
        return $result ? $subscriptionId : false;
    }
    
    // Get subscription by user ID
    public static function getByUserId($userId) {
        $conn = getDBConnection();
        
        $query = "SELECT * FROM subscriptions WHERE user_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $subscription = $result->fetch_assoc();
        
        $stmt->close();
        $conn->close();
        
        return $subscription;
    }
    
    // Update subscription payment method
    public static function updatePaymentMethod($subscriptionId, $paymentMethod, $paymentDetails) {
        $conn = getDBConnection();
        
        $query = "UPDATE subscriptions SET 
                 payment_method = ?, 
                 stripe_customer_id = ?,
                 updated_at = NOW()
                 WHERE id = ?";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('ssi', 
            $paymentMethod,
            $paymentDetails['stripe_customer_id'],
            $subscriptionId
        );
        
        $result = $stmt->execute();
        
        $stmt->close();
        $conn->close();
        
        return $result;
    }
    
    // Activate paid subscription after trial
    public static function activatePaidSubscription($subscriptionId, $stripeSubscriptionId, $periodStart, $periodEnd) {
        $conn = getDBConnection();
        
        $query = "UPDATE subscriptions SET 
                 status = 'active',
                 stripe_subscription_id = ?,
                 current_period_start = ?,
                 current_period_end = ?,
                 updated_at = NOW()
                 WHERE id = ?";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('sssi', 
            $stripeSubscriptionId,
            $periodStart,
            $periodEnd,
            $subscriptionId
        );
        
        $result = $stmt->execute();
        
        $stmt->close();
        $conn->close();
        
        return $result;
    }
    
    // Cancel subscription
    public static function cancel($subscriptionId, $endsAt = null) {
        $conn = getDBConnection();
        
        $query = "UPDATE subscriptions SET 
                 status = 'canceled',
                 canceled_at = NOW(),
                 ends_at = ?,
                 updated_at = NOW()
                 WHERE id = ?";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('si', $endsAt, $subscriptionId);
        
        $result = $stmt->execute();
        
        $stmt->close();
        $conn->close();
        
        return $result;
    }
    
    // Check if user has active subscription
    public static function isActive($userId) {
        $conn = getDBConnection();
        
        $query = "SELECT id FROM subscriptions 
                 WHERE user_id = ? 
                 AND status IN ('trialing', 'active')
                 AND (ends_at IS NULL OR ends_at > NOW())";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $hasActive = $result->num_rows > 0;
        
        $stmt->close();
        $conn->close();
        
        return $hasActive;
    }
    
    // Get all subscriptions that need processing (for cron jobs)
    public static function getSubscriptionsNeedingProcessing() {
        $conn = getDBConnection();
        
        // Get subscriptions where trial is ending in next 3 days or period is ending
        $query = "SELECT s.*, u.email, u.name 
                 FROM subscriptions s
                 JOIN users u ON s.user_id = u.id
                 WHERE (s.status = 'trialing' AND s.trial_ends_at BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 3 DAY))
                 OR (s.status = 'active' AND s.current_period_end BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 3 DAY))";
        
        $result = $conn->query($query);
        $subscriptions = [];
        
        while ($row = $result->fetch_assoc()) {
            $subscriptions[] = $row;
        }
        
        $conn->close();
        return $subscriptions;
    }
}
?>