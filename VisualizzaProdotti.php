<?php
    /**
     * La seguente riga include l'header che filtra l'accesso
     * alle persone non autorizzate
     */
    require_once("HeaderAdmin.php");

    if(isset($_POST['azione'])){
        $conn = mysqli_connect("127.0.0.1","root","","acquisti");
        $sql = "DELETE FROM prodotti where id=$_POST[selezionato]";
        mysqli_query($conn,$sql);

    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VISUALIZZA PRODOTTI</title>
</head>
<body>
    <!--MENU DI PAGINA -->
    <nav style="background-color:#BEF42A; padding:10px;">
        VISUALIZZA PRODOTTI<br/> 
        <a href="InserisciProdotto.php">Inserisci Prodotto</a>
        <a href="landingAdmin.php">Home</a>
    </nav>
    

    <form  method="POST">

    <table border="1" width="100%">

        <tr>
            
            <td>✍️</td>
            <td>ID</td>
            <td>DESCRIZIONE</td>

        </tr>

    <?php
    $conn = mysqli_connect("127.0.0.1","root","","acquisti");
    $sql = "SELECT * FROM Prodotti ";
    $tabella = mysqli_query($conn,$sql);
    $riga= mysqli_fetch_assoc($tabella);

    while ($riga != null) {
        echo " 

        <tr>

            <td> <input checked name='selezionato' value='$riga[id]' type='radio' > </td>
            <td> $riga[id] </td>
            <td> $riga[descrizione] </td>
        
        </tr> ";

        $riga= mysqli_fetch_assoc($tabella);
    }

    ?>

    </table>
    <input type="submit" value="modifica" name="azione" formaction="ModificaProdotti.php" ></input>
    <input type="submit" value="elimina" name="azione" formaction="VisualizzaProdotti.php" ></input>

    </form>
    
</body>
</html>