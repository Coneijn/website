<?php
// Load all required files FIRST before session_start()
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/models/User.php';  // Load User class first
require_once __DIR__ . '/models/Property.php';

// Now start the session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['property_id'])) {
    $propertyId = (int)$_POST['property_id'];
    $property = Property::getById($propertyId);
    
    // Verify the property belongs to the logged-in user
    if ($property && isset($property['user_id']) && $_SESSION['user']->id == $property['user_id']) {
        $newStatus = !$property['active']; // Toggle status
        
        // Update status in database
        if (Property::updateStatus($propertyId, $newStatus)) {
            $_SESSION['success'] = "Property status updated successfully";
        } else {
            $_SESSION['error'] = "Failed to update property status";
        }
    } else {
        $_SESSION['error'] = "You don't have permission to update this property";
    }
}

header('Location: user.php#properties');
exit();