<?php
session_start();

function generateRandomNumber()
{
    return rand(1, 100);
}

function calculateScore($attempts, $totalTries)
{
    $percentage = ($attempts / $totalTries) * 100;

    if ($percentage <= 10) {
        return 100;
    } elseif ($percentage <= 20) {
        return 75;
    } elseif ($percentage <= 30) {
        return 50;
    } elseif ($percentage <= 40) {
        return 25;
    } else {
        return 20;
    }
}

if (!isset($_SESSION['number_to_guess'])) {
    $_SESSION['number_to_guess'] = generateRandomNumber();
    $_SESSION['total_attempts'] = 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $guess = $_POST['guess'];
    $numberToGuess = $_SESSION['number_to_guess'];
    $totalAttempts = $_SESSION['total_attempts'];

    $totalAttempts++;

    if ($guess == $numberToGuess) {
        $score = calculateScore($totalAttempts, 50);
        $message = "Congratulations! You guessed the number ($numberToGuess) and earned a score of $score points.";
        unset($_SESSION['number_to_guess']);
    } else {
        $difference = abs($guess - $numberToGuess);
        if ($difference < 10) {
            $message = "Your guess is: $guess. You are getting warmer.";
        } else {
            $message = "Your guess is: $guess. You are getting colder.";
        }
    }

    $_SESSION['total_attempts'] = $totalAttempts;
} else {
    $message = "Welcome to the Number Guessing Game! Try to guess the number between 1 and 100.";
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Number Guessing Game</title>
</head>

<body>
    <h1>Number Guessing Game</h1>
    <p><?php echo $message; ?></p>
    <form method="post">
        <label for="guess">Enter your guess (1-100): </label>
        <input type="number" name="guess" min="1" max="100" required>
        <input type="submit" value="Submit">
    </form>
</body>

</html>
