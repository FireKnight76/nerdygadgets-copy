<!DOCTYPE html>
<html lang="en">
<style>
    .nyan-cat {
        width: auto;
        height: 150px;
        position: absolute;
    }
</style>

<head>
    <center>
        <form method="get">
            <input style="cursor:default; color: transparent; background-color: transparent; border: none;"
                type="submit" name="eastereggrick" class="button" value="eastereggrick">
        </form>
    </center>
    <?php
    if (isset($_GET['eastereggrick'])) {
        echo "<script src='script.js'></script>";
        echo "<audio controls autoplay loop hidden> <source src='images/original.mp3' type='audio/mpeg'></audio>";
    }
    ?>
</head>

</html>