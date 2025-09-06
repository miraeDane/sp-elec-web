<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Items Ordered</title>
    

</head>
<body>
    <?php 

        $itemname = $_POST["cakename"];
        $cakeqty = $_POST["foodqty"];
        $drink = $_POST["drinkname"];
        $drinkQty = $_POST["drinkqty"];

        switch($itemname){
            case "Blueberry Cake":
                $price = 150.00;
                break;
            case "Red Velvet Cake":
                $price = 105.00;
                break;
            case "Mango Cake":
                $price = 125.00;
                break;
            case "Brownies":
                $price = 85.00;
                break;
        }


        switch($drink){
            case "Iced Coffee":
                $drinkprice = 135.00;
                break;
            case "Okinawa Milktea";
                $drinkprice = 185.00;
                break;
            case "Wintermelon";
                $drinkprice = 165.00;
                break;
            case "Hot Coffee";
                $drinkprice = 85.00;
                break;
        }

        $foodTotal = $price * $cakeqty;
        $drinkTotal = $drinkprice * $drinkQty;
        $total = $foodTotal + $drinkTotal;

        echo"<table>
        <th colspan='4'>Order Summary:</th>
            <tr>
            <td><h4>Food Item:</h4> $itemname</td>
            <td><h4>Price:</h4> $price</td>
            <td><h4>Quantity:</h4> $cakeqty</td>
            <td><h4>Amount:</h4>PHP $foodTotal</td>
            <br>
            </tr>

            <tr>
            <td><h4>Drink Name:</h4> $drink</td>
            <td><h4>Price:</h4> $drinkprice</td>
            <td><h4>Quantity:</h4> $drinkQty</td>
            <td><h4>Amount:</h4>PHP $drinkTotal</td>
            <br>
            <br>
            </tr> 
        </table>
         <h3>Total Amount to be paid: PHP $total</h3>";

         echo"Thank you for using our system!<br>   ";
         echo"Click <a href='order.html'>here </a> to go back in the main screen"

        
    
    
    
    
    ?>
</body>
</html>