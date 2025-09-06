<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation</title>
</head>
<body>
    <h1>Order Confirmation</h1>
    
    <?php
    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Get form data
        $item_name = $_POST["item_name"];
        $quantity = $_POST["quantity"];
        $price = $_POST["price"];
        $special_instructions = $_POST["special_instructions"];

        // Calculate the total price
        $total_price = $quantity * $price;

        // Display order details
        echo "<p>Thank you for your order!</p>";
        echo "<p>Item Name: $item_name</p>";
        echo "<p>Quantity: $quantity</p>";
        echo "<p>Price per Item: $price</p>";
        echo "<p>Total Price: $total_price</p>";
        echo "<p>Special Instructions: $special_instructions</p>";
    } else {
        // If the form is not submitted, display an error message
        echo "<p>Oops! Something went wrong. Please try again.</p>";
    }
    ?>

    <p><a href="food_order_form.html">Back to Order Form</a></p>
</body>
</html>
