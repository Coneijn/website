<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/Subscription.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../lib/PaymentProcessor.php';

// Get subscriptions needing processing
$subscriptions = Subscription::getSubscriptionsNeedingProcessing();

foreach ($subscriptions as $sub) {
    if ($sub['status'] === 'trialing' && strtotime($sub['trial_ends_at']) <= time()) {
        // Trial ending - attempt to charge
        $processor = new PaymentProcessor();
        $result = $processor->createSubscription(
            $sub['stripe_customer_id'],
            $sub['plan_type'],
            0 // No trial period
        );
        
        if ($result['success']) {
            // Update subscription in database
            Subscription::activatePaidSubscription(
                $sub['id'],
                $result['subscription_id'],
                date('Y-m-d H:i:s'),
                $result['current_period_end']
            );
            
            // Send success email
            // ...
        } else {
            // Handle payment failure
            // ...
        }
    } elseif ($sub['status'] === 'active') {
        // Subscription renewal - handled by Stripe webhooks
        // Could send reminder emails here
    }
}

echo "Processed " . count($subscriptions) . " subscriptions\n";
?>