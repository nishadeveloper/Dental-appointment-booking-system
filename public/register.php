<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$page_title = "Register to Book Appointment";
include '../includes/header.php';
?>
    <section class="register-section">
        <h2>Register to Book Appointment</h2>
        <?php
        if (isset($_SESSION['error'])) {
            echo "<p style='color: red;'>" . htmlspecialchars($_SESSION['error']) . "</p>";
            unset($_SESSION['error']);
        }
        if (isset($_SESSION['success'])) {
            echo "<p style='color: green;'>" . htmlspecialchars($_SESSION['success']) . "</p>";
            unset($_SESSION['success']);
        }
        ?>
        <form action="register.php" method="POST" class="register-form">
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" placeholder="Name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="register-btn">Register</button>
            <p class="login-link">Already have an account? <a href="login.php">Login</a></p>
        </form>
    </section>
<?php include '../includes/footer.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    error_log("Registration attempt at " . date('Y-m-d H:i:s') . " - Name: $name, Email: $email, Password: $password");

    require '../includes/db_connect.php';

    $stmt = $pdo->prepare("SELECT email FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $_SESSION['error'] = "Email already registered.";
        header("Location: register.php");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    error_log("Hashed password: $hashed_password");

    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, created_at) VALUES (?, ?, ?, NOW())");
    try {
        $stmt->execute([$name, $email, $hashed_password]);
        $_SESSION['success'] = "Registration successful! Please log in.";
        error_log("Registration successful for email: $email at " . date('Y-m-d H:i:s'));
        header("Location: login.php");
        exit();
    } catch (PDOException $e) {
        error_log("Registration failed at " . date('Y-m-d H:i:s') . " - Error: " . $e->getMessage());
        $_SESSION['error'] = "Registration failed. Please try again.";
        header("Location: register.php");
        exit();
    }
}
?>