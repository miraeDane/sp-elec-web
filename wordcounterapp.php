<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Word Count</title>
</head>
<body>
<?php

function wordcount($text) {
    
    $words = preg_split('/\s+/', $text);
    $wordcount = count($words);
    return $wordcount;
}

$text = $_POST["txt"];
$count = wordcount($text);
echo"Word Count: $count <br>";
echo"Click <a href='wordsearch.html'>here</a> to main screen";

?>
</body>
</html>


