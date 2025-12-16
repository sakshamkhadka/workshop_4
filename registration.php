<?php
// Initialize variables
$name = $email = $password = $confirm_password = "";
$nameErr = $emailErr = $passwordErr = $confirmErr = "";
$successMsg = "";

// Form submit check
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // -------------------------------  
    // VALIDATION
    // -------------------------------  

    // Name validation
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = htmlspecialchars($_POST["name"]);
    }

    // Email validation
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
    } else {
        $email = htmlspecialchars($_POST["email"]);
    }

    // Password validation
    if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
    } elseif (strlen($_POST["password"]) < 6) {
        $passwordErr = "Password must be at least 6 characters";
    } else {
        $password = $_POST["password"];
    }

    // Confirm Password validation
    if (empty($_POST["confirm_password"])) {
        $confirmErr = "Confirm your password";
    } elseif ($_POST["confirm_password"] !== $_POST["password"]) {
        $confirmErr = "Passwords do not match";
    } else {
        $confirm_password = $_POST["confirm_password"];
    }


    // If no errors → Save user
    if ($nameErr == "" && $emailErr == "" && $passwordErr == "" && $confirmErr == "") {

        // Read existing JSON
        $file = "users.json";

        if (!file_exists($file)) {
            file_put_contents($file, "[]");
        }

        $data = json_decode(file_get_contents($file), true);

        // New user data
        $newUser = [
            "name" => $name,
            "email" => $email,
            "password" => password_hash($password, PASSWORD_DEFAULT)
        ];

        // Add to array
        $data[] = $newUser;

        // Save back to JSON
        if (file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT))) {
            $successMsg = "Registration Successful!";
            $name = $email = $password = $confirm_password = "";
        } else {
            $successMsg = "Error saving user!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .error { color: red; }
        .success { color: green; font-weight: bold; }
    </style>
</head>
<body>

<h2>User Registration Form</h2>

<?php if ($successMsg) echo "<p class='success'>$successMsg</p>"; ?>

<form method="POST" action="">

    <label>Name:</label><br>
    <input type="text" name="name" value="<?= $name ?>"><br>
    <span class="error"><?= $nameErr ?></span><br><br>

    <label>Email:</label><br>
    <input type="text" name="email" value="<?= $email ?>"><br>
    <span class="error"><?= $emailErr ?></span><br><br>

    <label>Password:</label><br>
    <input type="password" name="password"><br>
    <span class="error"><?= $passwordErr ?></span><br><br>

    <label>Confirm Password:</label><br>
    <input type="password" name="confirm_password"><br>
    <span class="error"><?= $confirmErr ?></span><br><br>

    <button type="submit">Register</button>

</form>

</body>
</html>
