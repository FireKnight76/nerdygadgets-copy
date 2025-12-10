
<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $user_id = $_SESSION['user_id'];
    $review = $_POST['review'];
    $product_id = $_POST['product_id'];
    
    // Insert the review into the database using prepared statements
    include "db_connection.php";

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO product_reviews (product_id, user_id, review_content) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $product_id, $user_id, $review);

    if ($stmt->execute()) {
        echo "Review submitted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}

// Redirect back to the product page
$productName = $_POST['product_id'];
header("Location: productpagina.php?product_id=" . urlencode($productName));
exit();
?>
