<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Admin access required']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $data_type = $_POST['data_type'] ?? '';
    $file = $_FILES['csv_file'];
    
    if (empty($data_type)) {
        echo json_encode(['success' => false, 'message' => 'Data type is required']);
        exit;
    }
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'File upload failed']);
        exit;
    }
    
    $file_path = $file['tmp_name'];
    $handle = fopen($file_path, 'r');
    
    if (!$handle) {
        echo json_encode(['success' => false, 'message' => 'Could not open file']);
        exit;
    }
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        if ($db === null) {
            echo json_encode(['success' => false, 'message' => 'Database connection failed']);
            exit;
        }
        
        $headers = fgetcsv($handle);
        $imported_count = 0;
        $errors = [];
        
        while (($data = fgetcsv($handle)) !== FALSE) {
            $row_data = array_combine($headers, $data);
            
            try {
                switch ($data_type) {
                    case 'criminals':
                        $result = importCriminal($db, $row_data);
                        break;
                    case 'officers':
                        $result = importOfficer($db, $row_data);
                        break;
                    case 'crimes':
                        $result = importCrime($db, $row_data);
                        break;
                    case 'court_cases':
                        $result = importCourtCase($db, $row_data);
                        break;
                    default:
                        throw new Exception('Invalid data type');
                }
                
                if ($result) {
                    $imported_count++;
                }
            } catch (Exception $e) {
                $errors[] = 'Row ' . ($imported_count + count($errors) + 1) . ': ' . $e->getMessage();
            }
        }
        
        fclose($handle);
        
        $message = "Imported {$imported_count} records successfully";
        if (!empty($errors)) {
            $message .= ". Errors: " . implode(', ', array_slice($errors, 0, 5));
            if (count($errors) > 5) {
                $message .= " and " . (count($errors) - 5) . " more errors";
            }
        }
        
        echo json_encode(['success' => true, 'message' => $message, 'imported' => $imported_count, 'errors' => count($errors)]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Import failed: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}

function importCriminal($db, $data) {
    $criminal_id = 'CRIM' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    
    $query = "INSERT INTO criminals (name, age, gender, address, contact_number, date_of_birth, criminal_id) 
              VALUES (:name, :age, :gender, :address, :contact_number, :date_of_birth, :criminal_id)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':name', $data['name']);
    $stmt->bindParam(':age', $data['age'] ?: null);
    $stmt->bindParam(':gender', $data['gender'] ?: null);
    $stmt->bindParam(':address', $data['address'] ?: null);
    $stmt->bindParam(':contact_number', $data['contact_number'] ?: null);
    $stmt->bindParam(':date_of_birth', $data['date_of_birth'] ?: null);
    $stmt->bindParam(':criminal_id', $criminal_id);
    
    return $stmt->execute();
}

function importOfficer($db, $data) {
    $query = "INSERT INTO officers (name, badge_number, department, rank, contact_number, email, station) 
              VALUES (:name, :badge_number, :department, :rank, :contact_number, :email, :station)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':name', $data['name']);
    $stmt->bindParam(':badge_number', $data['badge_number']);
    $stmt->bindParam(':department', $data['department']);
    $stmt->bindParam(':rank', $data['rank']);
    $stmt->bindParam(':contact_number', $data['contact_number'] ?: null);
    $stmt->bindParam(':email', $data['email'] ?: null);
    $stmt->bindParam(':station', $data['station'] ?: null);
    
    return $stmt->execute();
}

function importCrime($db, $data) {
    $query = "INSERT INTO crimes (crime_type, description, severity) 
              VALUES (:crime_type, :description, :severity)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':crime_type', $data['crime_type']);
    $stmt->bindParam(':description', $data['description'] ?: null);
    $stmt->bindParam(':severity', $data['severity'] ?: 'medium');
    
    return $stmt->execute();
}

function importCourtCase($db, $data) {
    // First, get criminal and crime IDs
    $criminal_id = null;
    $crime_id = null;
    
    if (!empty($data['criminal_name'])) {
        $stmt = $db->prepare("SELECT id FROM criminals WHERE name = :name LIMIT 1");
        $stmt->bindParam(':name', $data['criminal_name']);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $criminal_id = $result ? $result['id'] : null;
    }
    
    if (!empty($data['crime_type'])) {
        $stmt = $db->prepare("SELECT id FROM crimes WHERE crime_type = :crime_type LIMIT 1");
        $stmt->bindParam(':crime_type', $data['crime_type']);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $crime_id = $result ? $result['id'] : null;
    }
    
    $query = "INSERT INTO court_cases (case_number, criminal_id, crime_id, status, court_name, judge_name, hearing_date, verdict) 
              VALUES (:case_number, :criminal_id, :crime_id, :status, :court_name, :judge_name, :hearing_date, :verdict)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':case_number', $data['case_number']);
    $stmt->bindParam(':criminal_id', $criminal_id);
    $stmt->bindParam(':crime_id', $crime_id);
    $stmt->bindParam(':status', $data['status'] ?: 'pending');
    $stmt->bindParam(':court_name', $data['court_name'] ?: null);
    $stmt->bindParam(':judge_name', $data['judge_name'] ?: null);
    $stmt->bindParam(':hearing_date', $data['hearing_date'] ?: null);
    $stmt->bindParam(':verdict', $data['verdict'] ?: null);
    
    return $stmt->execute();
}
?>
