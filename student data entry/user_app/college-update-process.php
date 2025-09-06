<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once 'connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $collid = $_POST['college_id'];
    $fullname = $_POST['collfullname'];
    $shortname = $_POST['collshortname'];

    $updateSql = "UPDATE colleges 
                  SET collfullname = :fullname, collshortname = :shortname 
                  WHERE collid = :collid";

    $stmt = $conn->prepare($updateSql);
    $stmt->bindParam(':collid', $collid);
    $stmt->bindParam(':fullname', $fullname);
    $stmt->bindParam(':shortname', $shortname);

    if ($stmt->execute()) {
        echo "<script> 
            alert('College data updated successfully!');
            window.location.href = 'college-read-display.php'; // Redirect after showing the alert
        </script>";

    } else {
        echo "Error updating student data!";
    }
} else {
    echo "Invalid request method!";
}
?>
