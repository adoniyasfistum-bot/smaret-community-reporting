
<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$message = "";
$bill = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $account = trim($_POST["account_number"] ?? "");
    $service = $_POST["service_type"] ?? "";

    if ($account === "" || !in_array($service, ["Water", "Electricity"], true)) {
        $message = "Please enter a valid account number and service.";
    } else {
        $stmt = $conn->prepare(
            "SELECT * FROM bills WHERE account_number = ? AND service_type = ? LIMIT 1"
        );
        $stmt->bind_param("ss", $account, $service);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $bill = $result->fetch_assoc();
        } else {
            $message = "No bill found. Please check your account number.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bill Check</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="login-container road-container">
    <h2>Bill Check / የቢል ማረጋገጫ</h2>

    <form method="POST">
        <label>Service Type / የአገልግሎት አይነት</label>
        <select name="service_type" required>
            <option value="">Select Service</option>
            <option value="Water">Water / ውሃ</option>
            <option value="Electricity">Electricity / መብራት</option>
        </select>

        <label>Account Number / የደንበኛ ቁጥር</label>
        <input
            type="text"
            name="account_number"
            placeholder="Example: WATER1001"
            required
        >

        <button type="submit">Check Bill / ቢል አረጋግጥ</button>
    </form>

    <?php if ($message !== ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <?php if ($bill): ?>
        <hr>
        <h3>Bill Information / የቢል መረጃ</h3>

        <p>
            Customer:
            <?php echo htmlspecialchars($bill["customer_name"]); ?>
        </p>

        <p>
            Account:
            <?php echo htmlspecialchars($bill["account_number"]); ?>
        </p>

        <p>
            Service:
            <?php echo htmlspecialchars($bill["service_type"]); ?>
        </p>

        <p>
            Amount:
            <?php echo number_format((float)$bill["amount"], 2); ?> ETB
        </p>

        <p>
            Due Date:
            <?php echo htmlspecialchars($bill["due_date"]); ?>
        </p>

        <p>
            Status:
            <?php echo htmlspecialchars($bill["status"]); ?>
        </p>
    <?php endif; ?>

    <p><a href="dashboard.php">Back to Dashboard</a></p>
</div>

</body>
</html>
