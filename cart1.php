<?php

session_start();

    if(!isset($_SESSION['items'])){
        $_SESSION['items'] = [];
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Games R Us</title>
</head>
<body>
    <h2>Select a game to purchase</h2>

    <form method="post">
        <select name="items"></select>

    </form>
</body>
</html>