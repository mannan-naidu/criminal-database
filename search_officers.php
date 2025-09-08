<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $officerName = $_POST['officerName'] ?? '';
    $badgeNumber = $_POST['badgeNumber'] ?? '';
    $department = $_POST['department'] ?? '';
    $rank = $_POST['rank'] ?? '';
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        if ($db === null) {
            echo json_encode(['success' => false, 'message' => 'Database connection failed']);
            exit;
        }
        
        $query = "SELECT * FROM officers WHERE 1=1";
        $params = [];
        
        if (!empty($officerName)) {
            $query .= " AND name ILIKE :officerName";
            $params[':officerName'] = '%' . $officerName . '%';
        }
        
        if (!empty($badgeNumber)) {
            $query .= " AND badge_number ILIKE :badgeNumber";
            $params[':badgeNumber'] = '%' . $badgeNumber . '%';
        }
        
        if (!empty($department)) {
            $query .= " AND department = :department";
            $params[':department'] = $department;
        }
        
        if (!empty($rank)) {
            $query .= " AND rank = :rank";
            $params[':rank'] = $rank;
        }
        
        $query .= " ORDER BY name";
        
        $stmt = $db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->execute();
        $officers = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'officers' => $officers]);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
