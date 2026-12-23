
<?php
session_start();

require_once "db.php";

// Create CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Admin access protection
if (!isset($_SESSION["user_id"]) || 
    !isset($_SESSION["role"]) || 
    $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

$message = "";

// Update water report status
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_POST["csrf_token"]) || !isset($_SESSION["csrf_token"])) {
    exit("Token is missing. Please login again.");
}

if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])) {
    exit("Token mismatch. Please login again.");
}

    $report_id = filter_input(INPUT_POST, "report_id", FILTER_VALIDATE_INT);
    $status = $_POST["status"] ?? "";

    $allowed_statuses = ["Pending", "In Progress", "Resolved"];

    if ($report_id && in_array($status, $allowed_statuses, true)) {

        $stmt = $conn->prepare(
            "UPDATE water_reports SET status = ? WHERE id = ?"
        );

        $stmt->bind_param("si", $status, $report_id);

        if ($stmt->execute()) {
            $message = "Water report status updated successfully.";
        } else {
            $message = "Could not update report.";
        }

        $stmt->close();

    } else {
        $message = "Invalid report information.";
    }
}

// Get all water reports
$sql = "SELECT * FROM water_reports ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Water Reports</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f5f9;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 950px;
            margin: auto;
        }

        h1 {
            color: #174b75;
            text-align: center;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            background: #174b75;
            color: white;
            padding: 10px 16px;
            border-radius: 5px;
        }

        .message {
            background: #e0f4e5;
            color: #17652b;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .report {
            background: white;
            padding: 18px;
            margin-bottom: 18px;
            border-radius: 8px;
            box-shadow: 0 2px 7px rgba(0,0,0,0.08);
        }

        .report p {
            margin: 8px 0;
        }

        select {
            padding: 8px;
            margin: 8px 0;
        }

        button {
            background: #174b75;
            color: white;
            border: none;
            padding: 9px 14px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #0e3555;
        }

        .empty {
            background: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Water Reports Management</h1>

    <a class="back" href="admin.php">Back to Admin Dashboard</a>

    <?php if ($message !== ""): ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($result && $result->num_rows > 0): ?>

        <?php while ($report = $result->fetch_assoc()): ?>

            <div class="report">

                <h3>Water Report #<?php echo (int)$report["id"]; ?></h3>

                <?php foreach ($report as $key => $value): ?>
                    <?php if ($key !== "id"): ?>
                        <p>
                            <strong>
                                <?php echo htmlspecialchars(ucwords(str_replace("_", " ", $key))); ?>:
                            </strong>

                            <?php echo htmlspecialchars((string)($value ?? "")); ?>
                        </p>
                    <?php endif; ?>
                <?php endforeach; ?>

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

        <div class="empty">
            No water reports found.
        </div>

    <?php endif; ?>

</div>
</body>
</html>
