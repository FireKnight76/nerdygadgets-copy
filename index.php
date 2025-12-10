<!DOCTYPE html>
<html lang="en">
<?php
include 'Jims_egg.php';
include 'navigation.php';
?>

<head>
    <?php $Jims_egg = isset($_SESSION['theme']) && $_SESSION['theme'] === 'light' ? 'Jims_egg.css' : 'productoverzichtspagina.css'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nerdy Gadgets</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="productoverzichtspagina.css" rel="stylesheet">
    <link href="index.css" rel="stylesheet">
    <link href="<?php echo $Jims_egg; ?>" rel="stylesheet">
</head>

<!-- Nikki easter -->
<button id="confettibutton" class='ontzichtbareknop2'></button>

<div onclick="location.href='index.php';">
<img id="confetti" src="images/6ob.gif" href= "index.php" alt="confetti" class="confetti" style="display: none;">
</div>
<audio id="yippeesound" src="images/yippee.mp3"></audio>
<script>
    const confettibutton = document.getElementById("confettibutton");
    const confettiimage = document.getElementById("confetti");
    confettibutton.addEventListener("click", () => {
        confettiimage.style.display = "block";
        var audio = document.getElementById("yippeesound");
        audio.play();
    });
</script>

<body>
    <?php
include 'printstars.php';
?>

<!-- logo -->
<section class="section-logo">
    <center>
        <img src="images/nerdy_gadgets.png" alt="logo" class="img-logo">
        <h4 class="h4-logo">Smart Tech for Nerdy Minds</h4>
    </center>
</section>



<!-- over ons -->
<center>
    <section class="section-info">
        <h2 class="h2-info">Over Nerdy Gadgets</h2>
        <h5 class="h5-info">De missie van Nerdy Gadgets is om innovatieve technologieën en slimme gadgets
            toegankelijk te maken voor iedereen, ongeacht hun niveau van technische kennis.
            Ons merk streeft ernaar om de nieuwsgierigheid en passie voor technologie te stimuleren, terwijl we de
            brug slaan tussen geeks en gadget-enthousiastelingen.
            We geloven in de kracht van technologie om levens te verbeteren en streven ernaar om hoogwaardige,
            praktische, en soms speelse gadgets te bieden die het dagelijkse leven verrijken.
            Onze waarden omvatten innovatie, kwaliteit, klantgerichtheid en een gezonde dosis nerdiness in alles wat
            we doen.
            Bij Nerdy Gadgets geloven we dat technologie niet alleen krachtig, maar ook leuk kan zijn.</h5>
        </section>
    </center>
    
    <!-- voorgestelde producten -->
    <center>
        <section class="product-index">
            <h2 class="product-layout-index">Voorgestelde Producten</h2>
            <?php
        include "db_connection.php";

        if (isset($_SESSION['visitedadress'])){
            $category = "SELECT category FROM product WHERE product_id = '{$_SESSION['visitedadress']}'";
            $sqlRelated = "SELECT * FROM product WHERE category = ($category) ORDER BY RAND() LIMIT 5";
        } else {
            $sqlRelated = "SELECT * FROM product WHERE category IN ('phones', 'opslag', 'laptops') ORDER BY RAND() LIMIT 5";
        }

        $resultRelated = $conn->query($sqlRelated);
        
        if ($resultRelated->num_rows > 0) {
            $imagePath = '../Nerdy-Gadgets/product_images/';
            while ($row = $resultRelated->fetch_assoc()) {
                $shortDescription = substr($row["description"], 0, 150);
                $shortName = substr($row["name"], 0, 17);
                $imageName = $row["image"];
                
                echo "<div class='product-info'>";
                echo "<img src='$imagePath/$imageName.jpg' alt='Productafbeelding' class='img-producten' onclick='redirectToProduct(\"{$row["product_id"]}\")'>";
                echo "<h2 class='product-name'>" . $shortName . "<a href='#' onclick='redirectToProduct(\"{$row["product_id"]}\")'>...</a></h2>";
                //                echo "<p class='p-producten' >" . $shortDescription . " <a href='#' onclick='redirectToProduct(\"{$row["name"]}\")'>Lees meer</a></p>";
                echo "<p class='price'>€" . $row["price"] . "</p>";
                echo "<img class='product-button' onclick='redirectToProduct(\"{$row["product_id"]}\")'src='images/InfoInverted.png'></img>";
                echo "<img class='product-button' onclick='addToCart(\"{$row["product_id"]}\")'src='images/AddToCartInverted.png'></img>";
                echo "</div>";
            }
        } else {
            echo "Geen resultaten gevonden";
        }
        
        $conn->close();
        ?>
    </section>
</center>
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

<!-- reviews -->
<center>
    <?php
    $rating1 = 7;
    $review1 = "Snelle levering";
    $rating2 = 6;
    $review2 = "Klein aanbod, goede service";
    $rating3 = 10;
    $review3 = "Goedkoop";
    ?>
    <section class="section-reviews">
        <h2 class="h2-reviews">Wat klanten van ons vinden</h2>
        <div class="div-reviews">
            <?php printstars($rating1); ?>
            <p class="p-reviews">
                <?php print('"' . $review1 . '"'); ?>
            </p>
        </div>
        <div class="div-reviews">
            <?php printstars($rating2); ?>
            <p class="p-reviews">
                <?php print('"' . $review2 . '"'); ?>
            </p>
        </div>
        <div class="div-reviews">
            <?php printstars($rating3); ?>
            <p class="p-reviews">
                <?php print('"' . $review3 . '"'); ?>
            </p>
        </div>
    </section>
</center>

<!-- winkelervaring -->
<center>
    <section class="section-ervaring">
        <h2 class="h2-ervaring">Winkelervaring bij Nerdy Gadgets</h2>

        <div class="div-ervaring">
            <img src="images/navigatie2.png" class="img-ervaring">
            <h3 class="h3-ervaring">Eenvoudige Navigatie</h3>
            <p class="p-ervaring">Vind gemakkelijk de gadgets die je zoekt met onze intuïtieve navigatie.</p>
        </div>

        <div class="div-ervaring">
            <img src="images/betaling2.png" class="img-ervaring">
            <h3 class="h3-ervaring">Veilige Betaling</h3>
            <p class="p-ervaring">Betaal met vertrouwen dankzij onze veilige betalingsmethoden.</p>
        </div>

        <div class="div-ervaring">
            <img src="images/levering2.png" class="img-ervaring">
            <h3 class="h3-ervaring">Snelle Levering</h3>
            <p class="p-ervaring">Ontvang je bestelling snel en efficiënt, zodat je snel kunt genieten van je
                gadgets.</p>
        </div>
    </section>
</center>



<!-- footer -->
<?php
include 'footer.php';
?>
</html>