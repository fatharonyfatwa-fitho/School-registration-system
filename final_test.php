<?php
// final_test.php - Complete test

echo "<h1>FINAL TEST - PPDB METHODIST</h1>";

// Test 1: Basic PHP
echo "<h3>1. PHP Basic:</h3>";
echo "PHP Version: " . phpversion() . "<br>";
echo "mysqli: " . (extension_loaded('mysqli') ? "✅" : "❌") . "<br>";

// Test 2: Database connection
echo "<h3>2. Database Connection:</h3>";
$conn = @new mysqli('localhost', 'root', '');
if ($conn->connect_error) {
    echo "❌ MySQL: " . $conn->connect_error . "<br>";
} else {
    echo "✅ MySQL Server OK<br>";
    
    // Check database
    $result = $conn->query("SHOW DATABASES LIKE 'ppdb_methodist'");
    if ($result->num_rows > 0) {
        echo "✅ Database 'ppdb_methodist' exists<br>";
        
        $conn->select_db('ppdb_methodist');
        $tables = $conn->query("SHOW TABLES");
        echo "Tables: " . $tables->num_rows . "<br>";
        
        while($row = $tables->fetch_array()) {
            echo "&nbsp;&nbsp;📊 " . $row[0] . "<br>";
        }
    } else {
        echo "❌ Database 'ppdb_methodist' NOT FOUND<br>";
        echo "<a href='http://localhost/phpmyadmin' target='_blank'>Open phpMyAdmin to create it</a><br>";
    }
    $conn->close();
}

// Test 3: CodeIgniter files
echo "<h3>3. CodeIgniter Files:</h3>";
$ci_files = [
    'system/core/CodeIgniter.php' => 'Core',
    'application/config/config.php' => 'Config',
    'application/config/database.php' => 'Database Config',
    'application/controllers/Auth.php' => 'Auth Controller',
    'application/models/Auth_model.php' => 'Auth Model',
    'application/views/auth/login.php' => 'Login View'
];

foreach ($ci_files as $file => $desc){
    $path = str_replace('/', DIRECTORY_SEPARATOR, $file);
    if (file_exists($path)) {
        echo "✅ $desc ($file)<br>";
    } else {
        echo "❌ $desc ($file) - MISSING<br>";
    }
}

// Test 4: Directory permissions
echo "<h3>4. Directory Permissions:</h3>";
$dirs = ['application/cache', 'application/logs', 'uploads'];
foreach ($dirs as $dir) {
    if (is_dir($dir) && is_writable($dir)) {
        echo "✅ $dir is writable<br>";
    } else {
        echo "❌ $dir is NOT writable<br>";
    }
}

// Test 5: Try to load CodeIgniter
echo "<h3>5. CodeIgniter Bootstrap:</h3>";
if (file_exists('index.php')) {
    echo "✅ index.php exists<br>";
    
    // Check if constants are defined in index.php
    $content = file_get_contents('index.php');
    if (strpos($content, 'define') !== false) {
        echo "✅ Constants found in index.php<br>";
    } else {
        echo "⚠️ No constants found in index.php<br>";
    }
} else {
    echo "❌ index.php MISSING<br>";
}

echo "<hr><h2>🎯 NEXT STEPS:</h2>";
echo "1. If all tests pass, go to: <a href='http://localhost/ppdb_methodist/auth'>Login Page</a><br>";
echo "2. Default login: admin / admin123<br>";
echo "3. If errors persist, check Apache error logs: C:\\xampp\\apache\\logs\\error.log";

?>
```

---

### **STEP 8: Troubleshooting Umum**

| Masalah | Solusi |
|---------|--------|
| **404 Not Found** | Pastikan `mod_rewrite` aktif di Apache |
| **Database Error** | Periksa kredensial di `database.php` |
| **White Screen** | Aktifkan `error_reporting` di `index.php` |
| **File Not Found** | Gunakan path lengkap dengan `FCPATH` atau `APPPATH` |

---

### **Kesimpulan**

Dengan langkah-langkah di atas, sistem PPDB Methodist seharusnya sudah berjalan. Pastikan:

1. ✅ XAMPP running (Apache & MySQL)
2. ✅ Database dibuat
3. ✅ File konfigurasi sesuai
4. ✅ Folder `uploads` writable
5. ✅ Tidak ada error di log Apache

Untuk pertanyaan lebih lanjut, sertakan screenshot error dari:
- Browser
- Apache error log
- Output `final_test.php`

```