<?php
// config.php - Connessione al database

define('DB_HOST', 'localhost');
define('DB_NAME', 'fumetti_db');
define('DB_USER', 'root');       // Cambia con il tuo utente MySQL
define('DB_PASS', '');           // Cambia con la tua password MySQL

function connetti_db() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        die("Errore connessione DB: " . $e->getMessage());
    }
}
?>
