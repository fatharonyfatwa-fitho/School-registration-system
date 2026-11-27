<?php
// debug.php - Letakkan di ROOT FOLDER (satu folder dengan index.php)

echo "<h1>DEBUG PPDB METHODIST</h1>";
echo "<h3>Current Directory: " . __DIR__ . "</h3>";

// 1. Cek file penting
echo "<h4>1. File Check:</h4>";
$files = [
    'index.php' => 'index.php',
    '.htaccess' => '.htaccess',
    'application/config/database.php' => 'application/config/database.php',
    'application/config/autoload.php' => 'application/config/autoload.php',
    'application/controllers/Auth.php' => 'application/controllers/Auth.php',
    'system/core/CodeIgniter.php' => 'system/core/CodeIgniter.php'
];

foreach ($files as $name => $path) {
    $exists = file_exists($path);
    echo ($exists ? "✅" : "❌") . " $name: " . 
         ($exists ? "EXISTS" : "MISSING") . 
         " (" . realpath($path) . ")<br>";
}

// 2. Cek folder structure
echo "<h4>2. Folder Structure:</h4>";
function listDir($dir, $level = 0) {
    $items = scandir($dir);
    foreach ($items as $item) {
        if ($item == '.' || $item == '..') continue;
        $path = $dir . '/' . $item;
        echo str_repeat("&nbsp;&nbsp;&nbsp;", $level) . "📁 " . $item . "<br>";
        if (is_dir($path) && $level < 2) {
            listDir($path, $level + 1);
        }
    }
}
listDir(__DIR__);

// 3. Cek PHP version & modules
echo "<h4>3. PHP Info:</h4>";
echo "PHP Version: " . phpversion() . "<br>";
echo "mysqli: " . (extension_loaded('mysqli') ? "✅ Enabled" : "❌ Disabled") . "<br>";

// 4. Test database connection directly
echo "<h4>4. Direct Database Test:</h4>";
try {
    $conn = new mysqli('localhost', 'root', '');
    if ($conn->connect_error) {
        echo "❌ MySQL Connection Failed: " . $conn->connect_error . "<br>";
    } else {
        echo "✅ MySQL Server Connected<br>";
        
        // Check database exists
        $result = $conn->query("SHOW DATABASES LIKE 'ppdb_methodist'");
        echo "Database 'ppdb_methodist': " . 
             ($result->num_rows > 0 ? "✅ Exists" : "❌ Not Found") . "<br>";
        
        if ($result->num_rows > 0) {
            $conn->select_db('ppdb_methodist');
            $tables = $conn->query("SHOW TABLES");
            echo "Tables count: " . $tables->num_rows . "<br>";
        }
        $conn->close();
    }
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}
?>