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
    <?php
    include("../pageElements/navigation.php")
    ?>

    <main>
        <!-- Hero Section -->
        <section class="hero-section text-center">
            <div class="container">
                <?php
                if($_SESSION["admin"] == true){
                    echo "console.log('adminprivilegien aktiv')";
                }
                if($_SESSION["loggedIn"] == true){
                    echo "<h1>Hallo " . $_SESSION["username"] . "</h1>";
                }else{
                    echo "<h1 class='display-4'>Wilkommen bei Wien Energie</h1>";
                }
                ?>
                <p class="lead">Strom für alles und jeden</p>
                <a href="../pages/produkte.php" class="btn border border-black btn-lg">Unsere Produkte</a><!--link dynamisch einfügen lassen oder entfernen-->
            </div>
        </section>

        <?php
        ?>

        <!-- Features Section -->
        <section class="container">
            <div class="row text-center" id="verkaufsPunkte">

                <script>
                    let mainpList = [
                        {Titel: "24/7 Verfügbarkeit", Beschreibung: "Nutzen Sie Strom zu jeder Zeit, auch am Wochenende!"},
                        {Titel: "14 Tage Rücktrittsrecht", Beschreibung: "Sie haben nach Vertragsabschluss 14 Tage lang die Möglichkeit vom Vertrag zurückzutreten"},
                        {Titel: "Einfache Verrechnung", Beschreibung: "Erhalten sie monatlich eine Abrechnung ihrer angefallenen Kosten"}
                    ];

                    mainpList.forEach(argument => {
                        let block3 = document.createElement("div");
                        block3.classList.add("col-12", "col-md-4");
                        let block2 = document.createElement("div");
                        block2.classList.add("card", "card2");
                        let block1 = document.createElement("div");
                        block1.classList.add("class-body");
                        let head = document.createElement("h3");
                        let inhead = document.createElement("i");
                        inhead.classList.add("bi", "bi-truck");
                        head.appendChild(inhead);
                        head.textContent = argument.Titel;
                        let par = document.createElement("p");
                        par.textContent = argument.Beschreibung;
                        // console.log(par.textContent);

                        block1.appendChild(head);
                        block1.appendChild(par);
                        block2.appendChild(block1);
                        block3.appendChild(block2);
                        document.getElementById("verkaufsPunkte").appendChild(block3);
                    });

                </script>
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