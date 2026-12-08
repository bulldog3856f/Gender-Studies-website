<?php
    require_once('sessionStart.php');
    require_once('db_access.php');

    if (empty($_SESSION['loggedIn']) || $_SESSION['loggedIn'] !== true) {
        header("Location: ../pages/login.php");
            exit;
    }
    if (isset($_SESSION['activeUser']) && $_SESSION['activeUser'] === false) {
        header("Location: ../pages/login.php?deactivated=1");
            exit;
    }

    $keyField = $keyValue = null;
    if (!empty($_SESSION['userID'])) {
        $keyField = 'id';
        $keyValue = (int)$_SESSION['userID'];
    } 
    elseif (!empty($_SESSION['username'])) {
        $keyField = 'username';
        $keyValue = $_SESSION['username'];
    } 
    elseif (!empty($_SESSION['email'])) {
        $keyField = 'email';
        $keyValue = $_SESSION['email'];
    } 
    else {
    die("Fehler: Keine Benutzerkennung in der Session gefunden.");
    }

    $sql = "SELECT id, anrede, vorname, nachname, street, plz, ort, email,
               telefonnummer, kundengruppe, zahlungsart, username, geburtsdatum
                FROM users WHERE {$keyField} = ? LIMIT 1";

    $stmt = $db_obj->prepare($sql);
    $stmt->bind_param("s", $keyValue);
    $stmt->execute();
    $res = $stmt->get_result();
    $userData = $res->fetch_assoc();
    $stmt->close();

    if (!$userData) {
        die("Fehler: Benutzer nicht gefunden.");
    }
?>