<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}
require 'includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];

    $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
    $stmt->execute([$name, $email, $user_id]);

    $_SESSION['success'] = "Profile updated successfully!";
    header("Location: user/profile.php");
}
?>