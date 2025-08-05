<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$page_title = "Profile Management";
include '../includes/header.php'; // Adjusted to one level up

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
?>
    <section class="profile-section">
        <h2>Profile Management</h2>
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
        <?php
        require '../includes/db_connect.php'; // Adjusted to one level up
        $stmt = $pdo->prepare("SELECT name, email FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        if ($user) {
            echo "<div class='profile-details'>";
            echo "<p><strong>Name:</strong> " . htmlspecialchars($user['name']) . "</p>";
            echo "<p><strong>Email:</strong> " . htmlspecialchars($user['email']) . "</p>";
            echo "</div>";
        } else {
            echo "<p>No profile data found.</p>";
        }
        ?>
    </section>
<?php include '../includes/footer.php'; ?>