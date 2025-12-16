<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["id"])) {
    header("Location: users.php");
    exit();
}

$id = $_GET["id"];
$file = "users.json";
$data = json_decode(file_get_contents($file), true);

$user = $data[$id];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>

<h2>Edit User</h2>

<form action="update.php" method="POST">

    <input type="hidden" name="id" value="<?= $id ?>">

    <label>Name:</label><br>
    <input type="text" name="name" value="<?= $user["name"] ?>"><br><br>

    <label>Email:</label><br>
    <input type="text" name="email" value="<?= $user["email"] ?>"><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>
