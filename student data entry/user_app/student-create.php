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

<form action="student-read1.php" method="post" id="studentForm" >
<div id="data-entry" class="center-form">
    <table id="table-entry" class="table-condensed">

        <tr >
            <th colspan="2" >
            <center> <span class="h1" >Add new student</span> <center>
            </th>
        </tr>
        <tr>
           <!-- student ID -->
           <th><label for="id">Student ID</label></th>  
           <td><input type="text" name="id" id="id" class="form-control" required></td>
        </tr>
        <tr>
            <!-- student first name -->
            <th><label for="fname">First Name</label></th>
            <td><input type="text" name="fname" id="fname" class="form-control"required></td>
        </tr>
        <tr>
            <!-- student middle name -->
            <th><label for="mname">Middle Name</label></th>
            <td><input type="text" name="mname" id="mname" class="form-control"required></td>
        </tr>
        <tr>
            <!-- student last name -->
            <th><label for="lname">Last Name</label></th>
            <td><input type="text" name="lname" id="lname" class="form-control"required></td>
        </tr>
        <tr>
            <!-- college selection menu -->
            <th><label for="college">College</label></th>
            <td>
              <select name="collegeid" id="collegeid" class="fixed-select" required>
                <option disabled selected>----------- Select College -----------</option>    
              </select>
            </td>
          </tr>
          
          <!-- program selection menu -->
          <tr>
            <th><label for="program">Program</label></th>
            <td>
              <select name="program" id="program" class="fixed-select" required>
                <option>----------- Select Program -----------</option>
              </select>
            </td>
          </tr>
        <tr>
            <th><label for="year">Year</label></th>
            <td><input type="text" name="year" id="year" class="form-control" style="width:100%" required></td>
        </tr>
        <tr>
            <td colspan="2">
                
            <button type="submit" class="button btn-primary">Submit</button>
            </form>
                <button class="button btn-info"><a href="student-read-display.php" style="text-decoration:none; color:white">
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
    

<script src="process-entries.js"></script>
</body>
</html>
    


