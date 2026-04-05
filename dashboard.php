<?php
session_start();
if (!isset($_SESSION['username'])) {
header('location:login.php');
}
?>
<h1>Dashboard</h1>
<p>Welcome, <?php echo $_SESSION['username'] ?></p>

<a href="logout.php">Logout</a>