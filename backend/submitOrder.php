<?php
session_start();
include_once("../pageElements/db_access.php");

$username = $_SESSION['username'];
$stmt = $db_obj->prepare("SELECT ID FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$user_id = $user['ID'];

foreach ($_SESSION['cart'] as $item) {
    $product_id = $item['productID'];
    $quantity = (int)$item['quantity'];

    for ($i = 0; $i < $quantity; $i++) {
        $insert_stmt = $db_obj->prepare("INSERT INTO users_products (users_ID, products_ID, valid_from) VALUES (?, ?, NOW())");
        $insert_stmt->bind_param("ii", $user_id, $product_id);

                if (!$insert_stmt->execute()) {
            error_log("Insert failed: " . $insert_stmt->error);
        }
        $insert_stmt->close();
    }
}
unset($_SESSION['cart']);
?>