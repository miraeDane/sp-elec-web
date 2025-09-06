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
    <title>List of students</title>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"> -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <!-- <link rel="stylesheet" href="style.css"> -->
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

<center><h4>List of Students</h4></center>
<br><button type="submit" class="btn btn-add" style="padding:10px"><a href="student-create.php" style="padding:10px;text-decoration:none; color:#fff">Add student</a></button><br>
<?php


require_once 'connect.php';


$sql = "SELECT s.studid, s.studfirstname, s.studlastname, p.progfullname, c.collshortname, s.studyear 
        FROM students s 
        JOIN programs p ON s.studprogid = p.progid 
        JOIN colleges c ON s.studcollid = c.collid";

$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

$entryclass = "table-listing";

if ($result) {
   
    echo "<table border='1' id='table-listing' class='table table-striped table-hover'>
        <tr>
            <th>Student ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Program</th>
            <th>College</th>
            <th>Year</th>
            <th colspan='2'>Action</th>
        </tr>";

   
    foreach($result as $row) {
        echo "<tr>";
        echo "<td>" . $row['studid'] . "</td>";
        echo "<td>" . $row['studfirstname'] . "</td>";
        echo "<td>" . $row['studlastname'] . "</td>";
        echo "<td>" . $row['progfullname'] . "</td>";
        echo "<td>" . $row['collshortname'] . "</td>";
        echo "<td>" . $row['studyear'] . "</td>";
        echo "<td><button class='btn-primary'><a href='student-create-update.php?id=" . $row['studid'] . "' onclick='return confirm(`Are you sure you want to update this student?`)'style='text-decoration:none; color:white'><span class='glyphicon glyphicon-edit'></a></button></span></td>";
        echo "<td><button class='btn-danger'><a href='student-delete.php?id=" . $row['studid'] . "' onclick='return confirm(`Are you sure you want to delete this student?`)' style='text-decoration:none; color:white'><span class='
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

