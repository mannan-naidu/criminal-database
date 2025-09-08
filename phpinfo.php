<?php
// Check PHP configuration and available drivers
echo "<h2>PHP Configuration Check</h2>";

echo "<h3>Available PDO Drivers:</h3>";
$drivers = PDO::getAvailableDrivers();
if (in_array('pgsql', $drivers)) {
    echo "<p style='color: green;'>✅ PostgreSQL PDO driver is available</p>";
} else {
    echo "<p style='color: red;'>❌ PostgreSQL PDO driver is NOT available</p>";
}

echo "<p><strong>All available PDO drivers:</strong> " . implode(', ', $drivers) . "</p>";

echo "<h3>PHP Extensions:</h3>";
if (extension_loaded('pdo_pgsql')) {
    echo "<p style='color: green;'>✅ pdo_pgsql extension is loaded</p>";
} else {
    echo "<p style='color: red;'>❌ pdo_pgsql extension is NOT loaded</p>";
}

if (extension_loaded('pgsql')) {
    echo "<p style='color: green;'>✅ pgsql extension is loaded</p>";
} else {
    echo "<p style='color: red;'>❌ pgsql extension is NOT loaded</p>";
}

echo "<h3>PHP Version:</h3>";
echo "<p>PHP Version: " . phpversion() . "</p>";

echo "<h3>PHP Configuration File:</h3>";
echo "<p>Loaded configuration file: " . php_ini_loaded_file() . "</p>";

echo "<h3>Instructions:</h3>";
echo "<ol>";
echo "<li>Open your php.ini file (usually in C:\\xampp\\php\\php.ini)</li>";
echo "<li>Find these lines and remove the semicolon (;) at the beginning:</li>";
echo "<ul>";
echo "<li>;extension=pdo_pgsql</li>";
echo "<li>;extension=pgsql</li>";
echo "</ul>";
echo "<li>Save the file and restart Apache in XAMPP</li>";
echo "<li>Refresh this page to check if the extensions are now loaded</li>";
echo "</ol>";
?>
