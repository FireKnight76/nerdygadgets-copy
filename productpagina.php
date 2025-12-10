<!DOCTYPE html> 
<html lang="en">
    <?php include 'navigation.php'; ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="productpagina.css" rel="stylesheet">
<!--    <link href="productoverzichtspagina.css" rel="stylesheet">-->
</head>
<body>
    <center>

<!--product-->
        <section>
                <?php
                include "db_connection.php";
                if (isset($_GET['product_id'])) {
                    $productId = $_GET['product_id'];
                    $sql = "SELECT * FROM product WHERE product_id = '$productId'";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        $imagePath = '../Nerdy-Gadgets/product_images/';
                        while ($row = $result->fetch_assoc()) {
                            echo "<div class='samuelcontainer'>";
                            echo "<img src='$imagePath/{$row["image"]}.jpg' alt='Productafbeelding'>";
                            echo "<div class='product'>";
                            echo "<h2>{$row['name']}</h2>";
                            echo "<br><br><br><br>";
                            echo "<h3 style='margin-right: 22.5%;'>Prijs: €{$row['price']},-</h3>";
                            echo "<br>";
                            echo "<button class='product-button'style='width : 350px; height: 60px' onclick='addToCart(\"{$row["product_id"]}\", {$row["price"]})'>Voeg toe aan winkelwagen</button>";
                            echo "</div>";
                            echo"</div>";
                           
                        }
                    } else {
                        echo "Product not found.";
                    }

                } else {
                    echo "Product name not specified.";
                }
                $_SESSION['visitedthispage'] = time();
                $_SESSION['visitedadress'] = $productId;
                ?>
        </section>
    </center>

<!--beschrijving-->
<section>
    <?php
    include "db_connection.php";
    if (isset($_GET['product_id'])) {
    $productId = $_GET['product_id'];
    $sql = "SELECT * FROM product WHERE product_id = '$productId'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $imagePath = '../Nerdy-Gadgets/product_images/';
        while ($row = $result->fetch_assoc()) {
            echo "</div>";
            echo "<div class='product-beschrijving'>";
            echo "<h1>beschrijving</h1>";
            echo "<h5>{$row['description']}</h5>";
            echo "</div>";
        }
    }
    }
    ?>
</section>

<!--gerelateerde producten-->
<center>
    <section class="producten">
    <h2 class="producten-h2">Gerelateerde Producten</h2>
    <?php

    $sqlRelated = "SELECT * FROM product WHERE category=(SELECT category FROM product WHERE product_id = '$productId') ORDER BY RAND() LIMIT 3";
    $resultRelated = $conn->query($sqlRelated);

    if ($resultRelated->num_rows > 0) {
        $imagePath = '../Nerdy-Gadgets/product_images/';
        while ($row = $resultRelated->fetch_assoc()) {
            $shortDescription = substr($row["description"], 0, 150);
            $shortName = substr($row["name"], 0, 17);
            $imageName = $row["image"];

            echo "<div class='aanbevolencontainer'>";
            echo "<img class='aanbevolen-image' src='$imagePath/$imageName.jpg' alt='Productafbeelding' onclick='redirectToProduct(\"{$row["product_id"]}\")'>";
            echo "<h4 class='product-name'>" . $shortName . "<a href='#' onclick='redirectToProduct(\"{$row["product_id"]}\")'>...</a></h4>";
//                echo "<p class='p-producten' >" . $shortDescription . " <a href='#' onclick='redirectToProduct(\"{$row["name"]}\")'>Lees meer</a></p>";
            echo "<p class='price'> €" . $row["price"] . "</p>";
            echo "<img class='product-button' onclick='redirectToProduct(\"{$row["product_id"]}\")'src='images/InfoInverted.png'></img>";
            echo "<img class='product-button' onclick='addToCart(\"{$row["product_id"]}\")' src='images/AddToCartInverted.png'> </img>";
            echo "</div>";
        }
    } else {
        echo "Geen resultaten gevonden";
    }

    ?>
</section>
</center>
<center>
<!--reviews-->
    <section class="section-reviews">   
        <div class="product-reviews">
            <h2>Reviews</h2>
            
            <?php
            if (isset($_SESSION['user_id'])) {
                echo "<a href='leave_review.php?product_id={$_GET['product_id']}' class='link-producten2'>Laat een review achter</a>";
            } else {
                echo "<a href='login.php?>' class='link-producten2'>Log in om een review achter te laten</a>";
            }
            $productId = $_GET['product_id'];
            $sqlReviews = "SELECT * FROM product_reviews JOIN user USING (user_id) WHERE product_id = '$productId' ";
            $resultReviews = $conn->query($sqlReviews);

            if ($resultReviews->num_rows > 0) {
                while ($row = $resultReviews->fetch_assoc()) {
                    echo "<div class='review-author'>";
                    echo "<h2>" . htmlspecialchars($row["first_name"]) . "</h2>";    
                    echo "<p>" . htmlspecialchars($row['review_content']) . "</p>";
                    echo "<p>geplaatst op: " . htmlspecialchars($row['created_at']) . "</p>";
                    echo "</div>";
                }
            } else {
                echo "<p>Nog geen reviews</p>";
            }

            $conn->close();
            ?>
        </div>
    </section>
</center>

<!-- footer -->
<?php
include 'footer.php';
?>
</body>
    <script>
        function addToCart(productId, quantity = 1) {

            if (quantity === null || isNaN(quantity) || quantity <= 0) {
                alert("Ongeldige hoeveelheid");
                return;
            }

            const xhr = new XMLHttpRequest();
            xhr.open("GET", `addToCart.php?productId=${encodeURIComponent(productId)}&quantity=${quantity}`, true);
            xhr.onload = function () {
                if (xhr.status === 200) {

                } else {
                }
            };
            xhr.send();
        }

        function redirectToProduct(productId) {
            window.location.href = "productpagina.php?product_id=" + encodeURIComponent(productId);
        }
    </script>
</html>