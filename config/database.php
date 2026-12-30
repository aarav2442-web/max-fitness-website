
<?php

// Load local database configuration
$localConfigFile = __DIR__ . "/database.local.php";

if (!file_exists($localConfigFile)) {
    die("Database configuration file is missing.");
}

$config = require $localConfigFile;

$host = $config["host"];
$dbname = $config["dbname"];
$username = $config["username"];
$password = $config["password"];

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {

    error_log("Database connection failed: " . $e->getMessage());

    die("Unable to connect to the database. Please try again later.");

}

?>
