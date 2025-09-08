<?php
// Test stats and database connection
require_once 'config/database.php';

echo "<h2>Testing Database Stats</h2>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db === null) {
        echo "<p style='color: red;'>❌ Database connection failed</p>";
        exit;
    }
    
    echo "<p style='color: green;'>✅ Database connection successful</p>";
    
    // Test each table
    $tables = ['criminals', 'officers', 'crimes', 'court_cases'];
    
    foreach ($tables as $table) {
        try {
            $stmt = $db->query("SELECT COUNT(*) as count FROM $table");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $count = $result['count'];
            
            echo "<p><strong>$table:</strong> $count records</p>";
            
            // If count is 0, check if table exists and has structure
            if ($count == 0) {
                $stmt = $db->query("SELECT * FROM $table LIMIT 1");
                $sample = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($sample === false) {
                    echo "<p style='color: orange;'>⚠️ Table $table is empty or doesn't exist</p>";
                } else {
                    echo "<p style='color: blue;'>ℹ️ Table $table exists but has no data</p>";
                }
            }
            
        } catch (PDOException $e) {
            echo "<p style='color: red;'>❌ Error with table $table: " . $e->getMessage() . "</p>";
        }
    }
    
    // Check if sample data was inserted
    echo "<h3>Sample Data Check:</h3>";
    $stmt = $db->query("SELECT username, role FROM users");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($users)) {
        echo "<p style='color: red;'>❌ No users found - database might not be set up</p>";
        echo "<p><strong>Solution:</strong> Run setup_database.php to create tables and sample data</p>";
    } else {
        echo "<p style='color: green;'>✅ Users found:</p>";
        foreach ($users as $user) {
            echo "<p>- " . $user['username'] . " (" . $user['role'] . ")</p>";
        }
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
    echo "<p><strong>Common solutions:</strong></p>";
    echo "<ul>";
    echo "<li>Make sure PostgreSQL is running</li>";
    echo "<li>Check if database 'criminal_database' exists</li>";
    echo "<li>Verify the password in config/database.php</li>";
    echo "<li>Run database_schema.sql to create tables</li>";
    echo "</ul>";
}
?>
