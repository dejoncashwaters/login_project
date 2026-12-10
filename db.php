<?php
// db.php - opens the MySQL connection used by login.php.
// These are the default XAMPP settings. Change them if yours are different.

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'user_auth');

// Make MySQLi throw exceptions so login.php can handle errors in one place.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function connect_db()
{
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    mysqli_set_charset($conn, 'utf8mb4');
    return $conn;
}
