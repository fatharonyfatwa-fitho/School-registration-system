<?php
// test_ci_load.php - Test loading CodeIgniter manually

echo "<h2>Testing CodeIgniter Manual Load</h2>";

// Define BASEPATH
define('BASEPATH', 'CI');

// Load database config
$db_config_path = __DIR__ . '/application/config/database.php';
if (file_exists($db_config_path)) {
    require_once $db_config_path;
    echo "✅ Database config loaded<br>";
    
    // Show config
    echo "<pre>";
    print_r($db['default']);
    echo "</pre>";
} else {
    echo "❌ Database config not found at: $db_config_path<br>";
}

// Test loading database library
echo "<h3>Testing Database Library:</h3>";
$system_path = __DIR__ . '/system';
if (is_dir($system_path)) {
    echo "✅ System folder exists<br>";
    
    // Try to load CI database class
    $db_driver_path = $system_path . '/database/DB.php';
    if (file_exists($db_driver_path)) {
        echo "✅ DB.php exists<br>";
    } else {
        echo "❌ DB.php not found<br>";
    }
} else {
    echo "❌ System folder missing!<br>";
}
?>