<!DOCTYPE html>
<html>
<head>
    <title>5 to 15</title>
</head>
<body>

<?php
// Using a for loop to count from 5 to 15
for ($count = 5; $count <= 15; $count++) {
    echo $count; // Display the current count
    if ($count < 15) {
        echo "<br>"; // Add a line break after each number (except the last one)
    }
}
?>

</body>
</html>
