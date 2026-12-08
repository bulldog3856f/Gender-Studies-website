<?php
  require_once('../pageElements/sessionStart.php');
?>
<!DOCTYPE html>
<html>

<head>
    <?php
    include('../pageElements/metadata.php');
    ?>

    <style>
    .registry-container {
    max-width: 700px;
    margin: 30px auto;
    padding: 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
}
    </style>
</head>

<body>
    <?php
    include('../pageElements/navigation.php');
    ?>

    <main class="container">
        <h1>Wir freuen Uns, dass Sie sich für unsere Onlineservices interessieren!</h1>
        <div class="container">
            <div class="registry-container">
                <form id="regist-form" action="../pageElements/registry.php" method="post">
                    <h2>Bitte geben Sie ihre Daten ein</h2>
                    <div>
                        <a>Pflichtfleder sind mit einem * markiert</a>
                    </div>
                    <div>
                        
                        <br></br>
                        <h5>Personen-Informationen</h5>
                        <div class="col-md-3">
                            
                            <label class="form-label" for="anrede">Anrede:*</label>
                            <select class="form-control" id="anrede" name="anrede" required>
                                <option value="">-- Bitte wählen --</option>
                                <option value="Herr">Herr</option>
                                <option value="Frau">Frau</option>
                                <option value="Divers">Divers</option>
                                <option value="keine_Angabe">Keine Angabe</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="vorname">Vorname:*</label>
                            <input type="text" class="form-control" id="vorname" name="vorname" required>
                        </div>
                        <div class="col-md-6">
                            <label for="nachname">Nachname:*</label>
                            <input type="text" class="form-control" id="nachname" name="nachname" required>
                        </div>
                        <div class="col-md-6">
                            <label for="geburtsdatum">Geburtsdatum:*</label>
                            <input type="date" class="form-control" id="geburtsdatum" name="geburtsdatum" required>
                        </div>
                    </div>    
                    <hr></hr>
                    <div> 
                        <h5>Adresse</h5>   
                        <div class="mb-3">
                            <label for="street">Straße / Hausnr.:*</label>
                            <input type="street" class="form-control" id="street" name="street" required>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4">    
                                <label for="plz">PLZ:*</label>
                                <input type="text" class="form-control" id="plz" name="plz" placeholder="1110" pattern="[0-9]{4}" required>
                            </div>
                            <div class="col-md-8">
                                <label for="ort">Ort:*</label>
                            <input type="text" class="form-control" id="ort" name="ort" required>
                            </div>                                          
                        </div>
                    </div>    
                    <hr></hr>
                    <div>
                        <h5>Benutzerdaten</h5>    
                        <div class="mb-3">
                            <label for="email">Email:*</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="example@example.com" pattern="[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{1,3}" required>
                        </div>
                        <div class="mb-3">
                            <label for="telefonnummer">Telefonnummer:*</label>
                            <input type="tel" class="form-control" id="telefonnummer" name="telefonnummer" placeholder="+43810001503" pattern="^\+?[1-9]{1}[0-9]{3,14}$" required>
                        </div>
                        <div class="mb-3"> 
                            <label for="username">Benutzername:*</label>
                            <input type="text" class="form-control" name="username" required>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="password1">Passwort:*</label>
                                <input type="password"  id="password1"  class="form-control" name="password1" required>
                            </div>
                            <div class="col-md-6">
                                <label for="password2">Passwort wiederholen:*</label>
                                <input type="password" id="password2" class="form-control" name="password2" required>
                            </div>
                        </div>
                    </div>
                    <hr></hr>
                    <div>
                        <h5>Zahlungsinformationen</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="kundengruppe" class="form-label">Kundengruppe:*</label>
                                <select class="form-control" id="kundengruppe" name="kundengruppe" required>
                                    <option value="">-- Bitte wählen --</option>
                                    <option value="Privat">Privatkunde</option>
                                    <option value="Geschaeftlich">Geschäftskunde</option>                              
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="zahlungsart" class="form-label">Zahlungsart:*</label>
                                <select class="form-control" id="zahlungsart" name="zahlungsart" required>
                                    <option value="">-- Bitte wählen --</option>
                                    <option value="Lastschrift">Lastschrift</option>
                                    <option value="Kreditkarte">Kreditkarte</option>
                                    <option value="PayPal">PayPal</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <br></br>
                    <button type="submit" class="btn btn-primary w-100">Jetzt Registrieren</button>
                        <!--<br><input type="submit" value="Jetzt Registrieren" class="form-control"></br>-->    
                </form>
            </div>
        </div>
    </main>
    <script>
        function pwCheck(){
            const passw1 = document.getElementById('password1');
            const passw2 = document.getElementById('password2');
            if (passw1.value && passw2.value && passw1.value !== passw2.value) {
                passw1.classList.add('is-invalid');
                passw2.classList.add('is-invalid');
                return false;
                }
                passw1.classList.remove('is-invalid');
                passw2.classList.remove('is-invalid');
                return true;
            }
            ['password1','password2'].forEach(id => document.getElementById(id)?.addEventListener('input', pwCheck));
            document.querySelector('form').addEventListener('submit', e => { if (!pwCheck()) e.preventDefault(); });
        </script>

    <?php
        include("../pageElements/footer.html")
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
        crossorigin="anonymous">
    </script>
</body>
</html>