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
        header("Location: kundenProfil.php?error=Session%20ungültig");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: kundenProfil.php");
            exit;
    }


    $anrede = trim($_POST['anrede']);
    $vorname = trim($_POST['vorname']);
    $nachname = trim($_POST['nachname']);
    $geburtsdatum = trim($_POST['geburtsdatum']);
    $street = trim($_POST['street']);
    $plz = str_pad(trim($_POST['plz']), 4, '0', STR_PAD_LEFT);
    $ort = trim($_POST['ort']);
    $email = trim($_POST['email']);
    $telefonnummer = trim($_POST['telefonnummer']);
    $kundengruppe = trim($_POST['kundengruppe']);
    $zahlungsart = trim($_POST['zahlungsart']);
    $username = trim($_POST['username']);


    $passHash = null;
    if ($_POST['password1'] !== '' || $_POST['password2'] !== '') {
        if ($_POST['password1'] !== $_POST['password2']) {
            header("Location: kundenProfil.php?error=Passwörter%20stimmen%20nicht%20überein");
                    exit;
        }
        $passHash = password_hash($_POST['password1'], PASSWORD_DEFAULT);
    }


    $required = [ $anrede, $vorname, $nachname, $street, $plz, $ort, $email, $telefonnummer, $username ];
        if (in_array('', $required, true)) {
        header("Location: kundenProfil.php?error=Bitte%20alle%20Pflichtfelder%20ausfüllen");
        exit;
    }

    $sql = "UPDATE users SET
            anrede        = ?,
            vorname       = ?,
            nachname      = ?,
            street        = ?,
            plz           = ?,
            ort           = ?,
            email         = ?,
            telefonnummer = ?,
            kundengruppe  = ?,
            zahlungsart   = ?,
            username      = ?,
            geburtsdatum  = ?";
    $types  = "ssssssssssss";
    $params = [ $anrede, $vorname, $nachname, $street, $plz, $ort,
            $email, $telefonnummer, $kundengruppe, $zahlungsart,
            $username, $geburtsdatum ];

    if ($passHash !== null) {
        $sql   .= ", password = ?";
        $types .= "s";
        $params[] = $passHash;
    }

    $sql   .= " WHERE {$keyField} = ? LIMIT 1";
    $types .= "s";
    $params[] = $keyValue;

    $stmt = $db_obj->prepare($sql);
    $stmt->bind_param($types, ...$params);

    //Ausführen & Redirect
    if ($stmt->execute()) {
        if ($keyField === 'username') {
            $_SESSION['username'] = $username;
        } 
        elseif ($keyField === 'email') {
            $_SESSION['email'] = $email;
        }
        header("Location: ../pages/kundenProfil.php?success=1");
    } 
    else {
        $msg = urlencode("Fehler%20beim%20Speichern:%20" . $db_obj->error);
        header("Location: ../pages/kundenProfil.php?error={$msg}");
    }
    $stmt->close();
?>  
