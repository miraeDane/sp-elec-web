<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculate Factorial</title>
</head>
<body>
    <?php

    function Computefactorial($num1){
        $factorial=1;

        if($num1==0 && $num1==1){
            return 1;
        }

        else if($num1>=2){
            for ($i = 2;$i <=$num1 ;$i++) {
                $factorial*=$i;
        }
        return $factorial;
    }
}
    $num2 = 5;
    $result = Computefactorial($num2);
    echo"Factorial of $num2 is $result";


    ?>
    
</body>
</html>