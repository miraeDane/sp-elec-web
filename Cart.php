<?php
session_start();

$menu = [
    ['name' => 'Final Fantasy 2', 'price' => 500],
    ['name' => 'GTA San Andreas', 'price' => 100],
    ['name' => 'Call of Duty Black Ops 1', 'price' => 800],
    ['name' => 'Roblox 3', 'price' => 200],
    ['name' => 'Spiderman 4', 'price' => 100],
    ['name' => 'Call of Duty Cold War', 'price' => 600],
    ['name' => 'Feeding Frenzy 2', 'price' => 50],
    ['name' => 'GTA San Andreas Real V2', 'price' => 90],
    ['name' => 'Call of Duty Black Ops 3', 'price' => 650],
    ['name' => 'Plant VS Zombies', 'price' => 40],
    ['name' => 'Dota Frozen Throne', 'price' => 30],
];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

function addToCart($item, $quantity, $price) {
    if (isset($_SESSION['cart'][$item])) {
        $_SESSION['cart'][$item]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$item] = [
            'quantity' => $quantity,
            'price' => $price,
        ];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_to_cart'])) {
        $selectedItem = $_POST['item'];
        $itemQuantity = intval($_POST['quantity']);
        $itemPrice = 0; // Set the default price to 0

        foreach ($menu as $menuItem) {
            if ($menuItem['name'] === $selectedItem) {
                $itemPrice = $menuItem['price'];
                break;
            }
        }

        if ($itemPrice > 0) {
            addToCart($selectedItem, $itemQuantity, $itemPrice);
        }
    } elseif (isset($_POST['update'])) {
        $item = $_POST['item'];
        $quantity = intval($_POST['quantity']);

        if ($quantity <= 0) {
            unset($_SESSION['cart'][$item]);
        } else {
            $_SESSION['cart'][$item]['quantity'] = $quantity;
        }
    }

    if (isset($_POST['refresh'])) {
        $_SESSION['cart'] = [];
        header("Refresh:0");
    }
}

$totalAmount = 0;
foreach ($_SESSION['cart'] as $item => $cartItem) {
    $totalAmount += $cartItem['quantity'] * $cartItem['price'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Games-R-Us</title>
    <style>
    </style>
</head>
<body>
    <h1>Games-R-Us</h1>
    <h3>Select a game to purchase</h3>
    <form method="post">
        <select name="item">
            <?php foreach ($menu as $item): ?>
                <?php if (!isset($_SESSION['cart'][$item['name']])): ?>
                    <option value="<?= $item['name'] ?>"><?= $item['name'] ?></option>
                <?php endif; ?>
            <?php endforeach; ?>
        </select>
        <input type="hidden" name="quantity" value="1">
        <input type="submit" name="add_to_cart" value="Add to Cart">
    </form>

    <h2>Cart</h2>
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['cart'] as $item => $cartItem): ?>
                <tr>
                    <td><?= $item ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="item" value="<?= $item ?>">
                            <input type="number" name="quantity" value="<?= $cartItem['quantity'] ?>" min="1">
                            <input type="submit" name="update" value="Update">
                        </form>
                    </td>
                    <td>₱<?= $cartItem['price'] ?></td>
                    <td>₱<?= $cartItem['quantity'] * $cartItem['price'] ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3" align="right">Total Amount</td>
                <td>₱<?= $totalAmount ?></td>
            </tr>
        </tbody>
    </table>
    <form method="post">
        <input type="submit" name="refresh" value="Refresh">
    </form>
    <form method="post" action="checkout.php">
        <input type="submit" name="checkout" value="Checkout">
    </form>
</body>
</html>
