<?php
    $host = "localhost";
    $user = "website";
    $passwd = "12345";
    $db = "websitedatenbank";


    $db_obj = new mysqli($host, $user, $passwd, $db);
    if($db_obj->connect_error){
        die("Connection Error: " . $db_obj->connect_error);
    }
?>