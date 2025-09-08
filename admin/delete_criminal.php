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
    $id = $_GET['id'] ?? '';
    
    if (empty($id) || !is_numeric($id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid criminal ID']);
        exit;
    }
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        if ($db === null) {
            echo json_encode(['success' => false, 'message' => 'Database connection failed']);
            exit;
        }
        
        // Delete criminal records first (foreign key constraint)
        $deleteRecordsQuery = "DELETE FROM criminal_records WHERE criminal_id = :id";
        $deleteRecordsStmt = $db->prepare($deleteRecordsQuery);
        $deleteRecordsStmt->bindParam(':id', $id);
        $deleteRecordsStmt->execute();
        
        // Delete court cases
        $deleteCasesQuery = "DELETE FROM court_cases WHERE criminal_id = :id";
        $deleteCasesStmt = $db->prepare($deleteCasesQuery);
        $deleteCasesStmt->bindParam(':id', $id);
        $deleteCasesStmt->execute();
        
        // Delete the criminal
        $deleteQuery = "DELETE FROM criminals WHERE id = :id";
        $deleteStmt = $db->prepare($deleteQuery);
        $deleteStmt->bindParam(':id', $id);
        
        if ($deleteStmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Criminal deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete criminal']);
        }
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
