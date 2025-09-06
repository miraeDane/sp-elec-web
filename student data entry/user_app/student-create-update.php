<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Entry</title>
    <!-- <link rel="stylesheet" href="style.css"> -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>

<?php
require_once 'connect.php';

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['id'])) {
    $student_id = $_GET['id'];

   
    $sql = "SELECT s.studid, s.studfirstname, s.studlastname, s.studmidname, s.studcollid, s.studprogid, s.studyear
            FROM students s 
            WHERE s.studid = :student_id";
    
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':student_id', $student_id);
    $stmt->execute();
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<form action="student-update-process.php" method="post" id="studentForm">
<div id="data-entry" class="center-form">
    <table id="table-entry" class="table-condensed">
        <tr>
            <th colspan="2">
               <div style="text-align: center"> <span>Update Student Entry</span> </div>
            </th>
        </tr>
        <tr>
           <!-- student ID -->
           <th><label for="id">Student ID</label></th>  
           <td><input type="text" class="form-control" name="id" id="id" value="<?php echo isset($student['studid']) ? $student['studid'] : ''; ?>" readonly required></td>
        </tr>
        <tr>
            <!-- student first name -->
            <th><label for="fname">First Name</label></th>
            <td><input type="text" class="form-control"  name="fname" id="fname" value="<?php echo isset($student['studfirstname']) ? $student['studfirstname'] : ''; ?>" required></td>
        </tr>
        <tr>
            <!-- student middle name -->
            <th><label for="mname">Middle Name</label></th>
            <td><input type="text" class="form-control"  name="mname" id="mname" value="<?php echo isset($student['studmidname']) ? $student['studmidname'] : ''; ?>" required></td>
        </tr>
        <tr>
            <!-- student last name -->
            <th><label for="lname">Last Name</label></th>
            <td><input type="text" class="form-control"  name="lname" id="lname" value="<?php echo isset($student['studlastname']) ? $student['studlastname'] : ''; ?>" required></td>
        </tr>
        <tr>
            <!-- college selection menu -->
            <th><label for="college">College</label></th>
            <td>
              <select name="collegeid" id="collegeid" required>
                <option disabled>----------- Select College -----------</option>
                <?php
                // Fetch colleges from the database
                $collegeSql = "SELECT * FROM colleges";
                $collegeStmt = $conn->prepare($collegeSql);
                $collegeStmt->execute();
                $colleges = $collegeStmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($colleges as $college) {
                    echo "<option value='" . $college['collid'] . "'";
                    if (isset($student['studcollid']) && $student['studcollid'] == $college['collid']) {
                        echo " selected";
                    }
                    echo ">" . $college['collfullname'] . "</option>";
                }
                ?>
              </select>
            </td>
          </tr>
          
          <!-- program selection menu -->
          <tr>
            <th><label for="program">Program</label></th>
            <td>
              <select name="program" id="program" required>
                <option>----------- Select Program -----------</option>
                <?php
              
                $programSql = "SELECT * FROM programs";
                $programStmt = $conn->prepare($programSql);
                $programStmt->execute();
                $programs = $programStmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($programs as $program) {
                    echo "<option value='" . $program['progid'] . "'";
                    if (isset($student['studprogid']) && $student['studprogid'] == $program['progid']) {
                        echo " selected";
                    }
                    echo ">" . $program['progfullname'] . "</option>";
                }
                ?>
              </select>
            </td>
          </tr>
        <tr>
            <th><label for="year">Year</label></th>
            <td><input type="text" class="form-control"  name="year" id="year" value="<?php echo isset($student['studyear']) ? $student['studyear'] : ''; ?>"></td>
        </tr>
        <tr>
            <td colspan="2">
                <button type="submit" class="button btn-primary">Update</button>
           <button class="button btn-info"><a href="student-read-display.php"  style="text-decoration:none; color:white">View Entries</a></button>
            </td>
        </tr>
    </table>
</div>
</form>

<script src="process-entries.js"></script>
</body>
</html>
