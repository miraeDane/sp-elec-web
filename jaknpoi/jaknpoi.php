<?php

    session_start();

    if(!isset($_SESSION['yourscore'])){
        $_SESSION['yourscore'] = 0;
    }
    else if(!isset($_SESSION['compscore'])){
        $_SESSION['compscore'] = 0;
    }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rock, Paper, Scissors</title>
    <style>
        td{
            text-align: center;
        }
    </style>
</head>
<body>

<form method ="post"> 
    <img style="width: 5%" src="images/rock.jpg">
    <img style="width: 5%" src="images/paper.jpg">
    <img style="width: 5%" src="images/scissor.jpg">
    
    <table width="200px">
       
        <tr>
            <td>1. Rock</td>
            <td>2. Paper</td>
            <td>3. Scissor</td>
            <br>
        </tr>
    </table>
    <table>
        <tr>
            <td>Select your choice<br></td>
    </tr>
        <tr>
             <td><select name="option" value="Rock">
                    <option>Rock</option>
                    <option>Paper</option>
                    <option>Scissor</option>
                </select>
             </td>
            <td><input type="submit"></td>  
        </tr>
        
    </table>
 
 <?php
        
        $playerchoice = $_POST["option"];
        $choices = ['Rock', 'Paper', 'Scissor'];
        $compchoice = $choices[array_rand($choices)];
        
    
        echo"Your choice is:". $playerchoice. "<br>";
        echo"Computer's choice is: ". $compchoice. "<br>";

        if(($playerchoice === $compchoice)){
            echo "It's a tie<br>";
        }
        else if(($playerchoice === 'Rock' && $compchoice=='Scissor') || 
               ($playerchoice === 'Paper' && $compchoice=='Rock') || 
               ($playerchoice === 'Scissor' && $compchoice=='Paper')){
            echo "<br>You win!!<br>" ;
            $_SESSION['yourscore']++;
        }
        else {
            echo"Computer Wins<br>";
            $_SESSION['compscore']++;

        }

        echo"<br>";
        echo "Your score is: " .$_SESSION['yourscore']. "<br>";
        echo "Computer's score is: " .$_SESSION['compscore'];

    ?>
    
    </form>

</body>
</html>


