<?php
session_start();
$_SESSION["loginCounter"]++;

require_once("../pageElements/db_access.php");

$username = $_POST["username"];
$password = $_POST["password"];

$stmt = "SELECT * FROM users WHERE username = ? ;";
$result = $db_obj->prepare($stmt);
$result->bind_param("s", $username);

if ($result->execute()) {
    $ergebnis = $result->get_result();
    $row = $ergebnis->fetch_array();

    if (!empty($row)) {
        if ($username == $row['username'] && password_verify($password, $row['password']) && $row['active'] == true) {

            $_SESSION["username"] = $username;
            $_SESSION["loggedIn"] = true;
            $_SESSION["failedLogin"] = false;
            $_SESSION["activeUser"] = true;
            $_SESSION["admin"] = $row['admin'];
            if($_POST['stayLoggedIn'] == 'true'){
                $file = [
                    "username" => $username,
                    "admin" => $_SESSION["admin"]
                ];
                setcookie("loggedIn", json_encode($file), time()+3600, "/");
            }
            header('Location: ../pages/homepage.php');
        }else if($row['active'] == false){//user inaktiv
            $_SESSION["activeUser"] = false;
            $_SESSION["failedLogin"] = true;
            header('Location: ../pages/login.php');
        } else {// falsches passwort
            $_SESSION["failedLogin"] = true;
            $_SESSION["activeUser"] = true;
            header('Location: ../pages/login.php');
        }
    } else { // falscher nutzer
        $_SESSION["failedLogin"] = true;
        $_SESSION["activeUser"] = true;
        header('Location: ../pages/login.php');
    }

} else {
    echo "Fehler bei Abfrage";
}
?>