<?php
// Test database connection
require_once 'config/database.php';

echo "<h2>Testing Database Connection</h2>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db === null) {
        echo "<p style='color: red;'>❌ Database connection failed - getConnection() returned null</p>";
    } else {
        echo "<p style='color: green;'>✅ Database connection successful!</p>";
        
        // Test if users table exists
        $query = "SELECT COUNT(*) as count FROM users";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "<p style='color: green;'>✅ Users table exists with " . $result['count'] . " records</p>";
        
        // Test if we can insert a test record (we'll rollback)
        $db->beginTransaction();
        
        $testQuery = "INSERT INTO users (username, email, password_hash, role) VALUES ('test_user', 'test@example.com', 'test_hash', 'user')";
        $testStmt = $db->prepare($testQuery);
        
        if ($testStmt->execute()) {
            echo "<p style='color: green;'>✅ INSERT operation successful</p>";
        } else {
            echo "<p style='color: red;'>❌ INSERT operation failed</p>";
        }
        
        $db->rollback(); // Rollback the test insert
        echo "<p style='color: blue;'>ℹ️ Test insert rolled back</p>";
        
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
    echo "<p><strong>Common solutions:</strong></p>";
    echo "<ul>";
    echo "<li>Make sure PostgreSQL is running</li>";
    echo "<li>Check if the password is correct in config/database.php</li>";
    echo "<li>Verify the database 'criminal_database' exists</li>";
    echo "<li>Ensure the 'users' table exists (run database_schema.sql)</li>";
    echo "</ul>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ General error: " . $e->getMessage() . "</p>";
}
?>
