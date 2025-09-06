<?php
// Set the timezone to your desired location
date_default_timezone_set('America/New_York');

// Get the current month and year
$month = isset($_GET['month']) ? $_GET['month'] : date('n');
$year = isset($_GET['year']) ? $_GET['year'] : date('Y');

// Calculate the first day of the month
$firstDayOfMonth = mktime(0, 0, 0, $month, 1, $year);

// Get the number of days in the month
$numDaysInMonth = date('t', $firstDayOfMonth);

// Get the name of the month
$monthName = date('F', $firstDayOfMonth);

// Calculate the day of the week the first day falls on (0 = Sunday, 6 = Saturday)
$firstDayOfWeek = date('w', $firstDayOfMonth);

// Create an array of day names
$dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

// Output the HTML for the calendar
echo '<h2>' . $monthName . ' ' . $year . '</h2>';
echo '<div class="calendar">';

// Add previous month button
$prevMonth = date('n', strtotime('-1 month', $firstDayOfMonth));
$prevYear = date('Y', strtotime('-1 month', $firstDayOfMonth));
echo '<a class="prev-month" href="?month=' . $prevMonth . '&year=' . $prevYear . '">&laquo; Previous Month</a>';

// Add next month button
$nextMonth = date('n', strtotime('+1 month', $firstDayOfMonth));
$nextYear = date('Y', strtotime('+1 month', $firstDayOfMonth));
echo '<a class="next-month" href="?month=' . $nextMonth . '&year=' . $nextYear . '">Next Month &raquo;</a>';

echo '<table>';
echo '<tr>';
foreach ($dayNames as $day) {
    echo '<th>' . $day . '</th>';
}
echo '</tr>';
echo '<tr>';

// Fill in the empty cells before the first day of the month
for ($i = 0; $i < $firstDayOfWeek; $i++) {
    echo '<td></td>';
}

// Fill in the days of the month
for ($day = 1; $day <= $numDaysInMonth; $day++) {
    echo '<td>' . $day . '</td>';
    if (($firstDayOfWeek + $day) % 7 == 0) {
        echo '</tr>';
        if ($day < $numDaysInMonth) {
            echo '<tr>';
        }
    }
}

// Fill in the empty cells after the last day of the month
while (($firstDayOfWeek + $numDaysInMonth) % 7 != 0) {
    echo '<td></td>';
    $numDaysInMonth++;
}

echo '</tr>';
echo '</table>';

echo '</div>';
?>
