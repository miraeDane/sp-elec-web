<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chess Board</title>

    <style>
        table{
            width: 400px;

        }
        td{
            width: 30px;
            height: 30px;
            background-color: black;

        }
        tr{
            width: 30px;
            height: 30px;
            background-color: white;
        }


    </style>
</head>
<body>
    <table width="400px">
      <?php

            for($i=1; $i<=8; $i++){
                echo"<tr>";
                    for($j=1; $j<=8; $j++){
                       echo "<td></td>";
                    }
                echo"</tr>";
            }


      ?>


    </table>
</body>
</html>