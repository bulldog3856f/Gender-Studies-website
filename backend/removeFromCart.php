<?php
session_start();

$json = file_get_contents('php://input');
$data = json_decode($json, true); // Convert to associative array
$productID = $data["productID"] ?? "";

foreach ($_SESSION["cart"] as &$item) {
    if ($productID == $item['productID']) {
        $item['quantity']--;
        break;
    }
}
unset($item);
foreach ($_SESSION["cart"] as $key => $item) {
        if ($item['quantity'] < 1) {
            unset($_SESSION["cart"][$key]);
            $_SESSION["cart"] = array_values($_SESSION["cart"]); // Re-indexierung
        }
    }

unset($item);
