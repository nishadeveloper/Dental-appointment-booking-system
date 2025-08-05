<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DentalCare - <?php echo isset($page_title) ? $page_title : 'Dentist Booking'; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="logo">DENTALCARE</div>
        <nav>
            <ul>
                <li><a href="../public/index.php#home">Home</a></li>
                <li><a href="../public/index.php#about">About Us</a></li>
                <li><a href="../public/index.php#services">Services</a></li>
                <li><a href="../public/index.php#process">Work Process</a></li>
                <li><a href="../public/index.php#reviews">Reviews</a></li>
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <li><a href="../public/login.php" class="btn">Login</a></li>
                    <li><a href="../public/register.php" class="btn">Register Here</a></li>
                    <li><a href="../public/login.php" class="btn">Book Appointment</a></li>
                <?php else: ?>
                    <li class="profile-icon">
                        <img src="../assets/images/profile.png" alt="Profile" class="profile-img" onclick="toggleDropdown()">
                        <div id="profile-dropdown" class="dropdown-content">
                            <a href="../public/dashboard.php">Bookings</a>
                            <a href="../user/profile.php">Profile </a>
                            <a href="../public/logout.php">Logout</a>
                        </div>
                    </li>
                    <li><a href="../public/booking.php" class="btn">Book Appointment</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    <script>
        function toggleDropdown() {
            document.getElementById("profile-dropdown").classList.toggle("show");
        }
        window.onclick = function(event) {
            if (!event.target.matches('.profile-img')) {
                var dropdowns = document.getElementsByClassName("dropdown-content");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }
    </script>