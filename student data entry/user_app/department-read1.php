<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}


require_once 'connect.php';


function validDataInput($id, $deptfname, $deptsname, $progcollegeid, $conn)
{
    $idPattern = "/^[1-9][\d]*$/";
    $stringPattern = "/^[A-z\s\'\-]+$/";
    
    $isValid = true;

    if (!preg_match($idPattern, $id)) {
        echo '<script>alert("Invalid ID. Please enter numbers only.");</script>';
        $isValid = false;
    }
    
    if (!preg_match($stringPattern, $deptfname) || !preg_match($stringPattern, $deptsname)) {
        echo '<script>alert("Invalid department name. Please use only letters, spaces, apostrophes, and hyphens.");</script>';
        $isValid = false;
    }

    return $isValid;
    
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['id'];
    $deptfname = $_POST['deptfname'];
    $deptsname = $_POST['deptsname'];
    $progcollegeid = $_POST['progcollegeid'];

    if (validDataInput($id, $deptfname, $deptsname, $progcollegeid, $conn)) {

        $datasql = "INSERT INTO departments(deptid, deptfullname, deptshortname, deptcollid) 
                    VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($datasql);
        $stmt->execute([$id, $deptfname, $deptsname, $progcollegeid]);

        echo '<script>
                alert("Registration completed successfully.");
                window.location.href = "department-read-display.php";
              </script>';
        exit();
    }
}
      



?>