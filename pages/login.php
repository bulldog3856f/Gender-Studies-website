<?php
require_once("../pageElements/sessionStart.php");
if ($_SESSION["loginCounter"] < 1) {
    $_SESSION["failedLogin"] = false;
}
?>
<!DOCTYPE html>
<html>

<head>
    <?php
    include("../pageElements/metadata.php")
    ?>
    <style>
        .login-container {
            max-width: 400px;
            margin: 100px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <header>
        <?php
        include("../pageElements/navigation.php")
        ?>
    </header>
    <main>
        <div class="container">
            <div class="login-container">
                <h2 class="text-center mb-4">Login</h2>
                <form method="post" action="../backend/verifyLogin.php">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" <?php if ($_SESSION["failedLogin"] == true) {
                                                                                                    echo "style='border-color: red;'";
                                                                                                } ?>required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" <?php if ($_SESSION["failedLogin"] == true) {
                                                                                                        echo "style='border-color: red;'";
                                                                                                    } ?> required>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value='true' id="stayLoggedIn" name="stayLoggedIn">
                        <label class="form-check-label" for="stayLoggedIn">
                            Eingeloggt bleiben?
                        </label>
                    </div>

                    <div id="notification">
                        <?php if ($_SESSION["activeUser"] == false) {
                            echo "Useraccount deaktiviert";
                        } else if ($_SESSION["failedLogin"] == true) {
                            echo "Falsche Anmeldedaten";
                        }
                        $_SESSION["failedLogin"] = false; ?>
                    </div>
                    <script>
                        function clearLogin() {
                            document.getElementById("notification").textContent = "";
                            document.getElementById("username").style = "";
                            document.getElementById("password").style = "";
                        }
                        document.getElementById("username").addEventListener("keydown", clearLogin);
                        document.getElementById("password").addEventListener("keydown", clearLogin);
                    </script>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                    <hr>
                    <div class="text-center">
                        <p>Noch nicht Kunde? <a href="../pages/registrierung.php">jetzt registrieren</a></p>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <?php
    include("../pageElements/footer.html")
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
        crossorigin="anonymous"></script>
</body>

</html>