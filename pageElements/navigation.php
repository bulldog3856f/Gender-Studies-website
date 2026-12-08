<header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" id="logo" href=""><img src="../images/WE_Logo.png" alt="WE_Logo" height="40" width="40"></a>
            <script>function setLogoLink(link){
                document.getElementById("logo").href = link;
            }</script>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0" id="navigationsleiste">

                    <script>
                        function buildNavbar() {
                            let navi = document.getElementById("navigationsleiste");

                            liste.forEach(seite => {
                                if (seite.name != "Login" || seite.name != "Logout" || seite.name != "Kundenkonto") {
                                    let unterseite = document.createElement("li");
                                    unterseite.classList.add("nav-item");
                                    let inhalt = document.createElement("a");
                                    inhalt.classList.add("nav-link");
                                    let me = inhalt.href.split("/")[(inhalt.href.split("/")).length - 1];
                                    let loc = window.location.href.split("/")[(window.location.href.split("/")).length - 1];
                                    inhalt.href = seite.link;
                                    inhalt.textContent = seite.name;
                                    // console.log(seite.name + " " + inhalt.href + " " + loc);
                                    if (inhalt.href.split("/")[(inhalt.href.split("/")).length - 1] == loc) {
                                        inhalt.classList.add("active1");
                                        inhalt.classList.add("active");
                                    }
                                    unterseite.appendChild(inhalt);
                                    navi.appendChild(unterseite);
                                }
                            });

                            let rightSide = document.getElementById("logging");
                            logListe.forEach(item => {
                                    let unterseite = document.createElement("li");
                                    unterseite.classList.add("nav-item");
                                    let inhalt = document.createElement("a");
                                    inhalt.classList.add("nav-link");
                                    let me = inhalt.href.split("/")[(inhalt.href.split("/")).length - 1];
                                    let loc = window.location.href.split("/")[(window.location.href.split("/")).length - 1];
                                    inhalt.href = item.link;
                                    inhalt.textContent = item.name;
                                    // console.log(seite.name + " " + inhalt.href + " " + loc);
                                    if (inhalt.href.split("/")[(inhalt.href.split("/")).length - 1] == loc) {
                                        inhalt.classList.add("active1");
                                        inhalt.classList.add("active");
                                    }
                                    unterseite.appendChild(inhalt);
                                    rightSide.appendChild(unterseite);
                            });
                        }
                    </script>

                </ul>
                <ul class="navbar-nav  mb-2 mb-lg-0" id="logging">
                    <?php
                    // if ($_SESSION["loggedIn"] == true) {
                    //     echo "<li class='nav-item'><a class='nav-link' href='../pages/kundenProfil.php'>Mein Profil</a></li>" . " " . "<li class='nav-item'><a class='nav-link' href='../backend/logout.php' id='logout'>Logout</a></li>";
                    // } else {
                    //     echo "<a class='nav-link' href='../pages/login.php'>Login</a>";
                    // }
                    ?>
                </ul>
            </div>
        </div>
    </nav>
</header>