<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'alexisa4_root');
define('DB_PASS', 'O3$in@+wWUq3');
define('DB_NAME', 'alexisa4_real_estate');

// Create connection
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// Set charset
function setCharset($conn) {
    $conn->set_charset("utf8");
}
?>