<?php
    /**
     * La seguente riga include l'header che filtra l'accesso
     * alle persone non autorizzate
     */
    require_once("HeaderAdmin.php");


    if ( isset($_POST['invio']) ) {
        $descrizione =$_POST['descrizione'];

        $conn = mysqli_connect("127.0.0.1","root","","acquisti");
        $sql= "Insert INTO Prodotti(descrizione) VALUES('$descrizione')";
        mysqli_query($conn,$sql);

        header("Location: VisualizzaProdotti.php");
    }


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INSERISCI PRODOTTO</title>
</head>
<body>
    <!--MENU DI PAGINA -->
    <nav style="background-color:#BEF42A; padding:10px;">
        INSERISCI PRODOTTO<br/> 
        <a href="landingAdmin.php">Home</a>&nbsp;
        <a href="VisualizzaProdotti.php">Visualizza Prodotti</a>&nbsp;
    </nav>
    <br/>


    <form action="" method="POST">

        DESCRIZIONE:<br>
        <input name="descrizione" type="text" required > <br><br>

        <input name="invio" type="submit" value="INVIO">

    </form>
    
</body>
</html>