
<?php

session_start();

// Check admin login
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: enquiries.php");
    exit;
}

// Validate CSRF token
$token = $_POST["csrf_token"] ?? "";

if (
    empty($_SESSION["csrf_token"]) ||
    !is_string($token) ||
    !hash_equals($_SESSION["csrf_token"], $token)
) {
    http_response_code(403);
    exit("Invalid security token. Please refresh the dashboard and try again.");
}

// Get enquiry ID
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

// Validate ID
if (!$id || $id <= 0) {
    header("Location: enquiries.php?error=invalid");
    exit;
}

// Database connection
require_once __DIR__ . "/../config/database.php";

try {

    // Delete enquiry using prepared statement
    $stmt = $pdo->prepare(
        "DELETE FROM membership_enquiries
         WHERE id = ?"
    );

    $stmt->execute([$id]);

    // Check whether a record was deleted
    if ($stmt->rowCount() === 0) {
        header("Location: enquiries.php?error=notfound");
        exit;
    }

    // Redirect after successful deletion
    header("Location: enquiries.php?deleted=1");
    exit;

} catch (PDOException $e) {

    // Log detailed error privately
    error_log("Enquiry deletion failed: " . $e->getMessage());

    http_response_code(500);
    exit("Unable to delete enquiry. Please try again later.");

}

?>
