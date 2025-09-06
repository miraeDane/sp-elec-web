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
    $dept_id = $_GET['id'];

    $sql = "SELECT *
            FROM departments d 
            WHERE d.deptid = :dept_id";
    
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':dept_id', $dept_id);
    $stmt->execute();
    $department = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<form action="department-update-process.php" method="post" id="studentForm">
    <div id="data-entry" class="center-form">
        <table id="table-entry" class="table-condensed">
            <tr>
                <th colspan="2">
                    <center> <span>Update Department Details</span> <center>
                </th>
            </tr>
            <tr>
                <th><label for="id">Department ID</label></th>  
                <td><input type="text" style="width:400px;" name="dept_id" class="form-control" value="
                <?php echo$department['deptid'];
                ?>" readonly></td>
            </tr>
            <tr>
               
                <th><label for="fname">Department Full Name</label></th>
                <td><input type="text" class="form-control" name="departmentfullname" style="width:400px;" value="<?php echo $department['deptfullname']; ?>" required></td>
            </tr>
            <tr>
                <th><label for="mname">Department Short Name</label></th>
                <td><input type="text" class="form-control" name="departmentshortname" style="width:400px;"  value="<?php echo $department['deptshortname']; ?>" required></td>
            </tr>
            <tr>

            <th><label for="progcollegeid">School</label></th>
            <td>
                <select name="deptcollid" id="progcollegeid" class="fixed-select"  required>
                <option disabled selected>----------- Select School -----------</option>  
                <?php
            // Assuming $colleges is an array containing the available schools/colleges
            foreach ($colleges as $college) {
                $selected = ($college['collid'] == $department['deptcollid']) ? 'selected' : '';
                echo "<option value=\"{$college['collid']}\" {$selected}>{$college['collfullname']}</option>";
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
