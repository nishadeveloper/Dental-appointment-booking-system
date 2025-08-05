<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$page_title = "Add Appointment";

if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header("Location: ../public/login.php");
    exit();
}

// Fetch the next user ID
require '../includes/db_connect.php';
$stmt = $pdo->query("SELECT MAX(id) as max_id FROM users");
$max_id = $stmt->fetchColumn();
$next_user_id = $max_id ? $max_id + 1 : 1; // If no users, start with 1
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="../assets/css/Admin/sidenavbar.css">
</head>
<body>
    <div class="admin-container">
        <nav class="admin-sidebar">
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="add_appointment.php">Add Appointment</a></li>
                <li><a href="../public/logout.php">Logout</a></li>
            </ul>
        </nav>
        <section class="admin-content">
            <h2>Add Appointment</h2>
            <?php
            if (isset($_SESSION['success'])) {
                echo "<p style='color: green;'>" . htmlspecialchars($_SESSION['success']) . "</p>";
                unset($_SESSION['success']);
            }
            if (isset($_SESSION['error'])) {
                echo "<p style='color: red;'>" . htmlspecialchars($_SESSION['error']) . "</p>";
                unset($_SESSION['error']);
            }
            ?>
            <form action="add_appointment.php" method="POST" class="booking-form">
                <div class="form-group">
                    <label for="user_id">User ID:</label>
                    <input type="number" id="user_id" name="user_id" value="<?php echo htmlspecialchars($next_user_id); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="date">Date:</label>
                    <input type="date" id="date" name="date" required>
                </div>
                <div class="form-group">
                    <label for="time">Time:</label>
                    <input type="time" id="time" name="time" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number:</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>
                <div class="form-group">
                    <label for="message">Message (Optional):</label>
                    <textarea id="message" name="message" rows="4" placeholder="Any additional notes..."></textarea>
                </div>
                <button type="submit" class="booking-btn">Add Appointment</button>
            </form>
        </section>
    </div>


<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $message = $_POST['message'] ?? '';

    error_log("Submission data: user_id=$user_id, date=$date, time=$time, phone=$phone, message=$message");

    if (empty($date) || empty($time) || empty($phone)) {
        $_SESSION['error'] = "Date, time, and phone number are required.";
        header("Location: add_appointment.php");
        exit();
    }

    try {
        require '../includes/db_connect.php';
        $stmt = $pdo->prepare("INSERT INTO appointments (user_id, date, time, phone, message, status, created_at) VALUES (?, ?, ?, ?, ?, 'Approved', NOW())");
        $stmt->execute([$user_id, $date, $time, $phone, $message]);
        error_log("Appointment added successfully for user_id: $user_id");

        $_SESSION['success'] = "Appointment added successfully!";
        header("Location: dashboard.php");
        exit();
    } catch (PDOException $e) {
        error_log("Appointment addition failed at " . date('Y-m-d H:i:s') . " - Error: " . $e->getMessage());
        $_SESSION['error'] = "Failed to add appointment. Please try again.";
        header("Location: add_appointment.php");
        exit();
    }
}
?>