<?php
// Konfigurasi Database
//define('DB_HOST', 'localhost:3307');
define('DB_HOST', '10.250.10.106:3307');
define('DB_NAME', 'idrg');
define('DB_USER', 'root1');
define('DB_PASS', 'root');
define('DB_CHARSET', 'latin1');

// Fungsi koneksi database
function getConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch(PDOException $e) {
        die("Koneksi database gagal: " . $e->getMessage());
    }
}
?>

