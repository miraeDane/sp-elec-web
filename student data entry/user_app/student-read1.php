<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}


require_once 'connect.php';

function validDataInput($id, $studyear, $firstname, $midname, $lastname, $conn)
{
    $idPattern = "/^[1-9][\d]*$/";
    $stringPattern = "/^[A-z\s\'\-]+$/";
    $yearPattern = "/^[1-5]+$/";
    
    $isValid = true;

    if (!preg_match($idPattern, $id)) {
        echo '<script>alert("Invalid ID. Please enter numbers only.");</script>';
        $isValid = false;
    }
    
    if (!preg_match($stringPattern, $firstname) || !preg_match($stringPattern, $midname) || !preg_match($stringPattern, $lastname)) {
        echo '<script>alert("Invalid student name. Please use only letters, spaces, apostrophes, and hyphens.");</script>';
        $isValid = false;
    }

    if (!preg_match($yearPattern, $studyear)) {
        echo '<script>alert("Invalid student year. Only numbers from 1 to 5 are accepted.");</script>';
        $isValid = false;
    }

    return $isValid;
    
}





if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = $_POST['id'];
    $firstname = $_POST['fname'];
    $midname = $_POST['mname'];
    $lastname = $_POST['lname'];
    $colleges = $_POST['collegeid'];
    $programs = $_POST['program'];
    $studyear = $_POST['year'];

    if(validDataInput($id, $studyear, $firstname, $midname, $lastname, $conn)){

        $datasql = ("INSERT INTO students(studid, studfirstname, studlastname, studmidname, studprogid, studcollid, studyear) 
        VALUES (?, ?, ?, ?, ?, ?, ?)");

    $stmt = $conn->prepare($datasql);
    $stmt->bindparam("1", $id);
    $stmt->bindparam("2", $firstname);
    $stmt->bindparam("3", $lastname);
    $stmt->bindparam("4", $midname);
    $stmt->bindparam("5", $programs);
    $stmt->bindparam("6", $colleges);
    $stmt->bindparam("7", $studyear);

    $stmt->execute([$id, $firstname, $lastname, $midname, $programs, $colleges, $studyear]);

    echo '<script>
    alert("Registration completed successfully.");';
    echo 'window.location.href = "student-read-display.php";
    </script>';
} else {
  
    echo '<div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 10px;">';
    echo "Registration failed. Please try again.";
    echo '</div>';
    
}

    }

    


?>