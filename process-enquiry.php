
<?php

require_once __DIR__ . "/config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$full_name = trim($_POST["full_name"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$email = trim($_POST["email"] ?? "");
$plan = trim($_POST["plan"] ?? "");
$message = trim($_POST["message"] ?? "");

if ($full_name === "" || $phone === "" || $plan === "") {
    die("Please fill in all required fields.");
}

if (!preg_match('/^[0-9+\-\s]{7,15}$/', $phone)) {
    die("Please enter a valid phone number.");
}

if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Please enter a valid email address.");
}

$allowed_plans = ["Monthly", "Quarterly", "Yearly"];

if (!in_array($plan, $allowed_plans, true)) {
    die("Invalid membership plan selected.");
}

try {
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

    header("Location: index.php?enquiry=success#contact");
    exit;

} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Something went wrong. Please try again.");
}

?>
