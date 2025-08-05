<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require '../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please log in to book an appointment.";
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $message = $_POST['message'] ?? ''; // Handle empty message

    if (empty($date) || empty($time) || empty($phone)) {
        $_SESSION['error'] = "Date, time, and phone number are required.";
        header("Location: booking.php");
        exit();
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO appointments (user_id, date, time, phone, message, status, created_at) VALUES (?, ?, ?, ?, ?, 'Pending', NOW())");
        $stmt->execute([$user_id, $date, $time, $phone, $message]);

        $_SESSION['success'] = "Appointment booked successfully!";
        header("Location: dashboard.php");
        exit();
    } catch (PDOException $e) {
        error_log("Appointment booking failed at " . date('Y-m-d H:i:s') . " - Error: " . $e->getMessage());
        $_SESSION['error'] = "Failed to book appointment. Please try again.";
        header("Location: booking.php");
        exit();
    }
} else {
    header("Location: booking.php");
    exit();
}
?>