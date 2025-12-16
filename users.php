<?php
session_start();

// Optional: protect this page
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

$file = "users.json";

if (!file_exists($file)) {
    echo "User data file not found!";
    exit();
}

$data = json_decode(file_get_contents($file), true);
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Users</title>
    <link rel="stylesheet" href="style.css">

    <style>
        table { border-collapse: collapse; width: 50%; }
        th, td { border: 1px solid black; padding: 8px; }
        button { background: red; color: white; padding: 5px; }
    </style>
</head>
<body>

<h2>Registered Users</h2>

<table>
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Delete</th>
    </tr>

    <?php foreach ($data as $index => $user): ?>
        <tr>
            <td><?= $user["name"] ?></td>
            <td><?= $user["email"] ?></td>
            <td>
                <td>
    <a href="edit.php?id=<?= $index ?>">
        <button style="background: blue; color: white;">Edit</button>
    </a>

    <a href="delete.php?id=<?= $index ?>">
        <button style="background: red; color: white;">Delete</button>
    </a>
</td>

            </td>
        </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
