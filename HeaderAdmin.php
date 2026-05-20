<?php
    session_start();
    if(isset($_SESSION)) {
        if($_SESSION['privilegio'] == 'admin') {
            echo "<div style='background-color:red'> 
                    Benvenuto amministratore: $_SESSION[username]
                    <a href='logout.php'>LOGOUT</a>
                  </div>";
        } else {
            echo "Non hai i privilegi di amministratore<br/>";
            echo "<a href='index.html'>Torna al login</a>";
            die();
        }
    }

?>
