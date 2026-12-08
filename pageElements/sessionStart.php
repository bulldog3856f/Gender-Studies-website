<?php
    if(!isset($_SESSION)) 
    { 
        session_start();
        if(!isset($_SESSION['loggedIn'])){
            $_SESSION['loggedIn'] = false;
        }
        if(!isset($_SESSION['admin'])){
            $_SESSION['admin'] = false;
        }
        if(!isset($_SESSION['activeUser'])){
            $_SESSION['activeUser'] = true;
        }
        if(!isset($_SESSION['loginCounter'])){
            $_SESSION["loginCounter"] = 0;
        }     
        $_SESSION["productSearch"] = "";   
    }
    if(isset($_COOKIE['loggedIn'])){
            $data = json_decode($_COOKIE['loggedIn'], true);
            $_SESSION["username"] = $data['username'];
            $_SESSION["loggedIn"] = true;
            $_SESSION["failedLogin"] = false;
            $_SESSION["activeUser"] = true;
            $_SESSION["admin"] = $data['admin'];
    }
?>