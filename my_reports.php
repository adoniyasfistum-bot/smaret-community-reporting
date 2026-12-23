
<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

// Get Road Reports
$road_stmt = $conn->prepare(
    "SELECT id, problem_type, location, description, status, created_at
     FROM road_reports
     WHERE user_id = ?
     ORDER BY created_at DESC"
);
$road_stmt->bind_param("i", $user_id);
$road_stmt->execute();
$road_reports = $road_stmt->get_result();

// Get Water Reports
$water_stmt = $conn->prepare(
    "SELECT id, problem_type, location, description, status, created_at
     FROM water_reports
     WHERE user_id = ?
     ORDER BY created_at DESC"
);
$water_stmt->bind_param("i", $user_id);
$water_stmt->execute();
$water_reports = $water_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Reports</title>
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
        .status {
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="login-container road-container">
    <h2>My Reports / የእኔ ሪፖርቶች</h2>

    <h3>Road Reports / የመንገድ ሪፖርቶች</h3>

    <?php if ($road_reports->num_rows > 0): ?>
        <?php while ($report = $road_reports->fetch_assoc()): ?>
            <div class="report-card">
                <p><strong>Problem:</strong>
                    <?php echo htmlspecialchars($report["problem_type"]); ?>
                </p>
                <p><strong>Location:</strong>
                    <?php echo htmlspecialchars($report["location"]); ?>
                </p>
                <p><strong>Description:</strong>
                    <?php echo htmlspecialchars($report["description"]); ?>
                </p>
                <p><strong>Status:</strong>
                    <span class="status">
                        <?php echo htmlspecialchars($report["status"]); ?>
                    </span>
                </p>
                <p><strong>Date:</strong>
                    <?php echo htmlspecialchars($report["created_at"]); ?>
                </p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No road reports found. / ምንም የመንገድ ሪፖርት የለም።</p>
    <?php endif; ?>

    <h3>Water Reports / የውሃ ሪፖርቶች</h3>

    <?php if ($water_reports->num_rows > 0): ?>
        <?php while ($report = $water_reports->fetch_assoc()): ?>
            <div class="report-card">
                <p><strong>Problem:</strong>
                    <?php echo htmlspecialchars($report["problem_type"]); ?>
                </p>
                <p><strong>Location:</strong>
                    <?php echo htmlspecialchars($report["location"]); ?>
                </p>
                <p><strong>Description:</strong>
                    <?php echo htmlspecialchars($report["description"]); ?>
                </p>
                <p><strong>Status:</strong>
                    <span class="status">
                        <?php echo htmlspecialchars($report["status"]); ?>
                    </span>
                </p>
                <p><strong>Date:</strong>
                    <?php echo htmlspecialchars($report["created_at"]); ?>
                </p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No water reports found. / ምንም የውሃ ሪፖርት የለም።</p>
    <?php endif; ?>

    <p><a href="dashboard.php">Back to Dashboard</a></p>
</div>

</body>
</html>

<?php
$road_stmt->close();
$water_stmt->close();
?>
