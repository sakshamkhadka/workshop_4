<?php
$email = $password = "";
$emailErr = $passwordErr = "";
$successMsg = $errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Email validation
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = htmlspecialchars($_POST["email"]);
    }

    // Password validation
    if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
    } else {
        $password = $_POST["password"];
    }

    if ($emailErr == "" && $passwordErr == "") {

        $file = "users.json";

        if (file_exists($file)) {

            $data = json_decode(file_get_contents($file), true);
            $found = false;

            foreach ($data as $user) {
                if ($user["email"] == $email) {
                    $found = true;

                    if (password_verify($password, $user["password"])) {
                        $successMsg = "Login Successful! Welcome, " . $user["name"];
                    } else {
                        $errorMsg = "Incorrect password!";
                    }
                }
            }

            if (!$found) {
                $errorMsg = "Email not found!";
            }

        } else {
            $errorMsg = "Users file missing!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .error { color: red; }
        .success { color: green; font-weight: bold; }
    </style>
</head>
<body>

<h2>User Login</h2>

<?php 
session_start();

$_SESSION["user"] = $user;
header("Location: dashboard.php");
exit();

if ($errorMsg) echo "<p class='error'>$errorMsg</p>";
?>

<form method="POST" action="">

    <label>Email:</label><br>
    <input type="text" name="email" value="<?= $email ?>"><br>
    <span class="error"><?= $emailErr ?></span><br><br>

    <label>Password:</label><br>
    <input type="password" name="password"><br>
    <span class="error"><?= $passwordErr ?></span><br><br>

    <button type="submit">Login</button>
    
</form>

</body>
</html>
