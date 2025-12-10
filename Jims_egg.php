<?php
if (isset($_GET['searchcategory'])) {
if ($_GET['searchcategory'] === "lightmode") {
    $_SESSION['theme'] = 'light';
}
}

if (isset($_GET['searchcategory'])) {
    if ($_GET['searchcategory'] === "darkmode") {
        $_SESSION['theme'] = 'dark'; // Set the theme session variable to 'default'
    }
}
?>

<?php //$Jims_egg = isset($_SESSION['theme']) && $_SESSION['theme'] === 'light' ? 'Jims_egg.css' : 'your_default_stylesheet.css';
/*<link href="<?php echo $Jims_egg; ?>" rel="stylesheet">*/?>