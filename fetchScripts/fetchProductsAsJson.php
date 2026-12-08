<?php
require_once("../pageElements/db_access.php");

$json = file_get_contents('php://input');
$data = json_decode($json, true); // Convert to associative array
$searchTerm = $data["productSearch"] ?? "";

if (empty($searchTerm)) {
    $sql = "SELECT * FROM products";
    $results = $db_obj->prepare($sql);
} else {
    $searchPattern = "%" . $searchTerm . "%";
    $sql_filtered = "SELECT * FROM products WHERE name like ?";
    $results = $db_obj->prepare($sql_filtered);
    $results->bind_param("s", $searchPattern);
}

$results->execute();
$data = $results->get_result();

$products = [];
while ($row = $data->fetch_assoc()) {
    $products[] = $row;
};

header('Content-Type: application/json');
echo json_encode($products);
?>