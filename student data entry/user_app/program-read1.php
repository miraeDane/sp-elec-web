<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}


require_once 'connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    $id = $_POST['id'];
    $progfname = $_POST['progfname'];
    $progsname = $_POST['progsname'];
    $progcollid = $_POST['progcollegeid'];
    $progcolldepid = $_POST['department'];

    

    $datasql = ("INSERT INTO programs(progid, progfullname, progshortname, progcollid, progcolldeptid) 
        VALUES (?, ?, ?, ?, ?)");

    $stmt = $conn->prepare($datasql);
    $stmt->bindparam("1", $id);
    $stmt->bindparam("2", $progfname);
    $stmt->bindparam("3", $progsname);
    $stmt->bindparam("4", $progcollid);
    $stmt->bindparam("5", $progcolldepid);
    $stmt->execute([$id, $progfname, $progsname, $progcollid, $progcolldepid]);

    

    echo '<script>
    alert("Registration completed successfully.");';
    echo 'window.location.href = "program-read-display.php";
    </script>';

    
} else {
  
    echo '<div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 10px;">';
    echo "Registration failed. Please try again.";
    echo '</div>';
    
   
}


?>