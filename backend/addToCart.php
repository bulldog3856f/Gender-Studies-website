<?php
session_start();

$json = file_get_contents('php://input');
$data = json_decode($json, true); // Convert to associative array
$productID = $data["productID"] ?? "";

$exists = false;
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}
foreach ($_SESSION["cart"] as &$item) {
    if ($productID == $item['productID']) {
        $item['quantity']++;
        $exists = true;
        break;
    }
}
unset($item);

if ($exists == false) {
    $_SESSION["cart"][] = [
        'productID' => $productID,
        'quantity' => 1
    ];
}
