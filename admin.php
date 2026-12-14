<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "admin_auth.php";
include "db.php";


if (isset($_POST["upload_csv"])) {

$csv_errors = [];

    if (
        isset($_FILES["csv_file"]) &&
        $_FILES["csv_file"]["error"] == 0
    ) {

        $file_name =
        $_FILES["csv_file"]["name"];

        $file_extension =
        strtolower(
        pathinfo(
        $file_name,
        PATHINFO_EXTENSION
        )
        );

        if (
        $file_extension
        !=
        "csv"
        ) {

        header(
        "Location:error.php?message=Only CSV files are allowed."
        );

        exit();
        }

        $file = fopen(
            $_FILES["csv_file"]["tmp_name"],
            "r"
        );

        
        fgetcsv($file);

        $row_number = 1;

        while (
            ($data = fgetcsv(
            $file,
            1000,
            ","
            )) !== FALSE
        ) {

            $row_number++;

            if (
count($data) < 7
) {

$csv_errors[] =
"Row $row_number:
Missing columns.";

continue;
}

if (
count($data) > 7
) {

$csv_errors[] =
"Row $row_number:
Too many columns.";

continue;
}

            $emp_code =
            trim($data[0]);

            $name =
            trim($data[1]);

            $telephone =
            trim($data[2]);

            $extension_no =
            trim($data[3]);

            $mobile_no =
            trim($data[4]);

            $dept_id =
            trim($data[5]);

            $designation_id =
            trim($data[6]);

            if (
                empty($emp_code)
                ||
                empty($name)
                ||
                empty($mobile_no)
                ||
                empty($dept_id)
                ||
                empty($designation_id)
            ) {

                $csv_errors[] =
                "Row $row_number:
Missing required data.";

                continue;
            }

            
            $check =
            $conn->query(
            "SELECT employee_id
            FROM employees
            WHERE emp_code =
            '$emp_code'"
            );

            if (
                $check->num_rows > 0
            ) {

                $csv_errors[] =
                "Row $row_number:
Duplicate employee code ($emp_code).";

                continue;
            }

            
            $dept_check =
            $conn->query(
            "SELECT dept_id
            FROM departments
            WHERE dept_id =
            '$dept_id'"
            );

            if (
                $dept_check->num_rows == 0
            ) {

                $csv_errors[] =
                "Row $row_number:
Invalid Department ID ($dept_id).";

                continue;
            }

            
            $designation_check =
            $conn->query(
            "SELECT designation_id
            FROM designations
            WHERE designation_id =
            '$designation_id'"
            );

            if (
                $designation_check->num_rows == 0
            ) {

                $csv_errors[] =
                "Row $row_number:
Invalid Designation ID ($designation_id).";

                continue;
            }

            

            $sql = "INSERT INTO employees
            (
            emp_code,
            name,
            telephone,
            extension_no,
            mobile_no,
            dept_id,
            designation_id
            )

            VALUES
            (
            '$emp_code',
            '$name',
            '$telephone',
            '$extension_no',
            '$mobile_no',
            '$dept_id',
            '$designation_id'
            )";

            $conn->query($sql);
        }

        fclose($file);

if (
empty($csv_errors)
) {

$_SESSION["csv_success"] =
"Employees uploaded successfully.";

}
else {

$_SESSION["csv_errors"] =
$csv_errors;

$_SESSION["csv_success"] =
"CSV uploaded with some skipped rows.";

}

header(
"Location: admin.php"
);

exit();
    }
}


if (isset($_POST["add_employee"])) {

    $emp_code = $_POST["emp_code"];
    $name = $_POST["name"];
    $telephone = $_POST["telephone"];
    $extension_no = $_POST["extension_no"];
    $mobile_no = $_POST["mobile_no"];
    $dept_id = $_POST["dept_id"];
    $designation_id = $_POST["designation_id"];

    $sql = "INSERT INTO employees
    (emp_code, name, telephone,
    extension_no, mobile_no,
    dept_id, designation_id)

    VALUES

    ('$emp_code', '$name',
    '$telephone', '$extension_no',
    '$mobile_no', '$dept_id',
    '$designation_id')";

    if (
!$conn->query($sql)
) {

    header(
    "Location:
    error.php?message=
    Invalid CSV file.
    Please check
    department ID,
    designation ID,
    or duplicates."
    );

    exit();
}
    header("Location: admin.php");
    exit();
}



