<?php
    /**
     * La seguente riga include l'header che filtra l'accesso
     * alle persone non autorizzate
     */
    require_once("HeaderUser.php");

    if(isset($_POST['azione'])){
        $conn = mysqli_connect("127.0.0.1","root","","acquisti");
        $sql = "DELETE FROM ordini where id=$_POST[selezionato]";
        mysqli_query($conn,$sql);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VISUALIZZA RIGHE ORDINI</title>
</head>
<body>
        <!--MENU DI PAGINA -->
    <nav style="background-color:#BEF42A; padding:10px;">
        VISUALIZZA RIGHE ORDINE<br/> 
        <a href="landingUser.php"> Home </a>&nbsp;
        <a href="InserisciRigaOrdine.php">Inserisci Riga Ordine</a>
    </nav>
    <br/>

    <table border="1" width="100%">

        <tr>
            
            <td>✍️</td>
            <td>ID</td>
            <td>ID_ORDINE</td>
            <td>ID_PRODOTTO</td>
            <td>QUANTITA</td>

        </tr>

    <?php
    $conn = mysqli_connect("127.0.0.1","root","","acquisti");
    $sql = "SELECT * FROM RigheOrdine ";
    $tabella = mysqli_query($conn,$sql);
    $riga= mysqli_fetch_assoc($tabella);

    while ($riga != null) {
        echo " 

        <tr>
            <form  method='POST'>
            <td> <input name='azione' value='ELIMINA' type='submit' formaction='VisualizzaRigaOrdine.php' >
            <input name='azione' value='MODIFICA' type='submit' formaction='ModificaRigaOrdine.php' >
            <input type='hidden' value='riga[id]' name='selezionato'</td>
            </form>
            <td> $riga[id] </td>
            <td> $riga[id_ordine] </td>
            <td> $riga[id_prodotto] </td>
            <td> $riga[quantita] </td>

        
        </tr> ";

        $riga= mysqli_fetch_assoc($tabella);
    }

    ?>

    </table>
    

    
</body>
</html>