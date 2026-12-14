<?php

$conn = mysqli_connect(
    "sql305.infinityfree.com",
    "if0_42101794",
    "vuspaqAChIk",
    "if0_42101794_employee_details"
);

if(!$conn)
{
    die("Connection Failed: " . mysqli_connect_error());
}
?>