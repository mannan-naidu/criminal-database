<?php
// MySQL Database setup script for Protector's Eye
// This script will create the database and tables using MySQL

echo "<h2>Protector's Eye MySQL Database Setup</h2>";

try {
    // Connect to MySQL server
    $host = 'localhost';
    $port = '3306';
    $username = 'root';
    $password = ''; // XAMPP default is empty password
    $dbname = 'criminal_database';
    
    // First, try to connect to the database
    try {
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);
        echo "<p style='color: green;'>✓ Connected to existing database: $dbname</p>";
    } catch (PDOException $e) {
        // If database doesn't exist, create it
        echo "<p style='color: orange;'>Database doesn't exist. Creating database...</p>";
        
        // Connect to MySQL server to create new database
        $pdo = new PDO("mysql:host=$host;port=$port", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create database
        $pdo->exec("CREATE DATABASE $dbname");
        echo "<p style='color: green;'>✓ Database created successfully: $dbname</p>";
        
        // Now connect to the new database
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);
    }
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Read and execute the SQL schema
    $sql = file_get_contents('database_schema_mysql.sql');
    
    // Split the SQL into individual statements
    $statements = explode(';', $sql);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement) && !preg_match('/^(CREATE DATABASE|USE)/i', $statement)) {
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
    
    echo "<p style='color: green;'>✓ MySQL database setup completed successfully!</p>";
    echo "<p><strong>Default login credentials:</strong></p>";
    echo "<ul>";
    echo "<li>Username: admin, Password: password (Admin role)</li>";
    echo "<li>Username: officer1, Password: password (Officer role)</li>";
    echo "<li>Username: user1, Password: password (User role)</li>";
    echo "</ul>";
    echo "<p><a href='index.html'>Go to Main Page</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Database error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your MySQL configuration and ensure XAMPP is running.</p>";
}
?>
