<?php
require_once __DIR__ . '/../config.php';

class Offer {
    /**
     * Get offers received on user's properties
     * 
     * @param int $userId The ID of the property owner
     * @return array Array of offer data
     */
    public static function getReceivedOffers($userId) {
        $conn = getDBConnection();
        
        $query = "SELECT o.id, o.amount, o.message, o.status, o.created_at, o.updated_at,
                 p.id AS property_id, p.title AS property_title, p.price AS property_price,
                 b.id AS buyer_id, b.name AS buyer_name, b.email AS buyer_email, b.phone AS buyer_phone
                 FROM offers o
                 JOIN properties p ON o.property_id = p.id
                 JOIN buyers b ON o.buyer_id = b.id
                 WHERE p.user_id = ?
                 ORDER BY o.created_at DESC";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $offers = [];
        
        while ($row = $result->fetch_assoc()) {
            $offers[] = $row;
        }
        
        $stmt->close();
        $conn->close();
        
        return $offers;
    }
    public static function rejectOtherOffers($propertyId, $acceptedOfferId) {
    $db = Database::getConnection();
    $stmt = $db->prepare("UPDATE offers SET status = 'rejected' WHERE property_id = ? AND id != ? AND status = 'pending'");
    return $stmt->execute([$propertyId, $acceptedOfferId]);
}

    /**
     * Get offers made by a buyer
     * 
     * @param int $buyerId The ID of the buyer who made offers
     * @return array Array of offer data
     */
    public static function getMadeOffers($buyerId) {
        $conn = getDBConnection();
        
        $query = "SELECT o.id, o.amount, o.message, o.status, o.created_at, o.updated_at,
                 p.id AS property_id, p.title AS property_title, p.price AS property_price,
                 u.id AS seller_id, u.name AS seller_name, u.email AS seller_email, u.phone AS seller_phone
                 FROM offers o
                 JOIN properties p ON o.property_id = p.id
                 JOIN users u ON p.user_id = u.id
                 WHERE o.buyer_id = ?
                 ORDER BY o.created_at DESC";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $buyerId);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $offers = [];
        
        while ($row = $result->fetch_assoc()) {
            $offers[] = $row;
        }
        
        $stmt->close();
        $conn->close();
        
        return $offers;
    }
    
    /**
     * Create a new offer
     * 
     * @param int $propertyId The property ID
     * @param int $buyerId The buyer ID making the offer
     * @param float $amount Offer amount
     * @param string $message Optional message
     * @return int|bool The new offer ID or false on failure
     */
    public static function create($propertyId, $buyerId, $amount, $message = '') {
        $conn = getDBConnection();
        
        $query = "INSERT INTO offers (property_id, buyer_id, amount, message, status)
                 VALUES (?, ?, ?, ?, 'pending')";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('iids', $propertyId, $buyerId, $amount, $message);
        $result = $stmt->execute();
        $offerId = $stmt->insert_id;
        
        $stmt->close();
        $conn->close();
        
        return $result ? $offerId : false;
    }
    
    /**
     * Update offer status
     * 
     * @param int $offerId The offer ID
     * @param string $status New status ('pending', 'accepted', 'rejected')
     * @return bool True on success, false on failure
     */
    public static function updateStatus($offerId, $status) {
        if (!in_array($status, ['pending', 'accepted', 'rejected'])) {
            return false;
        }
        
        $conn = getDBConnection();
        
        $query = "UPDATE offers SET 
                 status = ?,
                 updated_at = CURRENT_TIMESTAMP
                 WHERE id = ?";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('si', $status, $offerId);
        $result = $stmt->execute();
        
        $stmt->close();
        $conn->close();
        
        return $result;
    }
    
    /**
     * Get offer by ID
     * 
     * @param int $offerId The offer ID
     * @return array|null Offer data or null if not found
     */
    public static function getById($offerId) {
        $conn = getDBConnection();
        
        $query = "SELECT o.*, 
                 p.title AS property_title, p.address AS property_address, p.user_id AS property_owner_id,
                 b.name AS buyer_name, b.email AS buyer_email, b.phone AS buyer_phone
                 FROM offers o
                 JOIN properties p ON o.property_id = p.id
                 JOIN buyers b ON o.buyer_id = b.id
                 WHERE o.id = ?";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $offerId);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $offer = $result->fetch_assoc();
        
        $stmt->close();
        $conn->close();
        
        return $offer ? $offer : null;
    }
    
    /**
     * Check if buyer has made an offer on a property
     * 
     * @param int $buyerId The buyer ID
     * @param int $propertyId The property ID
     * @return bool True if offer exists, false otherwise
     */
    public static function hasBuyerOffered($buyerId, $propertyId) {
        $conn = getDBConnection();
        
        $query = "SELECT id FROM offers 
                 WHERE buyer_id = ? AND property_id = ?";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('ii', $buyerId, $propertyId);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $hasOffer = $result->num_rows > 0;
        
        $stmt->close();
        $conn->close();
        
        return $hasOffer;
    }
    
    /**
     * Get offers for a specific property
     * 
     * @param int $propertyId The property ID
     * @return array Array of offers
     */
    public static function getByProperty($propertyId) {
        $conn = getDBConnection();
        
        $query = "SELECT o.*, b.name AS buyer_name, b.email AS buyer_email, b.phone AS buyer_phone
                 FROM offers o
                 JOIN buyers b ON o.buyer_id = b.id
                 WHERE o.property_id = ?
                 ORDER BY o.created_at DESC";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $propertyId);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $offers = [];
        
        while ($row = $result->fetch_assoc()) {
            $offers[] = $row;
        }
        
        $stmt->close();
        $conn->close();
        
        return $offers;
    }
    
    /**
     * Get count of offers for a property
     * 
     * @param int $propertyId The property ID
     * @return int Number of offers
     */
    public static function getCountByProperty($propertyId) {
        $conn = getDBConnection();
        
        $query = "SELECT COUNT(*) AS count FROM offers 
                 WHERE property_id = ?";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $propertyId);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        $stmt->close();
        $conn->close();
        
        return (int)$row['count'];
    }
    
    /**
     * Create or get existing buyer record
     * 
     * @param string $name Buyer name
     * @param string $email Buyer email
     * @param string $phone Buyer phone
     * @return int Buyer ID
     */
    public static function getOrCreateBuyer($name, $email, $phone) {
        $conn = getDBConnection();
        
        // First try to get existing buyer
        $query = "SELECT id FROM buyers WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $stmt->close();
            $conn->close();
            return $row['id'];
        }
        
        // Create new buyer if not exists
        $query = "INSERT INTO buyers (name, email, phone) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('sss', $name, $email, $phone);
        $stmt->execute();
        $buyerId = $stmt->insert_id;
        
        $stmt->close();
        $conn->close();
        
        return $buyerId;
    }
}