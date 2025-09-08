<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Admin access required']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $age = $_POST['age'] ?? null;
    $gender = $_POST['gender'] ?? null;
    $address = $_POST['address'] ?? null;
    $contact_number = $_POST['contact_number'] ?? null;
    $date_of_birth = $_POST['date_of_birth'] ?? null;
    
    if (empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Name is required']);
        exit;
    }
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        if ($db === null) {
            echo json_encode(['success' => false, 'message' => 'Database connection failed']);
            exit;
        }
        
        // Generate criminal ID
        $criminal_id = 'CRIM' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        $query = "INSERT INTO criminals (name, age, gender, address, contact_number, date_of_birth, criminal_id) 
                  VALUES (:name, :age, :gender, :address, :contact_number, :date_of_birth, :criminal_id)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':age', $age);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':contact_number', $contact_number);
        $stmt->bindParam(':date_of_birth', $date_of_birth);
        $stmt->bindParam(':criminal_id', $criminal_id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Criminal added successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add criminal']);
        }
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
