<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["id"];
    $name = $_POST["name"];
    $email = $_POST["email"];

    $file = "users.json";
    $data = json_decode(file_get_contents($file), true);

    // Update user data
    $data[$id]["name"] = $name;
    $data[$id]["email"] = $email;

    // Save back to JSON
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

    // Redirect back
    header("Location: users.php");
    exit();
}
?>
