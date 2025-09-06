<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once 'connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['id'];
    $firstname = $_POST['fname'];
    $midname = $_POST['mname'];
    $lastname = $_POST['lname'];
    $college = $_POST['collegeid'];
    $program = $_POST['program'];
    $studyear = $_POST['year'];

    
    $updateSql = "UPDATE students 
                  SET studfirstname = :firstname, studlastname = :lastname, studmidname = :midname, 
                      studprogid = :program, studcollid = :college, studyear = :studyear 
                  WHERE studid = :id";

    $stmt = $conn->prepare($updateSql);
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':firstname', $firstname);
    $stmt->bindParam(':lastname', $lastname);
    $stmt->bindParam(':midname', $midname);
    $stmt->bindParam(':program', $program);
    $stmt->bindParam(':college', $college);
    $stmt->bindParam(':studyear', $studyear);

    if ($stmt->execute()) {
        echo "<script> 
        alert('Student data updated successfully!');
        window.location.href = 'student-read-display.php'; // Redirect after showing the alert
    </script>";
    
    } else {
        echo "Error updating student data!";
    }
} else {
    echo "Invalid request method!";
}
?>
