<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$page_title = "Bookings";
include '../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
    <section class="dashboard-section">
        <h2>Your Bookings</h2>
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
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['email']); ?>! Here are your appointments:</p>
        <?php
        require '../includes/db_connect.php';
        $stmt = $pdo->prepare("SELECT id, user_id, date, time, message, status, created_at FROM appointments WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $appointments = $stmt->fetchAll();
        ?>
        <table class="appointments-table">
            <thead>
                <tr>
                    <th>#</th>
                   
                    <th>Date</th>
                    <th>Time</th>
                    <th>Message</th>
                    <th>Status</th>
                  
                </tr>
            </thead>
            <tbody>
                <?php if ($appointments): ?>
                    <?php $row_number = 1; ?>
                    <?php foreach ($appointments as $appointment): ?>
                        <tr>
                            <td><?php echo $row_number++; ?></td>
                          
                            <td><?php echo htmlspecialchars($appointment['date']); ?></td>
                            <td><?php echo htmlspecialchars($appointment['time']); ?></td>
                            <td><?php echo htmlspecialchars($appointment['message'] ?: 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($appointment['status'] ?: 'N/A'); ?></td>
                            
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8">No bookings found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
    </section>
<?php include '../includes/footer.php'; ?>