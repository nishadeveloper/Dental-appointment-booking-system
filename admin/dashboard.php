<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$page_title = "Admin Dashboard";

if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header("Location: ../public/login.php");
    exit();
}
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
        <!-- Side Navbar -->
        <nav class="admin-sidebar">
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="add_appointment.php">Add Appointment</a></li>
                <li><a href="../public/logout.php">Logout</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <section class="admin-content">
            <h2>Admin Dashboard</h2>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['email']); ?>! You are logged in as an admin.</p>
            <!-- Add admin-specific content here -->
            <?php
            require '../includes/db_connect.php';
            $stmt = $pdo->prepare("SELECT id, user_id, date, time, phone, message, status, created_at FROM appointments");
            $stmt->execute();
            $appointments = $stmt->fetchAll();
            ?>
            <table class="appointments-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>ID</th>
                        <th>User ID</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Phone</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Action</th> <!-- New Action column -->
                    </tr>
                </thead>
                <tbody>
                    <?php if ($appointments): ?>
                        <?php $row_number = 1; ?>
                        <?php foreach ($appointments as $appointment): ?>
                            <tr>
                                <td><?php echo $row_number++; ?></td>
                                <td><?php echo htmlspecialchars($appointment['id']); ?></td>
                                <td><?php echo htmlspecialchars($appointment['user_id']); ?></td>
                                <td><?php echo htmlspecialchars($appointment['date']); ?></td>
                                <td><?php echo htmlspecialchars($appointment['time']); ?></td>
                                <td><?php echo htmlspecialchars($appointment['phone']); ?></td>
                                <td><?php echo htmlspecialchars($appointment['message'] ?: 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($appointment['status']); ?></td>
                                <td><?php echo htmlspecialchars($appointment['created_at']); ?></td>
                                <td>
                                    <a href="update_status.php?id=<?php echo $appointment['id']; ?>&status=Approved">Approve</a> |
                                    <a href="update_status.php?id=<?php echo $appointment['id']; ?>&status=Rejected">Reject</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10">No appointments found.</td> <!-- Updated colspan to 10 -->
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </div>
