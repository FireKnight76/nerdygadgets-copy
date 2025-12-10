<!DOCTYPE html>
<html lang="en">
<?php include 'navigation.php'; include 'satoru.html'; ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Winkelwagen</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons"
          rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #23232f;
        }

        .winkelwagen {
            margin: 20px;
            padding: 20px;
            background-color: #cfcfdc;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: black ;
        }

        .cart-item {
            border: 1px solid #dee2e6;
            margin-bottom: 15px;
            padding: 15px;
            border-radius: 5px;
        }

        p {
            margin: 0;
        }

        a {
            color: #dc3545;
            text-decoration: none;
            margin-left: 10px;
            cursor: pointer;
        }

        a:hover {
            text-decoration: underline;
        }

        .remove {
            color: #23232f;
        }

        .empty-cart-message {
            color: #6c757d;
        }

        .style-button button {
            border: 2px solid black;
            cursor: pointer;
        }

        .add {
            color: #23232f;
        }


        
        .specialborder{
            color: black
        }
        .container{
            color: black;
            position: relative;
            display: inline-block;
            display: flex;
            justify-content: center;
            gap: 2.5%;
            margin-right: 0%;
            
        }
        
        }

        .subtract{
            color: #23232f;
        }
        .container2{
            display: flex;
            justify-content: ;

        }
        
    </style>
</head>

<body>
    <section class="winkelwagen">
        <h2>Winkelwagen</h2>
        <?php
        // Include your database connection script
        include "db_connection.php";
        if (isset($_SESSION['user_id'])) {
            $user_id = trim($_SESSION['user_id']);
            // Retrieve cart items from the database
            $sql = "SELECT product.name, product.price, quantity, shopping_cart.product_id, user_id FROM shopping_cart JOIN product USING (product_id) WHERE shopping_cart.user_id = $user_id;";
            $result = $conn->query($sql);
            
            // Initialize total price variable
            $totalPrice = 0;
            
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo"<p style='font-size: 20px'>Product:</p>";
                    echo "<p>{$row['name']}</p>";
                    echo "</div>";
                    echo"<div class='container'";
                    echo "<p class='quantity'style='font-size: 20px'>Aantal: {$row['quantity']}</p>";
                    echo "<a class= 'subtract' href='decrement_cart.php?id={$row['product_id']}&user_id={$row['user_id']}'><span class='material-symbols-outlined' style='font-size: 45px; color: #23232f;;'>remove
                    </span>
                    </a>";
                    echo "<a class= 'add' href='increment_cart.php?id={$row['product_id']}&user_id={$row['user_id']}'><span class='material-symbols-outlined' style='font-size: 45px'>add
                    </span>
                    </a>";
                    echo "<a class='remove' href='remove_from_cart.php?id={$row['product_id']}&user_id={$row['user_id']}'><span class='material-symbols-outlined' style='font-size: 45px'>delete
                    </span></a>";
                    echo "<p class='prize' style='font-size: 20px'>Prijs: €{$row['price']}</p>";
                    echo "</div>";
                
                
                // Update total price
                $totalPrice += ($row['price'] * $row['quantity']);
            }
            
            // Display total price
            echo "<div class='container2'";
            echo "<p style='font-size: 30px'>Total Price: €{$totalPrice}</p>";
            
            // Add "Verder" button
            echo "<a href='credentials_page.php' class='btn btn-primary' style='background-color: #23232f ; color: white; border: transparent; margin-left:80%; height: 30%;'>Afrekenen</a>";
            echo "</div>";
        } else {
            echo "<p class='empty-cart-message'>Geen items in de winkelwagen</p>";
        }
        
        $conn->close();
        
    } elseif (isset($_SESSION['shoppingcart'])) {
        $totalPrice = 0;
        foreach($_SESSION['shoppingcart'] as $product_id => $quantity){
            if ($quantity > 0) {
                $sql = "SELECT name, price FROM product WHERE product_id = $product_id;";
                $result = $conn->query($sql);
                $row = $result->fetch_assoc();
                    echo"<p style='font-size: 20px'>Product:</p>";
                    echo "<p>{$row['name']}</p>";
                    echo "</div>";
                    echo"<div class='container'";
                    echo "<p class='quantity'style='font-size: 20px'>Aantal: {$quantity}</p>";
                    echo "<a href='decrement_cart.php?id={$product_id}'><span class='material-symbols-outlined' style='font-size: 45px; color: #23232f;'>remove
                    </span>
                    </a>";
                    echo "<a class= 'add' href='increment_cart.php?id={$product_id}'><span class='material-symbols-outlined' style='font-size: 45px'>add
                    </span>
                    </a>";
                    echo "<a class='remove' href='remove_from_cart.php?id={$product_id}'><span class='material-symbols-outlined' style='font-size: 45px'>delete
                    </span></a>";
                    echo "<p class='prize' style='font-size: 20px'>prijs: €{$row['price']}</p>";
                    echo "</div>";
                    $totalPrice += ($row['price'] * $quantity);
            }
            // print("i:$product_id q: $quantity");
        }
        echo "<div class='container2'";
            echo "<p style='font-size: 25px; width: 100%;'>Totale Prijs: €{$totalPrice}</p>";
            echo "<a href='credentials_page.php' class='btn btn-primary' style='background-color: #23232f; border: none; margin-left: 80%; height: 30%;'>Afrekenen</a>";
            echo "</div>";
    }
        ?>
    </section>
<?php
include 'footer.php';
?>
</html>
