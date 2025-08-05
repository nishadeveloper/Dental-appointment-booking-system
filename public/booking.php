<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$page_title = "Book Appointment";
include '../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
    <section class="booking-section">
        <h2>Book Your Appointment</h2>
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
        <form action="submit_booking.php" method="POST" class="booking-form">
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
                <input type="tel" id="phone" name="phone" placeholder="Enter phone number" required>
            </div>
            <div class="form-group">
                <label for="message">Message (Optional):</label>
                <textarea id="message" name="message" rows="4" placeholder="Any additional notes..."></textarea>
            </div>
            <button type="submit" class="booking-btn">Submit Appointment</button>
        </form>
    </section>
<?php include '../includes/footer.php'; ?>