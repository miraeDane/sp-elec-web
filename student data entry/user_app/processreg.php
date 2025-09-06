<?php

require_once 'connect.php';

if($_SERVER["REQUEST_METHOD"] === "POST") {

    $userID = $_POST['userid'];
    $userName = $_POST['username'];
    $hashed_pass = password_hash($_POST['pwd'], PASSWORD_BCRYPT);

    $sql = ("INSERT INTO user(userid, username, pwd)
            VALUES(?, ? ,?)");
    $stmt = $conn->prepare($sql);

    $stmt->bindparam("1", $userID);
    $stmt->bindparam("2", $userName);
    $stmt->bindparam("3", $hashed_pass);
    $stmt->execute([$userID, $userName, $hashed_pass]);
    echo "<br>Registration Successful!!<br>";
    echo'<a href=reguser.php><input type="submit" value="New Sign up"></a>';
}
else {
    echo "Registration failed";
}
    


?>