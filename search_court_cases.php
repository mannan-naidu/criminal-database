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
    $caseNumber = $_POST['caseNumber'] ?? '';
    $status = $_POST['status'] ?? '';
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        if ($db === null) {
            echo json_encode(['success' => false, 'message' => 'Database connection failed']);
            exit;
        }
        
        $query = "SELECT cc.*, c.name as criminal_name, c.age, c.gender,
                         crimes.crime_type, crimes.description, crimes.severity
                  FROM court_cases cc
                  LEFT JOIN criminals c ON cc.criminal_id = c.id
                  LEFT JOIN crimes ON cc.crime_id = crimes.id
                  WHERE 1=1";
        $params = [];
        
        if (!empty($caseNumber)) {
            $query .= " AND cc.case_number ILIKE :caseNumber";
            $params[':caseNumber'] = '%' . $caseNumber . '%';
        }
        
        if (!empty($status)) {
            $query .= " AND cc.status = :status";
            $params[':status'] = $status;
        }
        
        $query .= " ORDER BY cc.case_number";
        
        $stmt = $db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->execute();
        $cases = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'cases' => $cases]);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
