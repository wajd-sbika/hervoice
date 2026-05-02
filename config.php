<?php
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3307');
define('DB_NAME', 'hervoice');
define('DB_USER', 'root');
define('DB_PASS', '');

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die("<div style='font-family:sans-serif;padding:20px;background:#fee;border:1px solid #f00;margin:20px;border-radius:8px'>
                <strong>Erreur de connexion BDD :</strong> " . htmlspecialchars($e->getMessage()) . "
                <br><small>Vérifiez que XAMPP/MySQL est bien démarré et que la base 'hervoice' existe.</small>
            </div>");
        }
    }
    return $pdo;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SITE_NAME', 'HerVoice');
define('SITE_URL', 'http://localhost/hervoice');
?>