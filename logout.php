<?php
    // Attenzione, qui distruggo solo la sessione ma non il 
    // cookie di sessione.
    session_start(); 
    session_unset();
    session_destroy();
    header("Location: index.php");
    die();
?>