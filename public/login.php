<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$page_title = "Login to Book Appointment";
include '../includes/header.php';
?>
    <section class="login-section">
        <h2>Login to Book Appointment</h2>
        <?php
        if (isset($_SESSION['error'])) {
            echo "<p style='color: red;'>" . htmlspecialchars($_SESSION['error']) . "</p>";
            unset($_SESSION['error']);
        }
        ?>
        <form action="login.php" method="POST" class="login-form">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="login-btn">Login</button>
            <p class="register-link">Don't have an account? <a href="register.php">Register</a></p>
        </form>
    </section>
<?php include '../includes/footer.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    error_log("Login attempt at " . date('Y-m-d H:i:s') . " - Email: $email, Password: $password");

    // Hardcoded admin check
    if ($email === 'admin@gmail.com' && $password === 'admin123') {
        $_SESSION['user_id'] = 1; // Arbitrary admin user_id
        $_SESSION['email'] = $email;
        $_SESSION['is_admin'] = true;
        error_log("Admin login successful at " . date('Y-m-d H:i:s'));
        header("Location: ../admin/dashboard.php"); // Redirect to admin dashboard
        exit();
    }

    // Regular user login via database
    require '../includes/db_connect.php';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    error_log("User found: " . print_r($user, true));

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['is_admin'] = ($email === 'admin@gmail.com') ? true : false;
        error_log("Login successful for user_id: " . $user['id'] . " at " . date('Y-m-d H:i:s'));
        header("Location: " . ($_SESSION['is_admin'] ? "../admin/dashboard.php" : "dashboard.php"));
        exit();
    } else {
        error_log("Login failed at " . date('Y-m-d H:i:s') . " - User: " . ($user ? "Password mismatch" : "User not found") . " for email: $email");
        $_SESSION['error'] = "Invalid email or password.";
        header("Location: login.php");
        exit();
    }
}
?>