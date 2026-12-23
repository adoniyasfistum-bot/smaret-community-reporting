
<?php
session_start();
require_once "db.php";

// Create CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Admin access protection
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
    header("Location: login.php");
    exit;
}

$message = "";

// Update report status
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // CSRF protection
    if (
        !isset($_POST["csrf_token"]) ||
        !isset($_SESSION["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        exit("Security check failed. Please go back and try again.");
    }

    $report_id = filter_input(INPUT_POST, "report_id", FILTER_VALIDATE_INT);
    $status = $_POST["status"] ?? "";

    $allowed_statuses = ["Pending", "In Progress", "Resolved"];

    if ($report_id && in_array($status, $allowed_statuses, true)) {

        $stmt = $conn->prepare(
            "UPDATE road_reports SET status = ? WHERE id = ?"
        );

        $stmt->bind_param("si", $status, $report_id);

        if ($stmt->execute()) {
            $message = "Report status updated successfully.";
        } else {
            $message = "Could not update report.";
        }

        $stmt->close();

    } else {
        $message = "Invalid report information.";
    }
}

// Get all road reports
$sql = "SELECT r.*, u.fullname, u.email
        FROM road_reports r
        JOIN users u ON r.user_id = u.id
        ORDER BY r.created_at DESC";

$reports = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Road Reports</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .report-card {
            background: white;
            padding: 18px;
            margin: 15px 0;
            border-radius: 10px;
            border-left: 5px solid #2563eb;
        }

        .report-card p {
            margin: 8px 0;
        }

        .report-card select,
        .report-card button {
            padding: 9px;
            margin-top: 8px;
        }
    </style>
</head>

<body>

<div class="login-container road-container">

    <h2>Admin Road Reports / የመንገድ ሪፖርቶች</h2>

    <?php if ($message !== ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <?php if ($reports && $reports->num_rows > 0): ?>

        <?php while ($report = $reports->fetch_assoc()): ?>

            <div class="report-card">

                <p><strong>Report ID:</strong>
                    <?php echo (int)$report["id"]; ?>
                </p>

                <p><strong>User:</strong>
                    <?php echo htmlspecialchars($report["fullname"]); ?>
                </p>

                <p><strong>Email:</strong>
                    <?php echo htmlspecialchars($report["email"]); ?>
                </p>

                <p><strong>Problem:</strong>
                    <?php echo htmlspecialchars($report["problem_type"]); ?>
                </p>

                <p><strong>Location:</strong>
                    <?php echo htmlspecialchars($report["location"]); ?>
                </p>

                <p><strong>Description:</strong>
                    <?php echo htmlspecialchars($report["description"]); ?>
                </p>

                <p><strong>Current Status:</strong>
                    <?php echo htmlspecialchars($report["status"]); ?>
                </p>

                <p><strong>Date:</strong>
                    <?php echo htmlspecialchars($report["created_at"]); ?>
                </p>

                <?php if (!empty($report["photo"])): ?>
                    <p>
                        <a href="<?php echo htmlspecialchars($report["photo"]); ?>"
                           target="_blank" rel="noopener">
                            View Photo
                        </a>
                    </p>
                <?php endif; ?>

                <form method="POST">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                    <input type="hidden"
                           name="report_id"
                           value="<?php echo (int)$report["id"]; ?>">

                    <label>Change Status:</label>

                    <select name="status" required>
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Resolved">Resolved</option>
                    </select>

                    <button type="submit">Update Status</button>

                </form>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>No road reports found.</p>

    <?php endif; ?>

    <p><a href="admin.php">Back to Admin Dashboard</a></p>

</div>

</body>
</html>
