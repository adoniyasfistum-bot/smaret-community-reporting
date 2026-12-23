
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$fullname = htmlspecialchars($_SESSION["fullname"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Smart Community Dashboard</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="dashboard-body">

<div class="sidebar">

    <h2>Smart Community</h2>
    <p>Smart Reporting System</p>

    <hr>

    <a href="dashboard.php">Home / መነሻ</a>
    <a href="road_report.php">Road Report / የመንገድ ችግር</a>
    <a href="water_report.php">Water Report / የውሃ ችግር</a>
    <a href="bill_check.php">Bill Check / የክፍያ ማረጋገጫ</a>
    <a href="my_reports.php">My Reports / የእኔ ሪፖርቶች</a>

    <a href="logout.php" class="logout">Logout / ውጣ</a>

</div>

<div class="main-content">

    <div class="topbar">
        <h2>Dashboard / ዋና ገጽ</h2>
        <span>Welcome, <?php echo $fullname; ?></span>
    </div>

    <div class="welcome">
        <h1>Welcome to Smart Community!</h1>
        <p>
            Report community problems easily.
            <br>
            የማህበረሰብ ችግሮችን በቀላሉ ሪፖርት ያድርጉ።
        </p>
    </div>

    <h2>Community Services / የማህበረሰብ አገልግሎቶች</h2>

    <div class="cards">

        <div class="service-card">
            <h1>🛣️</h1>
            <h3>Road Report</h3>
            <p>የመንገድ ችግር ሪፖርት</p>
            <a href="road_report.php">Report Now / ሪፖርት አድርግ</a>
        </div>

        <div class="service-card">
            <h1>💧</h1>
            <h3>Water Report</h3>
            <p>የውሃ ችግር ሪፖርት</p>
            <a href="water_report.php">Report Now / ሪፖርት አድርግ</a>
        </div>

        <div class="service-card">
            <h1>🧾</h1>
            <h3>Bill Check</h3>
            <p>የውሃና የመብራት ክፍያ ማረጋገጫ</p>
            <a href="bill_check.php">Check Bill / ክፍያ አረጋግጥ</a>
        </div>

        <div class="service-card">
            <h1>📋</h1>
            <h3>My Reports</h3>
            <p>ያቀረብኳቸው ሪፖርቶች</p>
            <a href="my_reports.php">View Reports / ሪፖርቶችን እይ</a>
        </div>

    </div>

    <div class="footer-dashboard">
        Smart Community Reporting System © 2026
    </div>

</div>

</body>
</html>
