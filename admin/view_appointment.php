<?php
session_start();
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header("Location: ../public/login.html");
}
require '../includes/db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT a.*, u.name FROM appointments a JOIN users u ON a.user_id = u.id WHERE a.id = ?");
    $stmt->execute([$id]);
    $appointment = $stmt->fetch();
}
$page_title = "View Appointment";
include '../includes/header.php';
?>
    <section>
        <h2>Appointment Details</h2>
        <?php if ($appointment): ?>
            <p><strong>User:</strong> <?php echo $appointment['name']; ?></p>
            <p><strong>Date:</strong> <?php echo $appointment['date']; ?></p>
            <p><strong>Time:</strong> <?php echo $appointment['time']; ?></p>
            <p><strong>Message:</strong> <?php echo $appointment['message']; ?></p>
            <p><strong>Status:</strong> <?php echo $appointment['status']; ?></p>
            <a href="dashboard.php">Back to Dashboard</a>
        <?php else: ?>
            <p>Appointment not found.</p>
        <?php endif; ?>
    </section>
<?php include '../includes/footer.php'; ?>