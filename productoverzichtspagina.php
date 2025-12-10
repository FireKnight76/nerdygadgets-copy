<!DOCTYPE html>
<html lang="en">
<?php
include 'Jims_egg.php';
include 'navigation.php'; ?>

<head>
    <?php
    $Jims_egg = isset($_SESSION['theme']) && $_SESSION['theme'] === 'light' ? 'Jims_egg.css' : 'productsoverzichtspagina.css';
    $_POST['filter'] = false;
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productoverzicht</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="productoverzichtspagina.css" rel="stylesheet">
    <link href="easter%20egg.css" rel="stylesheet">
    <link href="<?php echo $Jims_egg; ?>" rel="stylesheet">
</head>

<body>
<section>
    <center style="text-align: center;">
        <img src="images/nerdy_gadgets.png" class="img-logo" alt="">
        <h4 class="h4-logo">Smart Tech for Nerdy Minds</h4>
    </center>
</section>

<center>
    <h2 class="product-filter-text">Alle Producten</h2>

    <form method="get">
        <input type="submit" value="Wissen" name="clear">
        <label class="product-filter-text" for="sort">Sorteer op:</label>
        <select id="sort" name="sort">
            <?php if (isset($_GET['sort']) && !isset($_GET['clear'])) {
                $sortoption = $_GET['sort'];
                echo "<option value='$sortoption'>$sortoption</option>";
            }?>
            <?php if ($_GET['sort'] !== 'Naam (A-Z)') {
                echo "<option value='Naam (A-Z)'>Naam (A-Z)</option>";
            }
            ?>
            <?php if ($_GET['sort'] !== 'Naam (Z-A)') {
                echo "<option value='Naam (Z-A)'>Naam (Z-A)</option>";
            }
            ?>
            <?php if ($_GET['sort'] !== 'Prijs laag-hoog') {
                echo "<option value='Prijs laag-hoog'>Prijs laag-hoog</option>";
            }
            ?>
            <?php if ($_GET['sort'] !== 'Prijs hoog-laag') {
                echo "<option value='Prijs hoog-laag'>Prijs hoog-laag</option>";
            }
            ?>
        </select>
        <label class="product-filter-text" for="category">Categorie:</label>
        <select id="category" name="category">
            <?php if (isset($_GET['category']) && !isset($_GET['clear'])) {
                $categoryoption = $_GET['category'];
                $categorydisplay = $_GET['category'];
                if ($_GET['category'] == 'phones'){
                    $categorydisplay = 'telefoons';
                }
                echo "<option value='$categoryoption'>$categorydisplay </option>";
            } ?>
            <?php if ($_GET['category'] !== 'alle') {
                echo "<option value='alle'>Alle</option>";
            }
            ?>
             <?php if ($_GET['category'] !== 'laptops') {
                echo "<option value='laptops'>Laptops</option>";
            }
            ?>
            ?>
             <?php if ($_GET['category'] !== 'phones') {
                echo "<option value='phones'>Telefoons</option>";
            }
            ?>
            ?>
             <?php if ($_GET['category'] !== 'opslag') {
                echo "<option value='opslag'>Opslag</option>";
            }
            ?>
            ?>
             <?php if ($_GET['category'] !== 'routers') {
                echo "<option value='routers'>Routers</option>";
            }
            ?>
            ?>
             <?php if ($_GET['category'] !== 'componenten') {
                echo "<option value='componenten'>Componenten</option>";
            }
            ?>
            ?>
             <?php if ($_GET['category'] !== 'desktops') {
                echo "<option value='desktops'>Desktops</option>";
            }
            ?>
        </select>
        <label class="product-filter-text">Min prijs</label>
        <input type="number" name="min">
        <label class="product-filter-text">Max prijs</label>
        <input type="number" name="max">
        <input type="submit" value="Filteren" name="filter">
    </form>

    <section class="product">
        <?php
        include "db_connection.php";
        if (isset($_GET['category'])){
            $_SESSION['category'] = $_GET['category'];
        } elseif (!isset($_SESSION['category'])) {
            $_SESSION['category'] = "alle";
        }

        if(isset($_GET['sort'])){
            $_SESSION['sort'] = $_GET['sort'];
        } elseif (!isset($_SESSION['sort'])){
            $_SESSION['sort'] = 'name_asc';
        }

        if((isset($_GET['min'])) && is_numeric($_GET['min'])){
            $_SESSION['min'] = $_GET['min'];
        }   elseif (!isset($_SESSION['min'])){
            $_SESSION['min'] = 0;
        }

        if((isset($_GET['max'])) && is_numeric($_GET['max'])){
            $_SESSION['max'] = $_GET['max'];
        }   elseif (!isset($_SESSION['max'])){
            $_SESSION['max'] = 999999999;
        }

        if (isset($_GET['clear'])){
            $_SESSION['sort'] = 'name_asc';
            $_SESSION['category'] = 'alle';
            $_SESSION['min'] = 0;
            $_SESSION['max'] = 999999999999999999999;
            unset($_GET['sort']);
            unset($_GET['category']);
            unset($_GET['min']);
            unset($_GET['max']);
        }

        $sort = $_SESSION['sort'];
        $category = $_SESSION['category'];
        $min = $_SESSION['min'];
        $max = $_SESSION['max'];

        $sql = "SELECT name, description, price, image, product_id FROM product WHERE";

        if (isset($_SESSION['min']) && isset($_SESSION['max'])){
            $sql .= " price BETWEEN $min AND $max";
        }

        if ($category !== 'alle'){
            $sql .= " AND category = '$category'";
        }

        if (isset($sort)) {
            switch ($sort) {
                case 'Naam (A-Z)':
                    $sql .= " ORDER BY name ASC";
                    break;
                case 'Naam (Z-A)':
                    $sql .= " ORDER BY name DESC";
                    break;
                case 'Prijs laag-hoog':
                    $sql .= " ORDER BY price ASC";
                    break;
                case 'Prijs hoog-laag':
                    $sql .= " ORDER BY price DESC";
                    break;
            }
        } else{
            $sql .= " ORDER BT name ASC";
        }

        $result = $conn->query($sql);

        if ($result->num_rows > 0 && isset($_POST['rgb'])) {
            $imagePath = '../Nerdy-Gadgets/product_images/';
            while ($row = $result->fetch_assoc()) {
                $shortName = substr($row["name"], 0, 17);
                $imageName = $row["image"];

                echo "<div class='rainbow_box_animated'>";
                echo "<img src='$imagePath/$imageName.jpg' alt='Productafbeelding' class='img-producten' onclick='redirectToProduct(\"{$row["product_id"]}\")'>";
                echo "<h2 class='product-name'>" . $shortName . "<a href='#' onclick='redirectToProduct(\"{$row["product_id"]}\")'>...</a></h2>";
                echo "<p class='price'>€" . $row["price"] . "</p>";
                echo "<img class='product-button' onclick='redirectToProduct(\"{$row["product_id"]}\")'src='images/InfoInverted.png'></img>";
                echo "<img class='product-button' onclick='addToCart(\"{$row["product_id"]}\")'src='images/AddToCartInverted.png'></img>";
                echo "</div>";
            }
            echo "<audio controls autoplay loop hidden id='gandalf'> <source src='images/HD_Epic_Sax_Gandalf.mp3' type='audio/mpeg'></audio>";
        } elseif ($result->num_rows > 0) {
            $imagePath = '../Nerdy-Gadgets/product_images/';
            while ($row = $result->fetch_assoc()) {
                $shortName = substr($row["name"], 0, 17);
                $imageName = $row["image"];

                echo "<div class='product-info'>";
                echo "<img src='$imagePath/$imageName.jpg' alt='Productafbeelding' class='img-producten' onclick='redirectToProduct(\"{$row["product_id"]}\")'>";
                echo "<h2 class='product-name'>" . $shortName . "<a href='#' onclick='redirectToProduct(\"{$row["product_id"]}\")'>...</a></h2>";
                echo "<p class='price'>€" . $row["price"] . "</p>";
                echo "<img class='product-button' onclick='redirectToProduct(\"{$row["product_id"]}\")'src='images/InfoInverted.png'></img>";
                echo "<img class='product-button' onclick='addToCart(\"{$row["product_id"]}\")' src='images/AddToCartInverted.png'> </img>";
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

    var audio = document.getElementById('gandalf');
    // audio.volume = 0.1;

</script>
<form method="post">
    <input style="color: transparent; background: transparent; border: none" type="submit" name="rgb">
</form>
<!-- footer -->
<?php
include 'footer.php';
?>