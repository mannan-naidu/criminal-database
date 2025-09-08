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
    $name = $_POST['name'] ?? '';
    $age = $_POST['age'] ?? '';
    $gender = $_POST['gender'] ?? '';
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        if ($db === null) {
            echo json_encode(['success' => false, 'message' => 'Database connection failed']);
            exit;
        }
        
        $query = "SELECT c.*, cr.case_number, cr.status as case_status, cr.sentence, 
                         crimes.crime_type, crimes.severity
                  FROM criminals c
                  LEFT JOIN criminal_records cr ON c.id = cr.criminal_id
                  LEFT JOIN crimes ON cr.crime_id = crimes.id
                  WHERE 1=1";
        $params = [];
        
        if (!empty($name)) {
            $query .= " AND c.name ILIKE :name";
            $params[':name'] = '%' . $name . '%';
        }
        
        if (!empty($age)) {
            $query .= " AND c.age = :age";
            $params[':age'] = $age;
        }
        
        if (!empty($gender)) {
            $query .= " AND c.gender = :gender";
            $params[':gender'] = $gender;
        }
        
        $query .= " ORDER BY c.name";
        
        $stmt = $db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        
        $stmt->execute();
        $criminals = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'criminals' => $criminals]);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
