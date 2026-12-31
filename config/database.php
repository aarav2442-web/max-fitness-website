
<?php

// Load local database configuration
$localConfigFile = __DIR__ . "/database.local.php";

// Check whether local configuration exists
if (!file_exists($localConfigFile)) {
    error_log("Database configuration file is missing.");
    die("Database configuration is unavailable. Please contact the administrator.");
}

// Load configuration
$config = require $localConfigFile;

// Validate configuration
$requiredSettings = ["host", "dbname", "username", "password"];

foreach ($requiredSettings as $setting) {
    if (!array_key_exists($setting, $config)) {
        error_log("Missing database configuration setting: " . $setting);
        die("Database configuration is invalid. Please contact the administrator.");
    }
}

// Get database credentials
$host = $config["host"];
$dbname = $config["dbname"];
$username = $config["username"];
$password = $config["password"];

try {

    // Create secure PDO connection
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {

    // Store detailed error in server log only
    error_log("Database connection failed: " . $e->getMessage());

    // Show safe message to visitors
    die("Unable to connect to the database. Please try again later.");

}

?>
