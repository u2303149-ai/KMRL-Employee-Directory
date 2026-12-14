<?php

session_start();

if(!isset($_SESSION["username"]))
{
    header("Location: index.php");
    exit();
  

include "db.php";

$username = $_SESSION["username"];

$sql = "

SELECT

employees.*,
departments.dept_name,
designations.designation_name

FROM employees

JOIN departments
ON employees.dept_id = departments.dept_id

JOIN designations
ON employees.designation_id =
designations.designation_id

WHERE employees.username = '$username'

";

$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>

<title>My Profile</title>

<link rel="stylesheet"
href="style.css">

</head>

<body>

<div class="profile-page">

<h1>My Profile</h1>

<div class="profile-container">

<div class="profile-details">

<p><b>Employee ID :</b>
<?php echo $row['emp_code']; ?>
</p>

<p><b>Name :</b>
<?php echo $row['name']; ?>
</p>

<p><b>Designation :</b>
<?php echo $row['designation_name']; ?>
</p>

<p><b>Department :</b>
<?php echo $row['dept_name']; ?>
</p>

<p><b>Telephone :</b>
<?php echo $row['telephone']; ?>
</p>

<p><b>Extension :</b>
<?php echo $row['extension_no']; ?>
</p>

<p><b>Mobile :</b>
<?php echo $row['mobile_no']; ?>
</p>

</div>

<div class="profile-image">

<img
src="uploads/default.png"
width="150"
height="150">

</div>

<div class="profile-qr">

<img
src="generate_qr.php?id=<?php echo $row['employee_id']; ?>"
width="150">

</div>

</div>

<br>

<a href="dashboard.php">

<button>
View Employee Directory
</button>

</a>

</div>

</body>

</html>      