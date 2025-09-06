<?php
session_start();
require_once 'connect.php';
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
    <title>Program Data Entry</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>

<body>

    <form action="program-read1.php" method="post" id="studentForm">
        <div id="data-entry" class="center-form">
            <table id="table-entry" class="table-condensed">

                <tr>
                    <th colspan="2">
                        <center> <span class="h1">Add new Program</span>
                            <center>
                    </th>
                </tr>
                <tr>

                    <th><label for="id">Program ID</label></th>
                    <td><input type="text" name="id" id="id" class="form-control" required></td>
                </tr>
                <tr>

                    <th><label for="fname">Program Full Name</label></th>
                    <td><input type="text" name="progfname" id="progfname" class="form-control" required></td>
                </tr>
                <tr>

                    <th><label for="mname">Program Short Name</label></th>
                    <td><input type="text" name="progsname" id="progsname" class="form-control" required></td>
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
                    <th><label for="department">Department</label></th>
                    <td>
                        <select name="department" id="department" class="fixed-select" required>  
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <button type="submit" class="button btn-primary">Submit</button>
    </form>
    <button class="button btn-info"><a href="program-read-display.php" style="text-decoration:none; color:white">
            View Entries
        </a>
    </button>
    </td>
    </tr>
    </table>

    </div>

    <script src="progcollid.js"></script>
</body>
</html>