<?php
session_start();

// If user is NOT logged in → redirect to login
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION["user"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>

<h2>Welcome, <?= $user["name"]; ?> 🎉</h2>

<p>You are successfully logged in.</p>

<a href="logout.php">
    <button>Logout</button>
</a>

</body>
</html>
