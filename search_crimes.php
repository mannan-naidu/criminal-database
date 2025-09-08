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
    $crimeType = $_POST['Crime'] ?? '';
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        if ($db === null) {
            echo json_encode(['success' => false, 'message' => 'Database connection failed']);
            exit;
        }
        
        $query = "SELECT c.*, cr.case_number, cr.date_committed, cr.status as case_status, 
                         criminals.name as criminal_name, criminals.age, criminals.gender
                  FROM crimes c
                  LEFT JOIN criminal_records cr ON c.id = cr.crime_id
                  LEFT JOIN criminals ON cr.criminal_id = criminals.id
                  WHERE 1=1";
        $params = [];
        
        if (!empty($crimeType)) {
            $query .= " AND c.crime_type = :crimeType";
            $params[':crimeType'] = $crimeType;
        }
        
        $query .= " ORDER BY c.crime_type, cr.date_committed DESC";
        
        $stmt = $db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->execute();
        $crimes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'crimes' => $crimes]);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
