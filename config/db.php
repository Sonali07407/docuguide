<?php
// ============================================================
// DocuGuide &mdash; database connection
// XAMPP defaults: user = root, password = (empty)
// This is the ONLY file that talks to MySQL.
// ============================================================

$db_host = 'localhost';
$db_name = 'docuguide';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("<p style='font-family:sans-serif;padding:40px;'>"
      . "<b>Database connection failed.</b><br><br>"
      . "1. Is MySQL running in XAMPP?<br>"
      . "2. Did you import <code>database.sql</code> in phpMyAdmin?<br>"
      . "3. Check username/password in <code>config/db.php</code>.<br><br>"
      . "Error: " . htmlspecialchars($e->getMessage()) . "</p>");
}
