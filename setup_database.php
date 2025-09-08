<?php
// Database setup script for Protector's Eye
// This script will create the database and tables

require_once 'config/database.php';

echo "<h2>Protector's Eye Database Setup</h2>";

try {
    // Connect to PostgreSQL server (without specific database)
    $host = 'localhost';
    $port = '5432';
    $username = 'postgres';
    $password = 'your_password'; // Change this to your PostgreSQL password
    $dbname = 'criminal_database';
    
    // First, try to connect to the database
    try {
        $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $username, $password);
        echo "<p style='color: green;'>✓ Connected to existing database: $dbname</p>";
    } catch (PDOException $e) {
        // If database doesn't exist, create it
        echo "<p style='color: orange;'>Database doesn't exist. Creating database...</p>";
        
        // Connect to postgres database to create new database
        $pdo = new PDO("pgsql:host=$host;port=$port;dbname=postgres", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create database
        $pdo->exec("CREATE DATABASE $dbname");
        echo "<p style='color: green;'>✓ Database created successfully: $dbname</p>";
        
        // Now connect to the new database
        $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $username, $password);
    }
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Read and execute the SQL schema
    $sql = file_get_contents('database_schema.sql');
    
    // Split the SQL into individual statements
    $statements = explode(';', $sql);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement) && !preg_match('/^(CREATE DATABASE|\\c)/i', $statement)) {
            try {
                $pdo->exec($statement);
            } catch (PDOException $e) {
                // Ignore errors for existing tables/data
                if (strpos($e->getMessage(), 'already exists') === false && 
                    strpos($e->getMessage(), 'duplicate key') === false) {
                    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
                }
            }
        }
    }
    
    echo "<p style='color: green;'>✓ Database setup completed successfully!</p>";
    echo "<p><strong>Default login credentials:</strong></p>";
    echo "<ul>";
    echo "<li>Username: admin, Password: password (Admin role)</li>";
    echo "<li>Username: officer1, Password: password (Officer role)</li>";
    echo "<li>Username: user1, Password: password (User role)</li>";
    echo "</ul>";
    echo "<p><a href='login.html'>Go to Login Page</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Database error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration in config/database.php</p>";
}
?>
