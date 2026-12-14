<?php

$message =
$_GET["message"]
?? "Something went wrong.";

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,
initial-scale=1.0">

<title>Error</title>

<link rel="stylesheet"
href="style.css">

</head>

<body>

<div class="logout-box">

<h1>
Upload Error
</h1>

<p>

<?php
echo htmlspecialchars(
$message
);
?>

</p>

<br>

<a href="admin.php">

<button>

Go Back

</button>

</a>

</div>

</body>

</html>