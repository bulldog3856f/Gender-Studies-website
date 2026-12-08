<?php
    session_start();
    session_unset();
    $_SESSION["loggedIn"] = false; 
    $_SESSION["admin"] = false;
    header('Location: ../pages/homepage.php'); 
?>