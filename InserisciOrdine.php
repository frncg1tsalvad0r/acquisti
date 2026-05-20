<?php
    /**
     * La seguente riga include l'header che filtra l'accesso
     * alle persone non autorizzate
     */
    require_once("HeaderUser.php");

    if ( isset($_POST['invio']) ) {
        $data =$_POST['data'];

        $conn = mysqli_connect("127.0.0.1","root","","acquisti");
        $sql= "Insert INTO Ordini(data) VALUES('$data')";
        mysqli_query($conn,$sql);

        header("Location: VisualizzaOrdini.php");
    }


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INSERISCI ORDINE</title>
</head>
<body>        
    
    <!--MENU DI PAGINA -->
    <nav style="background-color:#BEF42A; padding:10px;">
        INSERISCI ORDINE<br/> 
        <a href="landingUser.php"> Home </a>&nbsps
        <a href="VisualizzaOrdini.php">Visualizza Ordini</a>
    </nav>
    <br/>

    <form action="" method="POST">

        DATA:<br>
        <input name="data" type="date" required > <br><br>

        <input name="invio" type="submit" value="INVIO">

    </form>
    
</body>
</html>