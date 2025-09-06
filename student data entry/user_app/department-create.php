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
    <title>Student Data Entry</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>

<form action="department-read1.php" method="post" id="studentForm" >
<div id="data-entry" class="center-form">
    <table id="table-entry" class="table-condensed">

        <tr >
            <th colspan="2" >
            <center> <span class="h1" >Add new department</span> <center>
            </th>
        </tr>
        <tr>
           <!-- department ID -->
           <th><label for="id">Department ID</label></th>  
           <td><input type="text" name="id" id="id" class="form-control" required></td>
        </tr>
        <tr>
            <!-- department full name -->
            <th><label for="collfname">Department Full Name</label></th>
            <td><input type="text" name="deptfname" id="deptfname" class="form-control"required></td>
        </tr>
        <tr>
            <!--department short name -->
            <th><label for="deptsname">Department Short Name</label></th>
            <td><input type="text" name="deptsname" id="deptsname" class="form-control"required></td>
        </tr>
        <tr>

            <th><label for="progcollegeid">School</label></th>
            <td>
                <select name="progcollegeid" id="progcollegeid" class="fixed-select" required>
                <option disabled selected>----------- Select School -----------</option>  
                </select>
            </td>
            </tr>
            <tr>
            <td colspan="2">
                
            <button type="submit" class="button btn-primary">Submit</button>
            </form>
                <button class="button btn-info"><a href="department-read-display.php" style="text-decoration:none; color:white">
                   View Entries
                   </a>
                </button>
            </td>
        </tr>
    </table>
    <table>
        <tbody id="tbody">

        </tbody>
    </table>
</div>
    

<script src="progcollid.js"></script>
</body>
</html>
    


