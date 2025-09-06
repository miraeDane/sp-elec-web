<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}


require_once 'connect.php';

function validDataInput($id, $collegefname, $collegesname, $conn)
{
    $idPattern = "/^[1-9][\d]*$/";
    $stringPattern = "/^[A-z\s\'\-]+$/";
    
    $isValid = true;

    if (!preg_match($idPattern, $id)) {
        echo '<script>alert("Invalid ID. Please enter numbers only.");</script>';
        $isValid = false;
    }
    
    if (!preg_match($stringPattern, $collegefname) || !preg_match($stringPattern, $collegesname)) {
        echo '<script>alert("Invalid college name. Please use only letters, spaces, apostrophes, and hyphens.");</script>';
        $isValid = false;
    }

    return $isValid;
    
}




if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = $_POST['id'];
    $collegefname = $_POST['collfname'];
    $collegesname = $_POST['collsname'];
  
if(validDataInput($id, $collegefname, $collegesname, $conn)){

    $datasql = ("INSERT INTO colleges(collid, collfullname, collshortname) 
    VALUES (?, ?, ?)");

$stmt = $conn->prepare($datasql);
$stmt->bindparam("1", $id);
$stmt->bindparam("2", $collegefname);
$stmt->bindparam("3", $collegesname);


$stmt->execute([$id, $collegefname, $collegesname]);

echo '<script>
alert("Registration completed successfully.");';
echo 'window.location.href = "college-read-display.php";
</script>';
} else {

echo '<div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 10px;">';
echo "Registration failed. Please try again.";
echo '</div>';

  }
}

    


?>