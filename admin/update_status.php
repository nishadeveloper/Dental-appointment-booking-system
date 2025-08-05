<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header("Location: ../public/login.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $appointment_id = $_GET['id'];
    $new_status = $_GET['status'];

    // Validate status
    $valid_statuses = ['Approved', 'Rejected'];
    if (!in_array($new_status, $valid_statuses)) {
        $_SESSION['error'] = "Invalid status value.";
        header("Location: dashboard.php");
        exit();
    }

    try {
        require '../includes/db_connect.php';
        $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $appointment_id]);

        $_SESSION['success'] = "Appointment status updated to $new_status successfully!";
        header("Location: dashboard.php");
        exit();
    } catch (PDOException $e) {
        error_log("Status update failed at " . date('Y-m-d H:i:s') . " - Error: " . $e->getMessage());
        $_SESSION['error'] = "Failed to update appointment status. Please try again.";
        header("Location: dashboard.php");
        exit();
    }
} else {
    $_SESSION['error'] = "Invalid request.";
    header("Location: dashboard.php");
    exit();
}
?>