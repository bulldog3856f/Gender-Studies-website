<?php
    require_once("../pageElements/sessionStart.php");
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
    <!-- <?php
    include("../pageElements/navigation.php")
    ?> -->

    <main>
        <!-- Hero Section -->
        <section class="hero-section text-center">
            <div class="container">
                <h1 class='display-4'>How much would life cost if you were not you?</h1>
                <p class="lead">Find out!</p>
                <form action="../backend/startQuiz.php" method="post">
                    <button type="submit" class="btn border border-black btn-lg">Start</button>
                </form>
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
</body>

</html>