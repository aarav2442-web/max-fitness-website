
<?php
session_start();

// Check admin login
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

// Database connection
require_once __DIR__ . "/../config/database.php";

// Generate CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$csrf_token = $_SESSION["csrf_token"];

// Search functionality
$search = trim($_GET["search"] ?? "");
$search = mb_substr($search, 0, 100);

if ($search !== "") {

    $stmt = $pdo->prepare(
        "SELECT * FROM membership_enquiries
         WHERE full_name LIKE :name OR phone LIKE :phone
         ORDER BY created_at DESC"
    );

    $term = "%" . $search . "%";

    $stmt->execute([
        ":name" => $term,
        ":phone" => $term
    ]);

} else {

    $stmt = $pdo->query(
        "SELECT * FROM membership_enquiries
         ORDER BY created_at DESC"
    );
}

$enquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Dashboard statistics
$stats = $pdo->query(
    "SELECT
        COUNT(*) AS total,
        SUM(status = 'new') AS new_count,
        SUM(status = 'contacted') AS contacted_count,
        SUM(status = 'closed') AS closed_count
     FROM membership_enquiries"
)->fetch(PDO::FETCH_ASSOC);

// Secure output function
function e($value) {
    return htmlspecialchars(
        (string)($value ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>MAX FITNESS | Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        body {
            background: #0b0b0b;
            color: #fff;
            font-family: Arial, sans-serif;
        }

        .topbar {
            background: #151515;
            border-bottom: 1px solid #292929;
        }

        .brand {
            color: #e50914;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .stat-card {
            background: #171717;
            border: 1px solid #292929;
            border-radius: 12px;
            padding: 22px;
            height: 100%;
        }

        .stat-card h2 {
            color: #e50914;
            font-weight: 800;
        }

        .dashboard-card {
            background: #151515;
            border: 1px solid #292929;
            border-radius: 12px;
            padding: 22px;
        }

        .form-control,
        .form-select {
            background: #222;
            color: white;
            border: 1px solid #444;
        }

        .form-control:focus,
        .form-select:focus {
            background: #222;
            color: white;
            border-color: #e50914;
            box-shadow: none;
        }

        .form-control::placeholder {
            color: #999;
        }

        .form-select option {
            background: #222;
            color: white;
        }

        .table {
            --bs-table-bg: #171717;
            --bs-table-color: #fff;
            --bs-table-border-color: #333;
            vertical-align: middle;
        }

        .table th {
            color: #e50914;
            white-space: nowrap;
        }

        .status-form {
            min-width: 135px;
        }

        .btn-red {
            background: #e50914;
            color: white;
            border: none;
        }

        .btn-red:hover {
            background: #bd0710;
            color: white;
        }

        .muted {
            color: #999;
        }

        .alert {
            border-radius: 8px;
        }

        @media (max-width: 768px) {

            .dashboard-card {
                padding: 15px;
            }

            .search-form {
                width: 100%;
            }

            .search-form input {
                min-width: 0;
            }

        }

    </style>

</head>

<body>

<!-- TOP NAVIGATION -->

<nav class="topbar p-3">

    <div class="container-fluid d-flex justify-content-between align-items-center">

        <h4 class="brand mb-0">
            MAX FITNESS
        </h4>

        <div>

            <span class="text-secondary me-3">
                <?= e($_SESSION["admin_username"] ?? "Admin") ?>
            </span>

            <a href="logout.php"
               class="btn btn-outline-danger btn-sm">
                Logout
            </a>

        </div>

    </div>

</nav>


<!-- DASHBOARD CONTENT -->

<div class="container-fluid p-3 p-md-4">

    <div class="mb-4">

        <h2>Dashboard</h2>

        <p class="muted">
            Manage your gym membership enquiries.
        </p>

    </div>


    <!-- SUCCESS AND ERROR MESSAGES -->

    <?php if (isset($_GET["updated"])): ?>

        <div class="alert alert-success">
            Enquiry status updated successfully.
        </div>

    <?php endif; ?>


    <?php if (isset($_GET["deleted"])): ?>

        <div class="alert alert-success">
            Enquiry deleted successfully.
        </div>

    <?php endif; ?>


    <?php if (isset($_GET["error"])): ?>

        <div class="alert alert-danger">
            Invalid request. Please try again.
        </div>

    <?php endif; ?>


    <!-- STATISTICS -->

    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-3">

            <div class="stat-card">

                <p class="muted mb-1">
                    Total Enquiries
                </p>

                <h2>
                    <?= (int)$stats["total"] ?>
                </h2>

            </div>

        </div>


        <div class="col-6 col-lg-3">

            <div class="stat-card">

                <p class="muted mb-1">
                    New
                </p>

                <h2>
                    <?= (int)$stats["new_count"] ?>
                </h2>

            </div>

        </div>


        <div class="col-6 col-lg-3">

            <div class="stat-card">

                <p class="muted mb-1">
                    Contacted
                </p>

                <h2>
                    <?= (int)$stats["contacted_count"] ?>
                </h2>

            </div>

        </div>


        <div class="col-6 col-lg-3">

            <div class="stat-card">

                <p class="muted mb-1">
                    Closed
                </p>

                <h2>
                    <?= (int)$stats["closed_count"] ?>
                </h2>

            </div>

        </div>

    </div>


    <!-- MEMBERSHIP ENQUIRIES -->

    <div class="dashboard-card">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

            <h4 class="mb-0">
                Membership Enquiries
            </h4>


            <!-- SEARCH FORM -->

            <form method="GET"
                  class="d-flex gap-2 search-form">

                <input
                    type="search"
                    name="search"
                    class="form-control"
                    placeholder="Search name or phone"
                    value="<?= e($search) ?>"
                    maxlength="100"
                >

                <button type="submit" class="btn btn-red">
                    Search
                </button>

                <a href="enquiries.php"
                   class="btn btn-secondary">
                    Reset
                </a>

            </form>

        </div>


        <!-- ENQUIRIES TABLE -->

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Plan</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Delete</th>

                    </tr>

                </thead>


                <tbody>

                    <?php if (empty($enquiries)): ?>

                        <tr>

                            <td colspan="8"
                                class="text-center muted py-4">

                                No enquiries found.

                            </td>

                        </tr>

                    <?php else: ?>

                        <?php foreach ($enquiries as $item): ?>

                            <tr>

                                <!-- ID -->

                                <td>
                                    <?= (int)$item["id"] ?>
                                </td>


                                <!-- CUSTOMER -->

                                <td>

                                    <strong>
                                        <?= e($item["full_name"]) ?>
                                    </strong>

                                    <br>

                                    <small class="muted">
                                        <?= e($item["email"]) ?>
                                    </small>

                                </td>


                                <!-- PHONE -->

                                <td>
                                    <?= e($item["phone"]) ?>
                                </td>


                                <!-- PLAN -->

                                <td>
                                    <?= e($item["plan"]) ?>
                                </td>


                                <!-- MESSAGE -->

                                <td>
                                    <?= e($item["message"]) ?>
                                </td>


                                <!-- STATUS UPDATE FORM -->

                                <td>

                                    <form
                                        method="POST"
                                        action="update-status.php"
                                        class="status-form"
                                    >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int)$item["id"] ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e($csrf_token) ?>"
                                        >

                                        <select
                                            name="status"
                                            class="form-select form-select-sm"
                                            onchange="this.form.submit()"
                                        >

                                            <option value="new"
                                                <?= $item["status"] === "new" ? "selected" : "" ?>>
                                                New
                                            </option>

                                            <option value="contacted"
                                                <?= $item["status"] === "contacted" ? "selected" : "" ?>>
                                                Contacted
                                            </option>

                                            <option value="closed"
                                                <?= $item["status"] === "closed" ? "selected" : "" ?>>
                                                Closed
                                            </option>

                                        </select>

                                    </form>

                                </td>


                                <!-- DATE -->

                                <td>
                                    <?= e($item["created_at"]) ?>
                                </td>


                                <!-- DELETE FORM -->

                                <td>

                                    <form
                                        method="POST"
                                        action="delete-enquiry.php"
                                        onsubmit="return window.confirm('Are you sure you want to delete this enquiry? This action cannot be undone.');"
                                    >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int)$item["id"] ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e($csrf_token) ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                        >
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>
