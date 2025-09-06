<!DOCTYPE html>
<html>
<head>
    <title>Food Order Form</title>
</head>
<body>
    <h1>Food Order Form</h1>
    <form method="post" action="process_order.php">
        <label for="item_name">Item Name:</label>
        <input type="text" name="item_name" id="item_name" required><br><br>

        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" id="quantity" required><br><br>

        <label for="special_instructions">Special Instructions:</label><br>
        <textarea name="special_instructions" id="special_instructions" rows="4" cols="50"></textarea><br><br>

        <input type="submit" value="Place Order">
    </form>

    <?php
    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Get form data
        $item_name = $_POST["item_name"];
        $quantity = $_POST["quantity"];
        $special_instructions = $_POST["special_instructions"];

        // Generate a unique order code
        $order_code = generateOrderCode();

        // Display order details
        echo "<p>Thank you for your order!</p>";
        echo "<p>Item Name: $item_name</p>";
        echo "<p>Quantity: $quantity</p>";
        echo "<p>Special Instructions: $special_instructions</p>";
        echo "<p>Your Order Code: $order_code</p>";
    } else {
        // If the form is not submitted, display an error message
        echo "<p>Oops! Something went wrong. Please try again.</p>";
    }

    // Function to generate a unique order code
    function generateOrderCode() {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
        $code = '';
        $length = 6; // Adjust the length of the order code as needed

        // Generate a random order code
        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[rand(0, strlen($characters) - 1)];
        }

        return $code;
    }
    ?>

    <p><a href="food_order_form.html">Back to Order Form</a></p>


</body>
</html>
