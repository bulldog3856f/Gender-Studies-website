<?php
require_once("../pageElements/db_access.php");

header('Content-Type: application/json; charset=utf-8');

try {
    $sql = "SELECT ID, question, correct, incorrect1, incorrect2, incorrect3, infotext, linkInfomaterial FROM quizdaten ORDER BY ID ASC";
    $results = $db_obj->prepare($sql);
    if (!$results) {
        throw new RuntimeException($db_obj->error);
    }

    if (!$results->execute()) {
        throw new RuntimeException($results->error);
    }

    $data = $results->get_result();
    if (!$data) {
        throw new RuntimeException($results->error);
    }

    $questions = [];
    while ($row = $data->fetch_assoc()) {
        $questions[] = $row;
    }

    echo json_encode($questions);
} catch (Throwable $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Unable to load questions']);
}
?>
