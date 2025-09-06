<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CALENDAR</title>
    <style>
        table{
            text-align: center;
        }
        a {
            text-decoration: none;
            display: inline-block;
            padding: 8px 16px;
            margin: 10px;
            background-color: #f1f1f1;
            color: black;
         }
         a:hover {
            background-color: #ddd;
            color: black;
         }
    </style>
</head>
<body>

<?php

    date_default_timezone_set('Asia/Manila');
    
    $month = isset($_GET['month']) ? $_GET['month'] : date('n');
    $year = isset($_GET['year']) ? $_GET['year'] : date('Y');
    $currdate = time();
    $day = date('d', $currdate);
    // $month = date('m', $currdate);
    // $year = date('Y', $currdate);
    
    $day1 = mktime(0,0,0,$month,1,$year);
    $titleday1 = date('F', $day1);
    $firstDayofWeek = date('w',$day1);
    $dayOfWeek = date('D', $day1);
    $daysinmonth = cal_days_in_month(0, $month, $year);
 
    $blank = 0;
    $week = ["Sunday", 
            "Monday", 
            "Tuesday", 
            "Wednesday", 
            "Thursday", 
            "Friday", 
            "Saturday"];


    echo"<table border=1>";
    echo"<tr>";
    echo"<h2> $titleday1 $year</h2>";
    echo"</tr>";
    echo '<div class="calendar">';

    $prevMonth = date('n', strtotime('-1 month', $day1));
    $prevYear = date('Y', strtotime('-1 month', $day1));
    echo '<a class="prev-month" href="?month=' . $prevMonth . '&year=' . $prevYear . '">&laquo; Previous Month</a>';

    $today = date(date('m', $currdate));
    $thisyr = date('Y', strtotime('+1 month', $day1));
    echo '<a class="next-month" href="?month=' . $today . '&year=' . $thisyr . '">Today</a>';
    
    $nextMonth = date('n', strtotime('+1 month', $day1));
    $nextYear = date('Y', $currdate);
    echo '<a class="next-month" href="?month=' . $nextMonth . '&year=' . $nextYear . '">Next Month &raquo;</a>';
    
    echo "<tr>";
        for($j=0;$j<=6;$j++){
            echo"<th>$week[$j]</th>";      
        }

    echo"</tr>";
    for($i=0; $i<$firstDayofWeek; $i++){
        echo"<td> </td>";
    }
    for($countday=1; $countday<=$daysinmonth; $countday++){
        echo "<td> $countday </td>";
            if(($firstDayofWeek + $countday)% 7==0){
                echo"<tr>";
            }
    }

    echo"</table><br><br>";

   


?>


</body>
</html>