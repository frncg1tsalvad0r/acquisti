<?php
    session_start();
    if(isset($_SESSION)) {
        if($_SESSION['privilegio'] == 'user') {
            echo "<div style='background-color:green'> 
                    Benvenuto utente: $_SESSION[username]
                    <a href='logout.php'>LOGOUT</a>
                  </div>";
        } else {
            echo "Non hai i privilegi di utente<br/>";
            echo "<a href='index.html'>Torna al login</a>";
            die();
        }
    }

?>
