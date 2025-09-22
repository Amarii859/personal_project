<?php
require_once 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get user info (optional if already in session)
$username = $_SESSION['username'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Wrestling Site</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard-container">
        <h1>Welcome, <?= htmlspecialchars($username) ?>! 👋</h1>
        <p>Your role: <strong><?= htmlspecialchars($role) ?></strong></p>

        <div class="dashboard-links">
            <a href="user.php">View Profile</a>
            <a href="edit.php">Edit Profile</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </div>
</body>
</html>
