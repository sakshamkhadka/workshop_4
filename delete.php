<?php
session_start();

// Protect delete action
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

// Delete the selected user
unset($data[$id]);

// Re-index array to avoid gaps
$data = array_values($data);

// Save back to JSON
file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

// Redirect back to users list
header("Location: users.php");
exit();
?>
