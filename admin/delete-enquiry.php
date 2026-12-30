
<?php
session_start();

// Check admin login
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

// Database connection
require_once __DIR__ . "/../config/database.php";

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
if (!$id) {
    header("Location: enquiries.php?error=invalid");
    exit;
}

// Delete enquiry
$stmt = $pdo->prepare(
    "DELETE FROM membership_enquiries
     WHERE id = ?"
);

$stmt->execute([$id]);

// Redirect back
header("Location: enquiries.php?deleted=1");
exit;
