<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once 'connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $deptid = $_POST['dept_id'];
    $deptfullname = $_POST['departmentfullname'];
    $deptshortname = $_POST['departmentshortname'];
    $deptcollid = $_POST['deptcollid'];
 

    $updateSql = "UPDATE departments 
                  SET deptfullname = :deptfullname, deptshortname = :deptshortname, deptcollid = :deptcollid 
                  WHERE deptid = :deptid";

    $stmt = $conn->prepare($updateSql);
    $stmt->bindParam(':deptid', $deptid);
    $stmt->bindParam(':deptfullname', $deptfullname);
    $stmt->bindParam(':deptshortname', $deptshortname);
    $stmt->bindParam(':deptcollid', $deptcollid);


    if ($stmt->execute()) {
        echo "<script> 
            alert('Department updated successfully!');
            window.location.href = 'department-read-display.php'; // Redirect after showing the alert
        </script>";

    } else {
        echo "Error updating department data!";
    }
} else {
    echo "Invalid request method!";
}
?>
