<?php

    session_start();
    require_once 'connect.php';
   


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userName = $_POST['username'];
    $pass = $_POST['password'];

  
    $userName = htmlspecialchars($userName);
    $pass = htmlspecialchars($pass);
    if(empty($userName)){
        header("Location: login.php?error=Username is required");
        exit();
    }
    else if(empty($pass)){
        header("Location: login.php?error=Password is required");
        exit();
    }

    $sql = "SELECT * FROM user WHERE username = :username";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':username', $userName);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $hashed_password_from_db = $user['pwd'];
        if (password_verify($pass, $hashed_password_from_db)) {
            $_SESSION['username'] = $user['username'];
            echo "<script>window.location.href = 'student-read-display.php';</script>";
            exit();
        } else {
            header("Location: login.php?error=Invalid password");
            exit();
        }
    } else {
        header("Location: login.php?error=User not found");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}

?>

