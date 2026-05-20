<?php
    /**
     * La seguente riga include l'header che filtra l'accesso
     * alle persone non autorizzate
     */
    require_once("HeaderUser.php");

    $conn = mysqli_connect("127.0.0.1","root","","acquisti");
    $sql= "select * from ordini";
    $ordini=mysqli_query($conn,$sql);
    $sql="select * from prodotti";
    $prodotti=mysqli_query($conn,$sql);


    if ( isset($_POST['invio']) ) {
        $ordine=$_POST['id_ordine'];
        $prodotto=$_POST['id_prodotto'];
        $quantita=$_POST['quantita'];

        $conn = mysqli_connect("127.0.0.1","root","","acquisti");
        $sql= "Insert INTO RigheOrdine (id_ordine, id_prodotto, quantita) VALUES($ordine,$prodotto,$quantita)";
        print_r($sql);
        
        mysqli_query($conn,$sql);

        header("Location: VisualizzaRigheOrdine.php");
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INSERISCI RIGA ORDINE</title>
</head>
<body>
    <!--MENU DI PAGINA -->
    <nav style="background-color:#BEF42A; padding:10px;">
        INSERIMENTO RIGA ORDINE<br/> 
        <a href="landingUser.php"> Home </a>&nbsp;
        <a href="VisualizzaRigheOrdine.php">Visualizza Righe Ordine</a>
    </nav>
    <br/>

    <form action="" method="POST">

        ID_ORDINE:
        <select name="id_ordine">
            <?php
                $ordine=mysqli_fetch_assoc($ordini);
                while($ordine){
                    echo "<option value='$ordine[id]' selected>$ordine[id] - $ordine[data] </option>";
                    $ordine=mysqli_fetch_assoc($ordini);
                }
            ?>
        </select><br><br>
        ID_PRODOTTO:
        <select name="id_prodotto">
            <?php
                $prodotto=mysqli_fetch_assoc($prodotti);
                while($prodotto){
                    echo "<option value='$prodotto[id]' selected>$prodotto[id] - $prodotto[descrizione] </option>";
                    $prodotto=mysqli_fetch_assoc($prodotti);
                }
            ?>
        </select><br><br>
        QUANTITA_IN_KG:
        <input type="number" name="quantita" min=0><br><br>

        <input name="invio" type="submit" value="INVIO">

    </form>
    
</body>
</html>