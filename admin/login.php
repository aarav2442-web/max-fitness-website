
<?php
session_start();
require_once __DIR__ . "/../config/database.php";

if (isset($_SESSION["admin_id"])) {
    header("Location: enquiries.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare("SELECT id, password FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin["password"])) {
        session_regenerate_id(true);
        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_username"] = $username;

        header("Location: enquiries.php");
        exit;
    }

    $error = "Incorrect username or password.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MAX FITNESS Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">
<div class="container mt-5" style="max-width:420px;">
    <h2 class="text-center mb-4">MAX FITNESS ADMIN</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input class="form-control mb-3" name="username"
               placeholder="Username" required>

        <input class="form-control mb-3" type="password"
               name="password" placeholder="Password" required>

        <button class="btn btn-danger w-100">LOGIN</button>
    </form>
</div>
</body>
</html>
