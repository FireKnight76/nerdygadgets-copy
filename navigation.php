<!DOCTYPE html>
<html lang="en">
<?php
if(session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

include "Jims_egg.php";
?>
<!DOCTYPE html>
<html>
    
    <head>
        <?php
        $Jims_egg = isset($_SESSION['theme']) && $_SESSION['theme'] === 'light' ? 'Jims_egg.css' : 'navigation.css';
        ?>
        <link href="<?php echo $Jims_egg; ?>" rel="stylesheet">
        <link rel="stylesheet" type="text/css" media="screen" href="navigation.css"/>
        <link rel="icon" type="image/x-icon" href="favicon.ico">
        <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"/>
    </head>
    <?php 
include 'eastereggrick.php';
?>
<body>
<section class="background">
    <section class="nav_bar_background">
        <center>
            <div class="elements">
                <div class="icon" onclick="location.href='index.php';">
                    <img class="icon" src="images/Square_logo-transparant.png" alt="submit">
                </div>
                <form action="searchpage.php?searching=true" class="searchbar" method="get">
                    <input type="text" placeholder="<?php if (isset($_GET['searchcategory'])){echo htmlentities($_GET['searchcategory']);}else{echo htmlentities('zoeken');} ?>" name="searchcategory">
                    <div class="clearbutton">
                    <input type="reset" class="material-symbols-outlined" value="close">
                    </input>
                    </div>
                    <button>
                        <span class="material-symbols-outlined">search</span>
                    </button>
                </form>
                <div class="big-button" onclick="location.href='productoverzichtspagina.php';">Producten</div>

                <?php

                if (isset($_SESSION['user_email'])) {
                    // User is logged in
                    $firstName = $_SESSION['first_name'];
                   echo '<div class="big-button" onclick="location.href=\'logout.php\'">Logout</div>';
                   
                } else {
                    // User is not logged in
                    echo '<div class="big-button" onclick="location.href=\'login.php\'">Login</div>';
                }
                ?>
                <div class="icon" onclick="location.href='winkelwagen.php';">
                    <img class="icon" src="images/Winkelwagen-transparant.png">
                </div>
            </div>
        </center>
    </section>
</section>
</body>

</html>