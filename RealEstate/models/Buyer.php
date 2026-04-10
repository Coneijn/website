<?php
require_once __DIR__ . '/../config.php';

class Buyer {
    /**
     * Get buyer by ID
     * 
     * @param int $buyerId The ID of the buyer
     * @return array|null Buyer data or null if not found
     */
    public static function getById($buyerId) {
        $conn = getDBConnection();
        
        $query = "SELECT id, name, email, phone FROM buyers WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $buyerId);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $buyer = $result->fetch_assoc();
        
        $stmt->close();
        $conn->close();
        
        return $buyer ? $buyer : null;
    }
    
    // Add other buyer-related methods as needed
}