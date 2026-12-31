
<?php

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Allow POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Verify CSRF token
if (
    !isset($_POST["csrf_token"]) ||
    !isset($_SESSION["enquiry_csrf"]) ||
    !hash_equals($_SESSION["enquiry_csrf"], $_POST["csrf_token"])
) {
    http_response_code(403);
    die("Invalid request. Please refresh the page and try again.");
}

// Load database connection
require_once __DIR__ . "/config/database.php";

// Collect form data
$full_name = trim($_POST["full_name"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$email = trim($_POST["email"] ?? "");
$plan = trim($_POST["plan"] ?? "");
$message = trim($_POST["message"] ?? "");

// Validate required fields
if ($full_name === "" || $phone === "" || $plan === "") {
    die("Please fill in all required fields.");
}

// Validate input lengths
if (strlen($full_name) > 100) {
    die("Name must not exceed 100 characters.");
}

if (strlen($phone) > 15) {
    die("Phone number is too long.");
}

if (strlen($email) > 100) {
    die("Email address is too long.");
}

if (strlen($message) > 1000) {
    die("Message must not exceed 1000 characters.");
}

// Validate phone number
if (!preg_match('/^[0-9+\-\s]{7,15}$/', $phone)) {
    die("Please enter a valid phone number.");
}

// Validate email address
if (
    $email !== "" &&
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    die("Please enter a valid email address.");
}

// Validate membership plan
$allowed_plans = ["Monthly", "Quarterly", "Yearly"];

if (!in_array($plan, $allowed_plans, true)) {
    die("Invalid membership plan selected.");
}

try {

    // Insert enquiry using prepared statement
    $sql = "INSERT INTO membership_enquiries
            (full_name, phone, email, plan, message)
            VALUES
            (:full_name, :phone, :email, :plan, :message)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":full_name" => $full_name,
        ":phone" => $phone,
        ":email" => $email !== "" ? $email : null,
        ":plan" => $plan,
        ":message" => $message
    ]);

    // Remove CSRF token after successful submission
    unset($_SESSION["enquiry_csrf"]);

    // Redirect after successful submission
    header("Location: index.php?enquiry=success#contact");
    exit;

} catch (PDOException $e) {

    // Log detailed error privately
    error_log("Membership enquiry error: " . $e->getMessage());

    // Display safe error message
    die("Something went wrong. Please try again.");

}

?>
