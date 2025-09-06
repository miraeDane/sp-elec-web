<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once 'connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $progid = $_POST['program_id'];
    $progfullname = $_POST['programfullname'];
    $progshortname = $_POST['programshortname'];
    $progcollid = $_POST['progcollegeid'];
    $progcolldeptid = $_POST['department'];

    $updateSql = "UPDATE programs 
                  SET progfullname = :progfullname, progshortname = :progshortname, progcollid = :progcollid, progcolldeptid = :progcolldeptid 
                  WHERE progid = :progid";

    $stmt = $conn->prepare($updateSql);
    $stmt->bindParam(':progid', $progid);
    $stmt->bindParam(':progfullname', $progfullname);
    $stmt->bindParam(':progshortname', $progshortname);
    $stmt->bindParam(':progcollid', $progcollid);
    $stmt->bindParam(':progcolldeptid', $progcolldeptid);

    if ($stmt->execute()) {
        echo "<script> 
            alert('Program data updated successfully!');
            window.location.href = 'program-read-display.php'; // Redirect after showing the alert
        </script>";

    } else {
        echo "Error updating student data!";
    }
} else {
    echo "Invalid request method!";
}
?>
