<?php
session_start();

// Only logged-in users allowed
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION["user"];
$msg = "";

// Show message if redirected
if (isset($_GET["msg"])) {
    $msg = $_GET["msg"];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .error { color: red; }
        .success { color: green; font-weight: bold; }
    </style>
</head>
<body>

<h2>Change Password</h2>

<?php if ($msg) echo "<p class='error'>$msg</p>"; ?>

<form action="update_password.php" method="POST">

    <label>Old Password:</label><br>
    <input type="password" name="old_password"><br><br>

    <label>New Password:</label><br>
    <input type="password" name="new_password"><br><br>

    <label>Confirm New Password:</label><br>
    <input type="password" name="confirm_password"><br><br>

    <button type="submit">Update Password</button>

</form>

</body>
</html>
