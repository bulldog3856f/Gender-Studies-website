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
                <h1 class='display-4'>Thank you for participatin!</h1>
                <p class="lead">We hope that our quiz was able to raise your awareness of the impact it can have to be different from the norm.</p>
                <a href="../pages/produkte.php?restart=1" class="btn border  border-black btn-lg">Start</a><!--link dynamisch einfügen lassen oder entfernen-->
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