
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

// If admin is already logged in, redirect to dashboard
if (isset($_SESSION["admin_id"])) {
    header("Location: enquiries.php");
    exit;
}

$error = "";

// Generate CSRF token
if (empty($_SESSION["login_csrf"])) {
    $_SESSION["login_csrf"] = bin2hex(random_bytes(32));
}

// Handle login form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verify CSRF token
    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["login_csrf"], $_POST["csrf_token"])
    ) {
        die("Invalid request. Please refresh the page and try again.");
    }

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $error = "Please enter your username and password.";
    } else {

        // Fetch admin using prepared statement
        $stmt = $pdo->prepare(
            "SELECT id, username, password FROM admins WHERE username = ? LIMIT 1"
        );

        $stmt->execute([$username]);

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify password
        if ($admin && password_verify($password, $admin["password"])) {

            // Regenerate session ID after successful login
            session_regenerate_id(true);

            // Store admin session details
            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["admin_username"] = $admin["username"];

            // Remove old CSRF token
            unset($_SESSION["login_csrf"]);

            // Redirect to admin dashboard
            header("Location: enquiries.php");
            exit;

        } else {
            $error = "Incorrect username or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MAX FITNESS Admin Login</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-dark text-white">

    <div class="container mt-5" style="max-width:420px;">

        <h2 class="text-center mb-4">
            MAX FITNESS ADMIN
        </h2>

        <?php if ($error !== ""): ?>

            <div class="alert alert-danger">
                <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="">

            <!-- CSRF Protection -->
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION["login_csrf"], ENT_QUOTES, "UTF-8") ?>"
            >

            <!-- Username -->
            <input
                class="form-control mb-3"
                type="text"
                name="username"
                placeholder="Username"
                autocomplete="username"
                required
            >

            <!-- Password -->
            <input
                class="form-control mb-3"
                type="password"
                name="password"
                placeholder="Password"
                autocomplete="current-password"
                required
            >

            <!-- Login Button -->
            <button
                type="submit"
                class="btn btn-danger w-100"
            >
                LOGIN
            </button>

        </form>

    </div>

</body>
</html>
