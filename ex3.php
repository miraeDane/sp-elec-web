<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recursive Function</title>
</head>
<body>

    <?php

        function recursive($num1){
           

            if($num1==0){

                return 1;
            }
            else if($num1>=1){
                return $num1 * recursive($num1 - 1);
            }
        }

            $num2 = 5;
            $result = recursive($num2);
            echo "Recursive of $num2 is $result";
            

        
    ?>
    
</body>
</html>