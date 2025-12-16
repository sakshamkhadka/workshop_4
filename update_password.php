<?php
session_start();

// User must be logged in
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $old = $_POST["old_password"];
    $new = $_POST["new_password"];
    $confirm = $_POST["confirm_password"];

    // Load user data
    $file = "users.json";
    $data = json_decode(file_get_contents($file), true);

    $user = $_SESSION["user"];
    $index = null;

    // Find user index in JSON data
    foreach ($data as $i => $u) {
        if ($u["email"] == $user["email"]) {
            $index = $i;
            break;
        }
    }

    if ($index === null) {
        header("Location: change_password.php?msg=User not found!");
        exit();
    }

    // Verify old password
    if (!password_verify($old, $data[$index]["password"])) {
        header("Location: change_password.php?msg=Old password is incorrect!");
        exit();
    }

    // Check new password match
    if ($new !== $confirm) {
        header("Location: change_password.php?msg=Passwords do not match!");
        exit();
    }

    // Password strength (optional)
    if (strlen($new) < 6) {
        header("Location: change_password.php?msg=New password must be at least 6 characters!");
        exit();
    }

    // Save hashed new password
    $data[$index]["password"] = password_hash($new, PASSWORD_DEFAULT);

    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

    // Update session
    $_SESSION["user"] = $data[$index];

    header("Location: dashboard.php");
    exit();
}
?>
