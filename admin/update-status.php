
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
if (
    !$id ||
    !is_string($status) ||
    !in_array($status, $allowed_statuses, true)
) {
    header("Location: enquiries.php?error=invalid");
    exit;
}

// Database connection
require_once __DIR__ . "/../config/database.php";

try {

    // Update enquiry status
    $stmt = $pdo->prepare(
        "UPDATE membership_enquiries
         SET status = ?
         WHERE id = ?"
    );

    $stmt->execute([$status, $id]);

    // Check whether enquiry exists
    if ($stmt->rowCount() === 0) {

        $check = $pdo->prepare(
            "SELECT id, status
             FROM membership_enquiries
             WHERE id = ?
             LIMIT 1"
        );

        $check->execute([$id]);

        $existing = $check->fetch(PDO::FETCH_ASSOC);

        if (!$existing) {
            header("Location: enquiries.php?error=notfound");
            exit;
        }
    }

    // Redirect back after successful update
    header("Location: enquiries.php?updated=1");
    exit;

} catch (PDOException $e) {

    // Log detailed error privately
    error_log("Status update failed: " . $e->getMessage());

    http_response_code(500);
    exit("Unable to update enquiry status. Please try again later.");

}

?>
