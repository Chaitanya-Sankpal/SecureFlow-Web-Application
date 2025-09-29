<?php
require 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

echo "Welcome, " . $_SESSION['username'];
?>
<br>
<a href="profile.php">Profile</a> |
<a href="reports.php">Reports</a> |
<a href="settings.php">Settings</a> |
<a href="logout.php">Logout</a>
