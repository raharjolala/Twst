<?php
echo "PHP is working!<br>";

// Test CodeIgniter
require_once '../vendor/autoload.php';

use Config\Services;

try {
    echo "CodeIgniter loaded successfully!<br>";
    
    // Test database
    $db = \Config\Database::connect();
    echo "Database connected!<br>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}