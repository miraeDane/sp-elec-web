<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List of Colleges</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
 
</head>
<body>

<?php
    echo "<h2>Welcome $username!</h2>"
?>

<br><button type="submit" style="padding:10px" class="btn btn-secondary"><a href="logout.php" style="padding:10px;text-decoration:none; color:black">Log out</a></button><br>
<ul class="nav nav-pills nav-tabs" name="navbar" id="navbar">
    <li name="students" id="students" class=""><a href="student-read-display.php">Students</a></li>
    <li name="programs" id="programs"><a href="program-read-display.php">Programs</a></li>
    <li name="colleges" id="colleges"><a href="college-read-display.php">Colleges</a></li>
    <li name="colleges" id="departments"><a href="department-read-display.php">Departments</a></li>
   
</ul>


<center><h4>List of Colleges</h4></center>
<br><button type="submit" class="btn btn-add" style="padding:10px"><a href="college-create.php" style="padding:10px;text-decoration:none; color:#fff">Add new college</a></button><br>
<?php


require_once 'connect.php';


$sql = "SELECT * 
FROM colleges";

$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

$entryclass = "table-listing";

if ($result) {
   
    echo "<table border='1' id='table-listing' class='table table-striped table-hover'>
        <tr>
            <th>College ID</th>
            <th>College Full Name Name</th>
            <th>College Short Name</th>
            <th colspan='2'>Action</th>
        </tr>";

   
    foreach($result as $row) {
        echo "<tr>";
        echo "<td>" . $row['collid'] . "</td>";
        echo "<td>" . $row['collfullname'] . "</td>";
        echo "<td>" . $row['collshortname'] . "</td>";
        echo "<td><button class='btn-primary'><a href='college-create-update.php?id=" . $row['collid'] . "' onclick='return confirm(`Are you sure you want to update the college?`)'style='text-decoration:none; color:white'><span class='glyphicon glyphicon-edit'></a></button></span></td>";
        echo "<td><button class='btn-danger'><a href='college-delete.php?id=" . $row['collid'] . "' onclick='return confirm(`Are you sure you want to delete this college?`)' style='text-decoration:none; color:white'><span class='
        glyphicon glyphicon-trash'></a></button></span></td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "No records found";
}

?>

<script src="process-entries.js"></script>
</body>
</html>

