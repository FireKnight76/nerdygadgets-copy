<?php
include "db_connection.php";
session_start();
$product_id = $_GET['id'];
if (isset($_SESSION['user_id'])) {
    if (isset($_GET['id']) && isset($_GET['user_id'])) {
        $user_id = $_GET['user_id'];

        // Use prepared statement to prevent SQL injection
        $stmt = $conn->prepare("UPDATE shopping_cart SET quantity = quantity + 1 WHERE product_id = ? AND user_id = ?");
        $stmt->bind_param("ii", $product_id, $user_id);

        if ($stmt->execute()) {
            // Product removed from the cart, redirect back to the cart page
            header("Location: winkelwagen.php");
            exit(); // Make sure to exit after a header redirect
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Missing product id or user id.";
    }

} elseif (isset($_SESSION['shoppingcart'][$product_id])) {
        $_SESSION['shoppingcart'][$product_id]++;
    }
    // debugging
    // print($_SESSION['shoppingcart'][$product_id]);
    // if (isset($_SESSION['shoppingcart'][$product_id])){
    //     print ("set");
    // } else {
    //     print ("not set");
    // }
header("Location: winkelwagen.php");
$conn->close();
?>