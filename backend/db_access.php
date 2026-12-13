<?php
    $host = "localhost";
    $user = "website";
    $passwd = "12345";
    // $passwd = "*daP}z6?rF;SV)m1";
    $db = "websitedatenbank";
    // $db = "costpwct_websitedatenbank";

    $db_obj = new mysqli($host, $user, $passwd, $db);
    if($db_obj->connect_error){
        die("Connection Error: " . $db_obj->connect_error);
    }
?>