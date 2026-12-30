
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

// Get enquiry ID and status
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$status = $_POST["status"] ?? "";

// Allowed statuses
$allowed_statuses = [
    "new",
    "contacted",
    "closed"
];

// Validate input
if (!$id || !in_array($status, $allowed_statuses, true)) {
    header("Location: enquiries.php?error=invalid");
    exit;
}

// Update database
$stmt = $pdo->prepare(
    "UPDATE membership_enquiries
     SET status = ?
     WHERE id = ?"
);

$stmt->execute([$status, $id]);

// Redirect back
header("Location: enquiries.php?updated=1");
exit;
