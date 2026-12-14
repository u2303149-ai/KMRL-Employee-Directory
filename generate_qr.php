<?php

include "db.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "
SELECT *
FROM employees
WHERE employee_id = $id
";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 0)
{
    die("Employee Not Found");
}

$row = mysqli_fetch_assoc($result);

include "phpqrcode/qrlib.php";

$data =
"Employee Code: " . $row['emp_code'] . "\n" .
"Name: " . $row['name'] . "\n" .
"Mobile: " . $row['mobile_no'] . "\n";

header("Content-Type: image/png");

QRcode::png(
    $data,
    false,
    QR_ECLEVEL_H,
    10
);

?>