if (isset($_GET["delete"])) {

    $id = $_GET["delete"];

    $sql = "DELETE FROM employees
            WHERE employee_id = '$id'";

    $conn->query($sql);

    header("Location: admin.php");
    exit();
}


if (isset($_POST["update_employee"])) {

    $employee_id = $_POST["employee_id"];
    $emp_code = $_POST["emp_code"];
    $name = $_POST["name"];
    $telephone = $_POST["telephone"];
    $extension_no = $_POST["extension_no"];
    $mobile_no = $_POST["mobile_no"];
    $dept_id = $_POST["dept_id"];
    $designation_id = $_POST["designation_id"];

    $sql = "UPDATE employees

    SET

    emp_code='$emp_code',
    name='$name',
    telephone='$telephone',
    extension_no='$extension_no',
    mobile_no='$mobile_no',
    dept_id='$dept_id',
    designation_id='$designation_id'

    WHERE employee_id='$employee_id'";

    $conn->query($sql);

    header("Location: admin.php");
    exit();
}


$departments = $conn->query(
"SELECT * FROM departments"
);

$designations = $conn->query(
"SELECT * FROM designations"
);


$edit = null;

if (isset($_GET["edit"])) {

    $id = $_GET["edit"];

    $edit_query = $conn->query(
    "SELECT * FROM employees
     WHERE employee_id='$id'"
    );

    $edit = $edit_query->fetch_assoc();
}



$sql = "SELECT

employees.employee_id,
employees.emp_code,
employees.name,
employees.telephone,
employees.extension_no,
employees.mobile_no,

departments.dept_name,
designations.designation_name

FROM employees

JOIN departments
ON employees.dept_id = departments.dept_id

JOIN designations
ON employees.designation_id = designations.designation_id";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Admin Panel</title>

<link rel="stylesheet" href="style.css?v=9">

</head>
<body>

<div class="page-container">

<div class="topbar">

    <div class="brand">
        Admin Panel
    </div>

    <div class="heading">
        Employee Management
    </div>

    <div>
        <a href="logout.php"
           class="logout-button">
           Logout
        </a>
    </div>

</div>
<?php
if (
isset(
$_SESSION["csv_success"]
)
){
?>

<div class="csv-success-box">

<?php
echo
$_SESSION["csv_success"];
?>

</div>

<?php
unset(
$_SESSION["csv_success"]
);
}
?>
<?php
if (
isset(
$_SESSION["csv_errors"]
)
){
?>

<div class="csv-error-box">

<h3>
CSV Upload Issues
</h3>

<ul>

<?php
foreach(
$_SESSION["csv_errors"]
as $error
){
?>

<li>

<?php
echo $error;
?>

</li>

<?php } ?>

</ul>

</div>

<?php
unset(
$_SESSION["csv_errors"]
);
}
?>

<div class="admin-top-section">

<div class="admin-card csv-upload">

<h2>Bulk Upload Employees</h2>

<form method="POST"
      enctype="multipart/form-data">

    <input type="file"
           name="csv_file"
           accept=".csv"
           required>

    <button type="submit"
            name="upload_csv">

        Upload CSV

    </button>

</form>

</div>

<div class="admin-card">

<h2>Add Employee</h2>

<form method="POST">

<input type="text"
       name="emp_code"
       placeholder="Employee Code"
       required>

<input type="text"
       name="name"
       placeholder="Employee Name"
       required>

<input type="text"
       name="telephone"
       placeholder="Telephone">

<input type="text"
       name="extension_no"
       placeholder="Extension Number">

<input type="text"
       name="mobile_no"
       placeholder="Mobile Number"
       required>

<select name="dept_id" required>

<option value="">
Select Department
</option>

<?php
$dept_result =
$conn->query(
"SELECT * FROM departments"
);

