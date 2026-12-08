<?php
session_start();
include_once("../pageElements/db_access.php");
$sql = "SELECT * FROM products WHERE ID = ?";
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
        $stmt = "UPDATE products SET ? = ? WHERE ID = ?";
        $change = $db_obj->prepare($stmt);
        $change->bind_param("ssi",  $key, $value, $_POST['ID']);
        // $change->execute();
    }
}
?>