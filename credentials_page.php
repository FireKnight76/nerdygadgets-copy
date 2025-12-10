<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credentials</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include 'navigation.php'; ?>

    <style>
        body {
            background-color: #23232f;
        }

        main {text-align: center;}

        form {}

        h2 {margin-bottom: 10px; color: black;}

        label {display: block; margin-bottom: 8px; font-weight: bold;}

        .form-control input {width: 100%; padding: 8px; margin-bottom: 16px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; width:250px}
        .form-control[type="submit"] {background-color: #23232f ; color: black; font-weight: bold; cursor: pointer;}
        .form-control[type="submit"]:hover {background-color: #bcbcd0;}

        button {width: 100%; padding: 8px; margin-bottom: 16px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; width:250px}
        button{background-color: #23232f ; color: white; font-weight: bold; cursor: pointer;}
        button:hover {background-color: #bcbcd0;}

        .form-group{
        color: black;}

        .message {color: #ff0000; margin-top: 10px;}

    </style>

    <div class="container mt-4">
        
        <form action="process_order.php" method="post" style="background-color: #cfcfdc ; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); width: 500px; height: auto; margin: 0 auto;">
        <h2>Vul je gegevens in</h2>    
        <div class="form-group">
                <label for="name">Naam:</label>
                <input type="text" class="form-control" name="name" required>
            </div>
            <div class="form-group">
                <label for="family_name">Achternaam:</label>
                <input type="text" class="form-control" name="family_name" required>
            </div>
            <div class="form-group">
                <label for="postcode">Postcode:</label>
                <input type="text" class="form-control" name="postcode" required>
            </div>
            <div class="form-group">
                <label for="housenumber">Huisnummer:</label>
                <input type="text" class="form-control" name="housenumber" required>
            </div>
            <div class="form-group">
                <label for="streetname">Straatnaam:</label>
                <input type="text" class="form-control" name="streetname" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" name="email" required>
            </div>
            <div class="form-group">
                <label for="phone_number">Telefoonnummer:</label>
                <input type="tel" class="form-control" name="phone_number" required>
            </div>
            <center>
            <button type="submit" class="bestellingButton">Plaats bestelling</button>
        </center>
        </form>
    </div>
</body>

</html>
