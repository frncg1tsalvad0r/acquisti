<?php
    session_start();
    if(isset($_POST['action'])) {
        $conn = mysqli_connect("127.0.0.1","root","","acquisti");
        $sql= "SELECT * FROM utenti 
        WHERE username='$_POST[username]'
        AND pswd='$_POST[pswd]'";
        $utenti = mysqli_query($conn,$sql);
        $utente= mysqli_fetch_assoc($utenti);
        if($utente) {
            // login effettuato
            $username = $utente['username'];
            $pswd= $utente['pswd'];
            $privilegio=$utente['privilegio'];

            $_SESSION["username"]=$username;
            $_SESSION["password"]=$pswd;
            $_SESSION["privilegio"]=$privilegio;

            if($privilegio == 'admin') {
                header("Location: landingAdmin.php");
            } else if($privilegio == 'user') {
                header("Location: landingUser.php");
            }
            die();
        } else {
            echo "Username e password scorrette<br>
            <a href='index.php'>Torna al login</a>";
            
            die();
        }

    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <form method="POST">
        <fieldset>
            <legend>Login</legend>
            USERNAME: <input type="text" name="username"><br/><br/>
            PASSWORD: <input type="password" name="pswd"><br/><br/>
            <input type="submit" name="action" value="login"><br/><br/>
        </fieldset>
    </form>
</body>
</html>