while(
$dept =
$dept_result->fetch_assoc()
){
?>

<option value="<?php
echo
$dept['dept_id'];
?>">

<?php
echo
$dept['dept_name'];
?>

</option>

<?php } ?>

</select>

<select name="designation_id"
required>

<option value="">
Select Designation
</option>

<?php
$des_result =
$conn->query(
"SELECT * FROM designations"
);

while(
$des =
$des_result->fetch_assoc()
){
?>

<option value="<?php
echo
$des['designation_id'];
?>">

<?php
echo
$des['designation_name'];
?>

</option>

<?php } ?>

</select>

<button type="submit"
name="add_employee">

Add Employee

</button>

</form>

</div>

</div>

<br><br>



<div class="table-wrapper">

<table id="adminTable">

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
Telephone
<br>
<input type="text"
placeholder="Search Telephone"
onkeyup="filterTable(4)">
</th>

<th>
Extension
<br>
<input type="text"
placeholder="Search Extension"
onkeyup="filterTable(5)">
</th>

<th>
Mobile
<br>
<input type="text"
placeholder="Search Mobile"
onkeyup="filterTable(6)">
</th>

<th>
Actions
</th>

</tr>

<?php
while($row =
$result->fetch_assoc()) {

$isEditing =
isset($_GET["edit"])
&&
$_GET["edit"]
==
$row["employee_id"];
?>

<tr id="row<?php
echo
$row['employee_id'];
?>">
<?php if($isEditing){ ?>

<form method="POST">

<input type="hidden"
name="employee_id"
value="<?php
echo
$row['employee_id'];
?>">

<td>

<input type="text"
name="emp_code"
value="<?php
echo
$row['emp_code'];
?>"
required>

</td>

<td>

<input type="text"
name="name"
value="<?php
echo
$row['name'];
?>"
required>

</td>

<td>

<select
name="designation_id">

<?php
$des =
$conn->query(
"SELECT * FROM designations"
);

while(
$d =
$des->fetch_assoc()
){
?>

<option
value="<?php
echo
$d['designation_id'];
?>"

<?php
if(
$d['designation_name']
==
$row['designation_name']
){
echo "selected";
}
?>

>

<?php
echo
$d['designation_name'];
?>

</option>

<?php } ?>

</select>

</td>

<td>

<select
name="dept_id">

<?php
$dept =
$conn->query(
"SELECT * FROM departments"
);

while(
$d =
$dept->fetch_assoc()
){
?>

<option
value="<?php
echo
$d['dept_id'];
?>"

<?php
if(
$d['dept_name']
==
$row['dept_name']
){
echo "selected";
}
?>

>

<?php
echo
$d['dept_name'];
?>

</option>

<?php } ?>

</select>

</td>

<td>

<input type="text"
name="telephone"
value="<?php
echo
$row['telephone'];
?>">

</td>

<td>

<input type="text"
name="extension_no"
value="<?php
echo
$row['extension_no'];
?>">

</td>

<td>

<input type="text"
name="mobile_no"
value="<?php
echo
$row['mobile_no'];
?>">

</td>

<td>

<button
type="submit"
name="update_employee">

Save

</button>

<a href="admin.php"
class="logout-button">

Cancel

</a>

</td>

</form>

<?php } else { ?>

<td><?php echo $row['emp_code']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['designation_name']; ?></td>
<td><?php echo $row['dept_name']; ?></td>
<td><?php echo $row['telephone']; ?></td>
<td><?php echo $row['extension_no']; ?></td>
<td><?php echo $row['mobile_no']; ?></td>

<td>

<a href="admin.php?edit=<?php
echo
$row['employee_id'];
?>#row<?php
echo
$row['employee_id'];
?>"
class="logout-button">

Edit

</a>

<a href="admin.php?delete=<?php
echo
$row['employee_id'];
?>"
class="logout-button"
onclick="return confirm(
'Delete this employee?'
)">

Delete

</a>

</td>

<?php } ?>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>
<script>

function filterTable(columnIndex) {

    let table =
    document.getElementById(
    "adminTable"
    );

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

        let show = true;

        for (
            let j = 0;
            j < 7;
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

</script>
</body>
</html>