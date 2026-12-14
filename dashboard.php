<meta name="viewport"
      content="width=device-width, initial-scale=1.0">
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "auth.php";
include "db.php";

$sql = "SELECT

employees.employee_id,
employees.emp_code,
employees.name,

designations.designation_name,

departments.dept_name,

employees.telephone,
employees.extension_no,
employees.mobile_no

FROM employees

JOIN departments
ON employees.dept_id = departments.dept_id

JOIN designations
ON employees.designation_id =
designations.designation_id";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width,
      initial-scale=1.0">

<title>Employee Directory</title>

<link rel="stylesheet"
      href="style.css?v=7">

</head>

<body>

<div class="page-container">

<div class="topbar">

    <div class="brand">
    Project
</div>

    <div class="heading">
        Employee Directory
    </div>

    <div>
        <a href="logout.php"
           class="logout-button">

           Logout

        </a>
    </div>

</div>

<br><br>

<div class="table-wrapper">

<table id="employeeTable">

<tr>

<th>
Employee ID
<br>

<input type="text"
placeholder="Search ID"
onkeyup="filterTable(0)">
</th>

<th>
Name
<br>

<input type="text"
placeholder="Search Name"
onkeyup="filterTable(1)">
</th>

<th>
Designation
<br>

<input type="text"
placeholder="Search Designation"
onkeyup="filterTable(2)">
</th>

<th>
Department
<br>

<input type="text"
placeholder="Search Department"
onkeyup="filterTable(3)">
</th>

<th>
Telephone Number
<br>

<input type="text"
placeholder="Search Telephone"
onkeyup="filterTable(4)">
</th>

<th>
Extension No
<br>

<input type="text"
placeholder="Search Extension"
onkeyup="filterTable(5)">
</th>

<th>
Mobile No
<br>

<input type="text"
placeholder="Search Mobile"
onkeyup="filterTable(6)">
</th>

<th>
QR Code
</th>

</tr>

<?php
while($row = $result->fetch_assoc()) {
?>

<tr>

<td>
<?php echo $row["emp_code"]; ?>
</td>

<td>
<?php echo $row["name"]; ?>
</td>

<td>
<?php echo $row["designation_name"]; ?>
</td>

<td>
<?php echo $row["dept_name"]; ?>
</td>

<td>
<?php echo $row["telephone"]; ?>
</td>

<td>
<?php echo $row["extension_no"]; ?>
</td>

<td>

<?php echo $row["mobile_no"]; ?>

<a class="call-btn"
href="tel:<?php echo $row["mobile_no"]; ?>">

📞 Call

</a>

</td>

<td>

<button
class="qr-btn"
onclick="showQR(<?php echo $row['employee_id']; ?>)">
Generate QR
</button>

</td>

</tr>

<?php
}
?>

</table>

</div>

<footer class="footer">

<p>
This employee directory
is intended strictly for
authorized employees only.
Unauthorized access,
copying, distribution,
or misuse of employee
information is prohibited.
</p>

<p>
By using this system,
you agree to comply with
company policies,
privacy guidelines,
and internal data
protection regulations.
</p>

</footer>

</div>

<div id="qrPopup">

<div class="popup-content">

<h3>Employee QR Code</h3>

<img id="qrImage"
src=""
width="250">

<br><br>

<a id="downloadQR"
download="employee_qr.png">

<button>
Download QR
</button>

</a>

<br><br>

<button onclick="closeQR()">
Close
</button>

</div>

</div>

<script>

function filterTable(columnIndex) {

    let table =
    document.getElementById(
    "employeeTable"
    );

    let input =
    table.querySelectorAll(
    "th input"
    )[columnIndex];

    let filter =
    input.value.toLowerCase();

    let rows =
    table.getElementsByTagName(
    "tr"
    );

    for (
        let i = 1;
        i < rows.length;
        i++
    ) {

        let cells =
        rows[i].getElementsByTagName(
        "td"
        );

        let show =
        true;

        for (
            let j = 0;
            j < 7 ;
            j++
        ) {

            let searchInput =
            table.querySelectorAll(
            "th input"
            )[j];

            let searchValue =
            searchInput.value
            .toLowerCase();

            let cellText =
            cells[j]
            ?.innerText
            .toLowerCase() || "";

            if (
                searchValue &&
                !cellText.includes(
                searchValue
                )
            ) {

                show = false;
            }
        }

        rows[i].style.display =
        show ? "" : "none";
    }
}

function showQR(id)
{
    let qrUrl = "./generate_qr.php?id=" + id;

    document.getElementById("qrImage").src = qrUrl;

    document.getElementById("downloadQR").href = qrUrl;

    document.getElementById("qrPopup").style.display = "block";
}

function closeQR()
{
    document.getElementById(
    "qrPopup"
    ).style.display =
    "none";
}

</script>

</body>
</html>