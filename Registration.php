<?php
include "navigation.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registratiepagina</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <style>
        
        body {
            font-family: Arial, sans-serif; 
            background-color: #23232f   ;
            /* margin-top: -20px; */
            }
  
        label {display: block; margin-bottom: 8px; font-weight: bold;}


        .section-registratie {
            width: 500px; 
            margin: 50px auto; 
            padding: 20px; 
            border-radius: 10px; 
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.4), 0 6px 20px 0 rgba(0, 0, 0, 0.19); 
            background-color: #cfcfdc;
            text-align: center;}



        .h2 {
            text-align: center; 
            color: #007bff;}




        .black{
            color: black;
        }

        .login-link a {color: #3498db; text-decoration: none; font-weight: bold;}
        
        label {display: block; margin-bottom: 8px; font-weight: bold; margin-left: 105px; text-align: left;}

        .input1 {width: 100%; padding: 8px; margin-bottom: 16px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; width:250px}
        .input1[type="submit"] {background-color: #23232f ; color: black; font-weight: bold; cursor: pointer;}
        .input1[type="submit"]:hover {background-color: #bcbcd0;}
        .input1:-webkit-autofill,
        .input1:-webkit-autofill:hover, 
        .input1:-webkit-autofill:focus,
        textarea:-webkit-autofill,
        textarea:-webkit-autofill:hover,
        textarea:-webkit-autofill:focus,
        select:-webkit-autofill,
        select:-webkit-autofill:hover,
        select:-webkit-autofill:focus {
        border: 1px solid transparent;
        -webkit-text-fill-color: black;
        -webkit-box-shadow: 0 0 0px 1000px transparent inset;
        transition: background-color 5000s ease-in-out 0s;
        }

        .textcolor {color: black;}
    </style>
</head>

<body>

<?php
include "db_connection.php";

// Controleer of het formulier is verzonden
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verkrijg en sanitize de ingevoerde gegevens
    $voornaam = htmlspecialchars($_POST["voornaam"]);
    $achternaam = htmlspecialchars($_POST["achternaam"]);
    $email = htmlspecialchars($_POST["email"]);
    $wachtwoord = htmlspecialchars($_POST["wachtwoord"]);
    $herhaalWachtwoord = htmlspecialchars($_POST["herhaal_wachtwoord"]);
    $telefoonnummer = htmlspecialchars($_POST["telefoonnummer"]);
    $postcode = htmlspecialchars($_POST["postcode"]);
    $streetName = htmlspecialchars($_POST["street_name"]);
    $apartmentNr = htmlspecialchars($_POST["apartment_nr"]);
    $city = htmlspecialchars($_POST["city"]);

    // Controleer of wachtwoorden overeenkomen
    if ($wachtwoord == $herhaalWachtwoord) {
        // Voer hier verdere acties uit, bijvoorbeeld opslaan in een database

        // Invoegen van gegevens in de "user" tabel
        $stmt = $conn->prepare("INSERT INTO user (email, password, first_name, surname, street_name, apartment_nr, postal_code, city) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $email, $wachtwoord, $voornaam, $achternaam, $streetName, $apartmentNr, $postcode, $city);

        if ($stmt->execute()) {
            // Registratie succesvol, doorsturen naar loginpagina
            echo "<script>window.location.href = 'login.php';</script>";
            exit();
        } else {
            echo "Fout bij het registreren: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Wachtwoorden komen niet overeen.";
    }
}
?>

<section class="section-registratie">
    <div class="input">
    <a href="index.php"> <img src="images/nerdy_gadgets.png" style='height: 150px; filter: invert(100%);'> </a>
        <h2 class='textcolor'>Registratieformulier</h2>
        <form method="post" class='textcolor' action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label> Voornaam:</label> <input class='input1' type="text" name="voornaam" style='background-color: #dfdfdf; color: black;' required><br>
        <label> Achternaam:</label><input class='input1' type="text" name="achternaam" style='background-color: #dfdfdf; color: black;' required><br>
        <label> E-mail:</label> <input class='input1' type="email" name="email" style='background-color: #dfdfdf; color: black;' required><br>
        <label> Wachtwoord:</label> <input class='input1' type="password" name="wachtwoord" style='background-color: #dfdfdf; color: black;' required><br>
        <label> Herhaal wachtwoord:</label> <input class='input1' type="password" name="herhaal_wachtwoord" style='background-color: #dfdfdf; color: black;' required><br>
        <label> Telefoonnummer:</label><input class='input1' type="tel" name="telefoonnummer" style='background-color: #dfdfdf; color: black;' required><br>
        <label> Postcode:</label><input class='input1' type="text" name="postcode" style='background-color: #dfdfdf; color: black;' required><br>
        <label>  Straatnaam:</label><input class='input1' type="text" name="street_name" style='background-color: #dfdfdf; color: black;' required><br>
        <label>  Huisnummer:</label><input class='input1' type="text" name="apartment_nr" style='background-color: #dfdfdf; color: black;'><br>
        <label>  Plaatsnaam:</label><input class='input1' type="text" name="city" style='background-color: #dfdfdf; color: black;' required><br> </label>

        <center>
            <input class='input1' type="submit" style='color: white;' value="Registreer">

            <div class="login-link">
            <br><a href="login.php">Heb je al een account?</a>
            </div>
        </center>
        </form>
</div>
</section>

</body>
</html>
