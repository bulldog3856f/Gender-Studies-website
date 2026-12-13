<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: homepage.php");
    exit;
}

require_once("../../backend/db_access.php");

try {
    $statement = $db_obj->prepare(
        "INSERT INTO surveyData (`dateTime`, begun, completed) VALUES (NOW(), TRUE, FALSE)"
    );
    if (!$statement) {
        throw new RuntimeException($db_obj->error);
    }

    if (!$statement->execute()) {
        throw new RuntimeException($statement->error);
    }

    header("Location: produkte.php");
    exit;
} catch (Throwable $error) {
    error_log("Failed to record quiz start: " . $error->getMessage());
    http_response_code(500);
    echo "Unable to start the quiz.";
}
?>
