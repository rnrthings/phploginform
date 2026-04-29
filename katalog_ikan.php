<?php
session_start();

if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit;
}

echo "<h2>Selamat Datang, " . $_SESSION['nama'] . "</h2>";
?>

<a href="logout.php">Logout</a>