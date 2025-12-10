<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "nerdy_gadgets_start";
$conn = new mysqli($servername, $username, $password, $database);
session_start();
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get data from the query parameters
$productId = $_GET['productId'];
$quantity = 1; // Default quantity is 1
$isset = isset($_SESSION['user_id']);

// Log the parameters for debugging
error_log("Product Id: " . $productId);
error_log("Quantity: " . $quantity);
error_log("Session: " . $isset);

if (isset($_SESSION['user_id'])) { //check if user is logged in
    $user_id = $_SESSION['user_id']; // set user_id variable
    $sql = "SELECT * FROM shopping_cart WHERE product_id = $productId AND user_id = $user_id";
    $result = $conn->query($sql);
    if ($result->num_rows == 0) { // check if no database enty does not exist
        $stmt = $conn->prepare("INSERT INTO shopping_cart (product_id, quantity, user_id) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $productId, $quantity, $user_id);
    } else { //if already exists, increment count
        $stmt = $conn->prepare("UPDATE shopping_cart SET quantity = quantity + 1 WHERE product_id = ? AND user_id = ?");
        $stmt->bind_param("ii", $productId, $user_id);
    }
} elseif ($_SESSION['shoppingcart'][$productId] > 0) 
    {$_SESSION['shoppingcart'][$productId]++;} 
else {
        $_SESSION['shoppingcart'][$productId] = 1;
    }

print($_SESSION['shoppingcart'][$productId]);
if (isset($_SESSION['shoppingcart'][$productId])){
    print ("set");
} else {
    print ("not set");
}
// Use prepared statements to prevent SQL injection


if ($stmt->execute()) {
    echo "Product added to the cart!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
