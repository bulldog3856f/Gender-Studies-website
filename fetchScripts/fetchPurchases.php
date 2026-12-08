<?php
session_start();
include_once("../pageElements/db_access.php");

$stmt = $db_obj->prepare("SELECT users_ID, products_ID, name, price FROM `users_products` LEFT JOIN `products` on products.ID= `products_ID` GROUP BY users_products.ID, users_ID, products_ID;");
$stmt->execute();
$result = $stmt->get_result();
$purchases = [];
while ($row = $result->fetch_assoc()) {
    $purchases[] = $row;
}

header('Content-Type: application/json');
echo json_encode($purchases);
?>