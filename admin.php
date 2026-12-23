
<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

function getCount($conn, $sql) {
    $result = $conn->query($sql);
    if (!$result) {
        return 0;
    }
    return (int)$result->fetch_assoc()["total"];
}

$users_total = getCount($conn, "SELECT COUNT(*) AS total FROM users");

$road_total = getCount($conn, "SELECT COUNT(*) AS total FROM road_reports");

$water_total = getCount($conn, "SELECT COUNT(*) AS total FROM water_reports");

$pending_road = getCount($conn,
    "SELECT COUNT(*) AS total FROM road_reports WHERE status = 'Pending'");

$pending_water = getCount($conn,
    "SELECT COUNT(*) AS total FROM water_reports WHERE status = 'Pending'");

$pending_total = $pending_road + $pending_water;

$resolved_road = getCount($conn,
    "SELECT COUNT(*) AS total FROM road_reports WHERE status = 'Resolved'");

$resolved_water = getCount($conn,
    "SELECT COUNT(*) AS total FROM water_reports WHERE status = 'Resolved'");

$resolved_total = $resolved_road + $resolved_water;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .admin-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }

        .stat-card {
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        .stat-card h2 {
            color: #2563eb;
            font-size: 30px;
        }

        .admin-links a {
            display: block;
            background: #2563eb;
            color: white;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="login-container road-container">

    <h2>Admin Dashboard</h2>
    <h3>Welcome, <?php echo htmlspecialchars($_SESSION["fullname"]); ?>!</h3>
    <p>የአስተዳዳሪ መቆጣጠሪያ ገጽ</p>

    <div class="admin-stats">

        <div class="stat-card">
            <h3>Total Users</h3>
            <h2><?php echo $users_total; ?></h2>
        </div>

        <div class="stat-card">
            <h3>Road Reports</h3>
            <h2><?php echo $road_total; ?></h2>
        </div>

        <div class="stat-card">
            <h3>Water Reports</h3>
            <h2><?php echo $water_total; ?></h2>
        </div>

        <div class="stat-card">
            <h3>Pending Reports</h3>
            <h2><?php echo $pending_total; ?></h2>
        </div>

        <div class="stat-card">
            <h3>Resolved Reports</h3>
            <h2><?php echo $resolved_total; ?></h2>
        </div>

    </div>

    <h3>Manage Reports / ሪፖርቶችን አስተዳድር</h3>

    <div class="admin-links">
        <a href="admin_road_reports.php">View Road Reports</a>

        <a href="admin_water_reports.php">View Water Reports</a>

        <a href="dashboard.php">User Dashboard</a>

        <a href="logout.php">Logout</a>
    </div>

</div>

</body>
</html>
