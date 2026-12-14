<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users
            WHERE username='$username'
            AND password='$password'";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {

        $user = $result->fetch_assoc();

        $_SESSION["loggedin"] = true;
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role"];

        if ($user["role"] == "admin") {

            header("Location: admin.php");

        } else {

            header("Location: profile.php");
        }

        exit();

    } else {

        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    <link rel="stylesheet"
          href="style.css">

</head>

<body>

<div class="login-container">

    <div class="login-box">

        <h1>Employee Directory</h1>

        <form method="POST">

            <input type="text"
                   name="username"
                   placeholder="Username"
                   required>

            <input type="password"
                   name="password"
                   placeholder="Password"
                   required>

            <button type="submit">
                Login
            </button>

        </form>

        <p>
            <?php echo $error; ?>
        </p>

    </div>

</div>

</body>
</html>