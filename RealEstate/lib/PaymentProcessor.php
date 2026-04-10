<?php
require_once __DIR__ . '/../vendor/autoload.php'; // Composer autoload
require_once __DIR__ . '/../config.php';

class PaymentProcessor {
    private $stripeSecretKey;
    
    public function __construct() {
        $this->stripeSecretKey = STRIPE_SECRET_KEY; // Defined in config.php
        \Stripe\Stripe::setApiKey($this->stripeSecretKey);
    }
    
    // Create a Stripe customer
    public function createCustomer($userData, $paymentMethodId = null) {
        try {
            $customerData = [
                'email' => $userData['email'],
                'name' => $userData['name'],
                'phone' => $userData['phone'] ?? null,
                'metadata' => [
                    'user_id' => $userData['id']
                ]
            ];
            
            if ($paymentMethodId) {
                $customerData['payment_method'] = $paymentMethodId;
                $customerData['invoice_settings'] = [
                    'default_payment_method' => $paymentMethodId
                ];
            }
            
            $customer = \Stripe\Customer::create($customerData);
            
            return [
                'success' => true,
                'customer_id' => $customer->id
            ];
        } catch (\Stripe\Exception\ApiErrorException $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    // Create a subscription in Stripe
    public function createSubscription($customerId, $planType, $trialDays = 30) {
        try {
            $priceId = $planType === 'annual' ? STRIPE_ANNUAL_PLAN_ID : STRIPE_MONTHLY_PLAN_ID;
            
            $subscription = \Stripe\Subscription::create([
                'customer' => $customerId,
                'items' => [[
                    'price' => $priceId,
                ]],
                'payment_behavior' => 'default_incomplete',
                'expand' => ['latest_invoice.payment_intent'],
                'trial_period_days' => $trialDays,
                'metadata' => [
                    'plan_type' => $planType
                ]
            ]);
            
            return [
                'success' => true,
                'subscription_id' => $subscription->id,
                'client_secret' => $subscription->latest_invoice->payment_intent->client_secret,
                'current_period_end' => date('Y-m-d H:i:s', $subscription->current_period_end)
            ];
        } catch (\Stripe\Exception\ApiErrorException $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    // Handle webhook events from Stripe
    public function handleWebhook() {
        $payload = @file_get_contents('php://input');
        $sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'];
        $event = null;
        
        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload, $sig_header, STRIPE_WEBHOOK_SECRET
            );
        } catch(\UnexpectedValueException $e) {
            // Invalid payload
            http_response_code(400);
            exit();
        } catch(\Stripe\Exception\SignatureVerificationException $e) {
            // Invalid signature
            http_response_code(400);
            exit();
        }
        
        // Handle the event
        switch ($event->type) {
            case 'invoice.payment_succeeded':
                $invoice = $event->data->object;
                $this->handlePaymentSucceeded($invoice);
                break;
                
            case 'invoice.payment_failed':
                $invoice = $event->data->object;
                $this->handlePaymentFailed($invoice);
                break;
                
            case 'customer.subscription.deleted':
                $subscription = $event->data->object;
                $this->handleSubscriptionDeleted($subscription);
                break;
                
            // Add more events as needed
        }
        
        http_response_code(200);
    }
    
    private function handlePaymentSucceeded($invoice) {
        // Update subscription in database
        $subscriptionId = $invoice->subscription;
        $periodEnd = date('Y-m-d H:i:s', $invoice->lines->data[0]->period->end);
        
        Subscription::activatePaidSubscription($subscriptionId, $periodEnd);
        
        // Send confirmation email to user
        // ...
    }
    
    private function handlePaymentFailed($invoice) {
        // Update subscription status to past_due
        $subscriptionId = $invoice->subscription;
        // ... update database
        
        // Send notification to user
        // ...
    }
    
    private function handleSubscriptionDeleted($subscription) {
        // Mark subscription as canceled in database
        $endsAt = $subscription->cancel_at ? date('Y-m-d H:i:s', $subscription->cancel_at) : null;
        Subscription::cancel($subscription->metadata->subscription_id, $endsAt);
    }
}
?>