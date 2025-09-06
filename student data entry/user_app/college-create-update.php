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
        $college_id = $_GET['id'];

        $sql = "SELECT *
            FROM colleges c 
            WHERE c.collid = :college_id";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':college_id', $college_id);
        $stmt->execute();
        $college = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    ?>

    <form action="college-update-process.php" method="post" id="studentForm">
        <div id="data-entry" class="center-form">
            <table id="table-entry" class="table-condensed">
                <tr>
                    <th colspan="2">
                        <center> <span>Update College Details</span>
                            <center>
                    </th>
                </tr>
                <tr>
                    <!-- College ID -->
                    <th><label for="id">College ID</label></th>
                    <td><input type="text" style="width:400px;" name="college_id" class="form-control" value="
                <?php echo $college['collid'];
                ?>" readonly required></td>
                </tr>
                <th><label for="fname">Program Full Name</label></th>
                <td><input type="text" class="form-control" name="collfullname" style="width:400px;" value="<?php echo $college['collfullname']; ?>" required></td>
                </tr>
                <tr>
                    <th><label for="mname">Program Short Name</label></th>
                    <td><input type="text" class="form-control" name="collshortname" style="width:400px;" value="<?php echo $college['collshortname']; ?>" required></td>
                </tr>
                <tr>
                <tr>
                    <td colspan="2">
                        <button type="submit" class="button btn-primary">Update</button>
                        <button class="button btn-info"><a href="college-read-display.php" style="text-decoration:none; color:white">View Entries</a></button>
                    </td>
                </tr>
            </table>
        </div>
    </form>

    <script src="process-entries.js"></script>
</body>

</html>