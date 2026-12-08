<?php
session_start();
include_once("../pageElements/db_access.php");
$sql = "SELECT * FROM users WHERE ID = ?";
$results = $db_obj->prepare($sql);
$results->bind_param("i", $_POST['ID']);
$results->execute();
$data = $results->get_result();
$row = $data->fetch_array();
$changes = [];
foreach ($_POST as $key => $value) {
    if ($row[$key] != $value) {
        $changes[][] = [$key => $_POST[$key]];
    }
}
if (!empty($changes)) {
    foreach ($changes as $key => $value) {
        if($key == 'vorname'){
        $stmt = "UPDATE users SET vorname = ? WHERE ID = ?";
        $change = $db_obj->prepare($stmt);
        $change->bind_param("si", $value, $_POST['ID']);
        $change->execute();
        continue;
        }else if($key == 'nachname'){
        $stmt = "UPDATE users SET nachname = ? WHERE ID = ?";
        $change = $db_obj->prepare($stmt);
        $change->bind_param("si", $value, $_POST['ID']);
        $change->execute();
        continue;
        }else if($key == 'email'){
        $stmt = "UPDATE users SET email = ? WHERE ID = ?";
        $change = $db_obj->prepare($stmt);
        $change->bind_param("si", $value, $_POST['ID']);
        $change->execute();
        continue;
        }else if($key == 'telefonnummer'){
        $stmt = "UPDATE users SET telefonnummer = ? WHERE ID = ?";
        $change = $db_obj->prepare($stmt);
        $change->bind_param("si", $value, $_POST['ID']);
        $change->execute();
        continue;
        }else if($key == 'active'){
        $stmt = "UPDATE users SET active = ? WHERE ID = ?";
        $change = $db_obj->prepare($stmt);
        $change->bind_param("si", $value, $_POST['ID']);
        $change->execute();
        continue;
        }else if($key == 'street'){
        $stmt = "UPDATE users SET street = ? WHERE ID = ?";
        $change = $db_obj->prepare($stmt);
        $change->bind_param("si", $value, $_POST['ID']);
        $change->execute();
        continue;
        }else if($key == 'ort'){
        $stmt = "UPDATE users SET ort = ? WHERE ID = ?";
        $change = $db_obj->prepare($stmt);
        $change->bind_param("si", $value, $_POST['ID']);
        $change->execute();
        continue;
        }else if($key == 'plz'){
        $stmt = "UPDATE users SET plz = ? WHERE ID = ?";
        $change = $db_obj->prepare($stmt);
        $change->bind_param("si", $value, $_POST['ID']);
        $change->execute();
        continue;
        }
    }
}
            header('Location: ../pages/homepage.php');

?>