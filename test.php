<?php
// test.php - Cek koneksi database
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'ppdb_methodist';

echo "<h2>Testing Database Connection</h2>";

// 1. Cek MySQLi
$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_error) {
    echo "MySQLi Connection Failed: " . $mysqli->connect_error . "<br>";
} else {
    echo "✅ MySQLi Connection SUCCESS!<br>";
    $mysqli->close();
}

// 2. Cek PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ PDO Connection SUCCESS!<br>";
} catch(PDOException $e) {
    echo "PDO Connection Failed: " . $e->getMessage() . "<br>";
}

// 3. Cek apakah CodeIgniter bisa load
echo "<h3>Checking CodeIgniter Files:</h3>";
$files = [
    'index.php' => file_exists('index.php'),
    'system/core/CodeIgniter.php' => file_exists('system/core/CodeIgniter.php'),
    'application/config/database.php' => file_exists('application/config/database.php'),
    'application/config/autoload.php' => file_exists('application/config/autoload.php'),
    '.htaccess' => file_exists('.htaccess')
];

foreach($files as $file => $exists) {
    echo $exists ? "✅ " : "❌ ";
    echo $file . "<br>";
}