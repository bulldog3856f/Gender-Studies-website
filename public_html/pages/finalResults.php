<?php
    require_once("../pageElements/sessionStart.php");

    require_once("../../backend/db_access.php");
    try {
        $statement = $db_obj->prepare(
            "INSERT INTO surveyData (`dateTime`, begun, completed) VALUES (NOW(), FALSE, TRUE)"
        );
        if (!$statement) {
            throw new RuntimeException($db_obj->error);
        }

        if (!$statement->execute()) {
            throw new RuntimeException($statement->error);
        }
    } catch (Throwable $error) {
        error_log("Failed to record quiz completion: " . $error->getMessage());
        http_response_code(500);
        exit("Unable to record quiz completion.");
    }
?>
<!DOCTYPE html>
<html>

<head>
    <?php
    include("../pageElements/metadata.php")
    ?>

</head>

<body>
    <!--Header-inclusion-->

    <main>
        <!-- Hero Section -->
        <section class="hero-section text-center">
            <div class="container">
                <h1 class='display-4'>Thank you for participating!</h1>
                <h2 id="finalScore"></h2>
                <p class="lead">We hope that our quiz was able to raise your awareness of the impact it can have to be different from the norm.</p>
                <a href="produkte.php?restart=1" class="btn border  border-black btn-lg">Redo Quiz</a><!--link dynamisch einfügen lassen oder entfernen-->
            </div>
        </section>

    </main>
    <!-- Footer inclusion -->
    <?php
    include("../pageElements/footer.html")
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
        crossorigin="anonymous"></script>
    <script>
        const score = Number(sessionStorage.getItem('quiz:score') || '0');
        const questionTotal = Number(sessionStorage.getItem('quiz:total') || '0');
        document.getElementById('finalScore').textContent = `Your score: ${score} / ${questionTotal}`;
    </script>
</body>

</html>