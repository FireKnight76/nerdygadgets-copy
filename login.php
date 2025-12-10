<?php
include "db_connection.php";
$message = '';
 session_start();
if (isset($_POST["email"]) && isset($_POST["password"])) {
    $email = $_POST["email"];
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM user WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $storedpassword = trim($row['password']);
            // debugging
            // print($sql);
            // print('<br>' . gettype($password));
            // print('<br>' . $password);
            // print('<br>' . gettype($storedpassword));
            // print('<br>' . $storedpassword);

        if (($password == $storedpassword)) {
            $_SESSION['user_email'] = $email;
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['first_name'] = $row['first_name'];
            $_SESSION['login_time'] = time();
            $_SESSION['expiration'] = 2 * 60 * 60;
        
            header("Location: index.php");
            exit();
        } else {
            $message = "Verkeerd E-mailadres of wachtwoord!";
        }
    } else {
        $message = "Verkeerd E-mailadres of wachtwoord!";
    }
}

$conn->close();
?>
<?php
include "navigation.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login </title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="productpagina.css" rel="stylesheet">
    <style>
        /* body {} hier niet plaatsen, dit breekt de navbar */

        main {text-align: center;}

        /* form {} hier niet plaatsen, dit breekt de navbar  */

        h2 {margin-bottom: 10px; color: #333;}

        label {display: block; margin-bottom: 8px; font-weight: bold;}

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

        
        .message {color: #ff0000; margin-top: 10px;}

        .register-link {text-align: center; margin-top: 10px;}
        .register-link a {color: #3498db; text-decoration: none; font-weight: bold;}
        .textcolor{color: black; margin-right: 150px;}
        .title{color: black; margin-bottom: 30px; }
    </style>
</head>

<body style="font-family: 'Arial', sans-serif; background-color: #23232f ; margin: 0; display: block; justify-content: center; align-items: center; height: 400px;">
    <main style="padding-top: 50px;">  
        <center>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" style="background-color: #cfcfdc ; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); width: 500px; height: auto; margin: 0 auto;">
        <a href="index.php"> <img src="images/nerdy_gadgets.png" style='height: 150px; filter: invert(100%);'> </a>
        <h2 class='title'>Login</h2>
            <label class='textcolor'for="email">E-mailadres:</label>
            <input class='input1' type="email" id="email" name="email" style='background-color: #dfdfdf; color: black;' required>

            <label class='textcolor'for="password">Wachtwoord:</label>
            <input class='input1' type="password" id="password" name="password" style='background-color: #dfdfdf; color: black;' required>
            
            <input class='input1' type="submit" value="Login" style='color: white;'>

            <div class="message"><?php echo $message; ?></div>
            <div class="register-link">
            <a href="Registration.php">Nog geen account?</a>
            </div>
        </form>
        

        </center>
    </main>
</body>
</html>
