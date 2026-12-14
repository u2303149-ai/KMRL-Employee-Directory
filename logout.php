<?php

session_start();

session_unset();

session_destroy();

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Logged Out</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="login-container">

        <div class="logout-box">

            <h1>Logged Out Successfully</h1>

            <p>
                You have been securely logged out of the Employee Directory system.
            </p>

            <br>

            <a href="index.php" class="logout-button">

                Go Back To Login

            </a>

        </div>

    </div>

</body>

</html>