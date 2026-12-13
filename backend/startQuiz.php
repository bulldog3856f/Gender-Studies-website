<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../public_html/pages/homepage.php");
    exit;
}

require_once(__DIR__ . "/db_access.php");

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

    header("Location: ../public_html/pages/produkte.php?restart=1");
    exit;
} catch (Throwable $error) {
    error_log("Failed to record quiz start: " . $error->getMessage());
    http_response_code(500);
    echo "Unable to start the quiz.";
}
?>
