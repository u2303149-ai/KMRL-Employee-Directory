<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

echo "DB Connected<br>";

$username = "allen";

$sql = "
SELECT
employees.*,
departments.dept_name,
designations.designation_name
FROM employees
JOIN departments
ON employees.dept_id = departments.dept_id
JOIN designations
ON employees.designation_id = designations.designation_id
WHERE employees.username = '$username'
";

echo "Query Prepared<br>";

$result = mysqli_query($conn, $sql);

if(!$result)
{
    die("SQL ERROR: " . mysqli_error($conn));
}

echo "Query Executed<br>";

$row = mysqli_fetch_assoc($result);

echo "<pre>";
print_r($row);
echo "</pre>";

?>