<?php 
require_once("../pageElements/db_access.php");

$json = file_get_contents('php://input');
$data = json_decode($json, true); // Convert to associative array
$searchTerm = $data["userSearch"] ?? "";

if (empty($searchTerm)) {
    $sql = "SELECT * FROM users";
    $results = $db_obj->prepare($sql);
} else {
    $searchPattern = "%" . $searchTerm . "%";
    $sql_filtered = "SELECT * FROM users WHERE vorname like ? or nachname like ? or username like ?";
    $results = $db_obj->prepare($sql_filtered);
    $results->bind_param("sss", $searchPattern, $searchPattern, $searchPattern);
}

$results->execute();
$data = $results->get_result();

$users = [];
while($row = $data->fetch_assoc()){
    $users[] = $row;
};

header('Content-Type: application/json');
echo json_encode($users);
?>