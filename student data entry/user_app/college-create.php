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

<form action="college-read1.php" method="post" id="studentForm" >
<div id="data-entry" class="center-form">
    <table id="table-entry" class="table-condensed">

        <tr >
            <th colspan="2" >
            <center> <span class="h1" >Add new college</span> <center>
            </th>
        </tr>
        <tr>
           <!-- student ID -->
           <th><label for="id">College ID</label></th>  
           <td><input type="text" name="id" id="id" class="form-control" required></td>
        </tr>
        <tr>
            <!-- student first name -->
            <th><label for="collfname">College Full Name</label></th>
            <td><input type="text" name="collfname" id="collfname" class="form-control"required></td>
        </tr>
        <tr>
            <!-- student middle name -->
            <th><label for="collsname">College Short Name</label></th>
            <td><input type="text" name="collsname" id="collsname" class="form-control"required></td>
        </tr>
        <tr>
            <td colspan="2">
                
            <button type="submit" class="button btn-primary">Submit</button>
            </form>
                <button class="button btn-info"><a href="college-read-display.php" style="text-decoration:none; color:white">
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
    


