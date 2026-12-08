<?php
    require_once ("db_access.php");
    require_once("sessionStart.php");

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../pages/registrierung.php");
    exit;
    }
    
    $required = [
        'vorname', 'nachname', 'email', 'password1', 'password2',
        'username', 'telefonnummer', 'street', 'plz', 'ort',
        'anrede', 'kundengruppe', 'zahlungsart', 'geburtsdatum'
    ];

    foreach ($required as $field) {
        if (empty(trim($_POST[$field] ?? ''))) {
                echo 'Fehlende Pflichtfelder: ' . $field;
                    exit;
        }
    }

        $vorname = trim($_POST['vorname']);
        $nachname = trim($_POST['nachname']);
        $email = trim($_POST['email']);
        $password1 = $_POST['password1'];
        $password2 = $_POST['password2'];
        $username = trim($_POST['username']);
        $telefonnummer = trim($_POST['telefonnummer']);
        $street = trim($_POST['street']);
        $plz = str_pad(trim($_POST['plz']), 4, '0', STR_PAD_LEFT);
        $ort = trim($_POST['ort']);
        $anrede = trim($_POST['anrede']);
        $kundengruppe = trim($_POST['kundengruppe']);
        $zahlungsart = trim($_POST['zahlungsart']);
        $geburtsdatum = trim($_POST['geburtsdatum']);
            

    if ($password1 !== $password2) {
        echo "Passwörter stimmen nicht überein.";
            exit;
    }
        $passHash = password_hash($password1, PASSWORD_DEFAULT);

        
        $checkSt = $db_obj->prepare(
        'SELECT COUNT(*) FROM users WHERE email = ? OR username = ?'
        );

        $checkSt->bind_param('ss', $email, $username);
        $checkSt->execute();
        $checkSt->bind_result($count);
        $checkSt->fetch();
        $checkSt->close();

    if ($count > 0) {
        echo "Benutzername oder E-Mail ist bereits vergeben.";
            exit;
    }

    $insertSt = $db_obj->prepare('INSERT INTO users (
            anrede, vorname, nachname, street, plz, ort,
            email, password, telefonnummer, kundengruppe, 
            zahlungsart, username, geburtsdatum
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');


    $insertSt->bind_param('sssssssssssss',
        $anrede, $vorname, $nachname, $street, $plz, $ort,
        $email, $passHash, $telefonnummer, $kundengruppe, 
        $zahlungsart, $username, $geburtsdatum
    );

    $insertSt->execute();
    $insertSt->close();

    $_SESSION['username'] = $username;
    $_SESSION['email'] = $email;
    $_SESSION['angemeldet'] = true;

    header('Location: ../pages/login.php');
    exit;
?>