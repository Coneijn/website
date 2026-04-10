<?php
require_once __DIR__ . '/../config.php';

class User {
    // User properties
    public $id;
    public $name;
    public $email;
    public $phone;
    public $role;
    public $created_at;
    public $updated_at;

    // Create a new user
    public static function create($data) {
        $conn = getDBConnection();
        
        $query = "INSERT INTO users (name, email, password, phone, role) 
                 VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($query);
        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
        
        $stmt->bind_param('sssss', 
            $data['name'],
            $data['email'],
            $hashedPassword,
            $data['phone'],
            $data['role']
        );
        
        $result = $stmt->execute();
        $userId = $stmt->insert_id;
        
        $stmt->close();
        $conn->close();
        
        return $result ? $userId : false;
    }

    // Get user by ID
    public static function getById($id) {
        $conn = getDBConnection();
        
        $query = "SELECT id, name, email, phone, role, created_at, updated_at 
                 FROM users WHERE id = ?";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $user = $result->fetch_object('User');
        
        $stmt->close();
        $conn->close();
        
        return $user;
    }
    
    // Get user by email
    public static function getByEmail($email) {
        $conn = getDBConnection();
        
        $query = "SELECT id, name, email, password, phone, role, created_at, updated_at 
                 FROM users WHERE email = ?";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $user = $result->fetch_object('User');
        
        $stmt->close();
        $conn->close();
        
        return $user;
    }
    // Generate and store password reset token
public static function createResetToken($userId) {
    $conn = getDBConnection();
    
    // Delete any existing tokens for this user
    $query = "DELETE FROM password_resets WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    
    // Generate new token
    $token = bin2hex(random_bytes(32));
    $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
    
    $query = "INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('iss', $userId, $token, $expires);
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result ? $token : false;
}
public static function canRequestReset($email) {
    $conn = getDBConnection();
    
    $query = "SELECT COUNT(*) as count FROM password_resets pr
             JOIN users u ON pr.user_id = u.id
             WHERE u.email = ? AND pr.expires_at > NOW() AND pr.is_used = FALSE";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    
    $stmt->close();
    $conn->close();
    
    return $data['count'] < 3; // Max 3 active tokens per user
}
// Validate reset token
public static function validateResetToken($token) {
    $conn = getDBConnection();
    
    $query = "SELECT user_id FROM password_resets 
             WHERE token = ? AND expires_at > NOW() AND is_used = FALSE";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $token);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    
    $stmt->close();
    $conn->close();
    
    return $data ? $data['user_id'] : false;
}

// Mark token as used
public static function markTokenUsed($token) {
    $conn = getDBConnection();
    
    $query = "UPDATE password_resets SET is_used = TRUE WHERE token = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $token);
    $result = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $result;
}
    // Verify user credentials
    public static function verify($email, $password) {
        $user = self::getByEmail($email);
        
        if (!$user) {
            return false;
        }
        
        if (password_verify($password, $user->password)) {
            unset($user->password); // Remove password before returning
            return $user;
        }
        
        return false;
    }

    // Update user information
    public static function update($id, $data) {
        $conn = getDBConnection();
        
        $query = "UPDATE users SET 
                 name = ?, email = ?, phone = ?, role = ?, updated_at = CURRENT_TIMESTAMP
                 WHERE id = ?";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('ssssi', 
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['role'],
            $id
        );
        
        $result = $stmt->execute();
        
        $stmt->close();
        $conn->close();
        
        return $result;
    }

    // Update user password
    public static function updatePassword($id, $newPassword) {
        $conn = getDBConnection();
        
        $query = "UPDATE users SET 
                 password = ?, updated_at = CURRENT_TIMESTAMP
                 WHERE id = ?";
        
        $stmt = $conn->prepare($query);
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt->bind_param('si', $hashedPassword, $id);
        
        $result = $stmt->execute();
        
        $stmt->close();
        $conn->close();
        
        return $result;
    }

    // Delete user
    public static function delete($id) {
        $conn = getDBConnection();
        
        $query = "DELETE FROM users WHERE id = ?";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $id);
        
        $result = $stmt->execute();
        
        $stmt->close();
        $conn->close();
        
        return $result;
    }

    // Get all users (for admin)
    public static function getAll() {
        $conn = getDBConnection();
        
        $query = "SELECT id, name, email, phone, role, created_at, updated_at 
                 FROM users ORDER BY name ASC";
        
        $result = $conn->query($query);
        $users = [];
        
        while ($row = $result->fetch_object('User')) {
            $users[] = $row;
        }
        
        $conn->close();
        return $users;
    }
}
?>