<?php
require_once 'config/database.php';

header('Content-Type: application/json');

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db === null) {
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }
    
    $stats = [];
    
    // Get criminal count
    $stmt = $db->query("SELECT COUNT(*) as count FROM criminals");
    $stats['criminals'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Get officer count
    $stmt = $db->query("SELECT COUNT(*) as count FROM officers");
    $stats['officers'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Get crime count
    $stmt = $db->query("SELECT COUNT(*) as count FROM crimes");
    $stats['crimes'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Get case count
    $stmt = $db->query("SELECT COUNT(*) as count FROM court_cases");
    $stats['cases'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    echo json_encode(['success' => true, 'stats' => $stats]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
