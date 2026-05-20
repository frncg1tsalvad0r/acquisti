<?php
    /**
     * La seguente riga include l'header che filtra l'accesso
     * alle persone non autorizzate
     */
    require_once("HeaderUser.php");

    if(isset($_POST['azione'])){
        $conn = mysqli_connect("127.0.0.1","root","","acquisti");
        if($_POST['azione'] == 'ELIMINA') {
               
            $sql = "DELETE FROM ordini where id=$_POST[selezionato]";
            mysqli_query($conn,$sql);
        }

    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VISUALIZZA ORDINI</title>
</head>
<body>
        <!--MENU DI PAGINA -->
    <nav style="background-color:#BEF42A; padding:10px;">
        VISUALIZZA ORDINI<br/> 
        <a href="landingUser.php"> Home </a>&nbsp;
        <a href="InserisciOrdine.php">Inserisci Ordine</a>
    </nav>
    <br/>

    <table border="1" width="100%">

        <tr>
            <td>✍️</td>
            <td>ID</td>
            <td>DATA</td>
            <td>PRODOTTI E QUANTITA</td>
        </tr>

        <?php
        $conn = mysqli_connect("127.0.0.1","root","","acquisti");
        $sql = "SELECT * FROM Ordini ";
        $tabella = mysqli_query($conn,$sql);
        $riga= mysqli_fetch_assoc($tabella);

        while ($riga != null) {
            echo " 

            <tr>
                <td> 
                    <form  method='POST'>
                    <input name='azione' value='ELIMINA' type='submit' formaction='VisualizzaOrdini.php' >
                    <input name='azione' value='MODIFICA' type='submit' formaction='ModificaOrdini.php' >
                    <input type='hidden' value='$riga[id]' name='selezionato'>
                    </form>
                </td>
                <td> $riga[id] </td>
                <td> $riga[data] </td>
            ";
            $sql = "SELECT descrizione, quantita FROM RigheOrdine INNER JOIN Prodotti 
                ON RigheOrdine.id_prodotto = Prodotti.id
                WHERE RigheOrdine.id_ordine = $riga[id]";
            
            $stringaDettagli = '';
            $dettagli = mysqli_query($conn,$sql);
            $dettaglio = mysqli_fetch_assoc($dettagli);
            while($dettaglio) {
                $stringaDettagli .= $dettaglio['descrizione'] . '-' . $dettaglio['quantita']. '<br>';
                $dettaglio= mysqli_fetch_assoc($dettagli);
            } 
            
            echo " 
                <td>$stringaDettagli</td>    
            </tr>";

            $riga= mysqli_fetch_assoc($tabella);
        }

    ?>

    </table>
    

    
</body>
</html>