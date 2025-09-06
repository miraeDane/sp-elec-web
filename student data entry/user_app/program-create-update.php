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
    $program_id = $_GET['id'];

    $sql = "SELECT *
            FROM programs p 
            WHERE p.progid = :program_id";
    
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':program_id', $program_id);
    $stmt->execute();
    $program = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<form action="program-update-process.php" method="post" id="studentForm">
    <div id="data-entry" class="center-form">
        <table id="table-entry" class="table-condensed">
            <tr>
                <th colspan="2">
                    <center> <span>Update Program Details</span> <center>
                </th>
            </tr>
            <tr>
                <th><label for="id">Program ID</label></th>  
                <td><input type="text" style="width:400px;" name="program_id" class="form-control" value="
                <?php echo$program['progid'];
                ?>" readonly></td>
            </tr>
            <tr>
               
                <th><label for="fname">Program Full Name</label></th>
                <td><input type="text" class="form-control" name="programfullname" style="width:400px;" value="<?php echo $program['progfullname']; ?>" required></td>
            </tr>
            <tr>
                <th><label for="mname">Program Short Name</label></th>
                <td><input type="text" class="form-control" name="programshortname" style="width:400px;"  value="<?php echo $program['progshortname']; ?>" required></td>
            </tr>
            <tr>

                <th><label for="progcollegeid">School</label></th>
                <td>
                    <select name="progcollegeid" id="progcollegeid" value="<?php echo $program['progcollid']; ?>" class="fixed-select"  required>
                    <option disabled selected>----------- Select School -----------</option>  
                    <?php

                $collegeSql = "SELECT * FROM colleges";
                $collegeStmt = $conn->prepare($collegeSql);
                $collegeStmt->execute();
                $colleges = $collegeStmt->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($colleges as $college) {
                        echo "<option value='" . $college['collid'] . "'";
                        if (isset($program['progcollid']) && $program['progcollid'] == $college['collid']) {
                            echo " selected";
                        }
                        echo ">" . $college['collfullname'] . "</option>";
                    }
                    
                    ?>
                    </select>
                </td>
                </tr>
                <tr>
                <th><label for="department">Department</label></th>
                <td>
                    <select name="department" id="department" class="fixed-select" required>  
                    <?php
              
              $deptSql = "SELECT * FROM departments";
              $deptStmt = $conn->prepare($deptSql);
              $deptStmt->execute();
              $departments = $deptStmt->fetchAll(PDO::FETCH_ASSOC);

              foreach ($departments as $department) {
                  echo "<option value='" . $program['progcolldeptid'] . "'";
                  if (isset($program['progcolldeptid']) && $program['progcolldeptid'] == $department['deptid']) {
                      echo " selected";
                  }
                  echo ">" . $department['deptfullname'] . "</option>";
              }
              ?>
                    </select>
                </td>
                </tr>

            <tr>
                <td colspan="2">
                    <button type="submit" class="button btn-primary">Update</button>
                    <button class="button btn-info"><a href="program-read-display.php"  style="text-decoration:none; color:white">View Entries</a></button>
                </td>
            </tr>
        </table>
    </div>
</form>

<script src="progcollid.js"></script>
</body>
</html>
