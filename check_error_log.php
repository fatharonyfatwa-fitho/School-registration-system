<?php
// check_error_log.php - Check PHP and Apache errors

echo "<h2>Error Log Check</h2>";

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check error log file
$error_log = ini_get('error_log');
echo "PHP error_log: " . ($error_log ?: 'Not set') . "<br>";

// Common error log locations
$logs = [
    'C:\xampp\php\logs\php_error_log',
    'C:\xampp\apache\logs\error.log',
    'C:\xampp\apache\logs\access.log',
    __DIR__ . '\application\logs\log-.php'
];

echo "<h4>Checking log files:</h4>";
foreach ($logs as $log) {
    if (file_exists($log)) {
        echo "✅ " . $log . " (" . round(filesize($log)/1024, 2) . " KB)<br>";
        // Show last 5 lines
        $lines = file($log);
        $last_lines = array_slice($lines, -5);
        echo "<pre>Last 5 lines:\n";
        foreach ($last_lines as $line) {
            echo htmlspecialchars($line);
        }
        echo "</pre>";
    } else {
        echo "❌ " . $log . " (Not found)<br>";
    }
}

// Test error generation
echo "<h4>Test Error Generation:</h4>";
echo "Testing undefined variable: ";
@$test = $undefined_variable;
echo "Done<br>";

echo "Testing division by zero: ";
@$test = 1/0;
echo "Done<br>";
?>