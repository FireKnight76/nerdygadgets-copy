<?php
include "db_connection.php";
session_start();
$product_id = $_GET['id'];
if (isset($_GET['id']) && isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];

    // retrieve quantity
    $sql = "SELECT quantity FROM shopping_cart WHERE product_id = '$product_id' AND user_id = '$user_id'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    //if quantity 0, remove from cart, else subtract 1
    if ($row['quantity'] <= 1){
        $stmt = $conn->prepare("DELETE FROM shopping_cart WHERE product_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $product_id, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE shopping_cart SET quantity = quantity - 1 WHERE product_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $product_id, $user_id);
    }

    if ($stmt->execute()) {
        // Product removed from the cart, redirect back to the cart page
        header("Location: winkelwagen.php");
        exit(); // Make sure to exit after a header redirect
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} elseif (isset($_SESSION['shoppingcart'][$product_id])) {
$_SESSION['shoppingcart'][$product_id]--;
}
header("Location: winkelwagen.php");

$conn->close();
?>
