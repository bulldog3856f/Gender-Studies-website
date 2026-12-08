<?php
    require_once('../pageElements/sessionStart.php');
    require_once('../pageElements/checkKP.php'); 

?>
<!DOCTYPE html>
<html>


    <head>
        <?php 
        include('../pageElements/metadata.php'); 
        ?>

        <title>Mein Kundenprofil</title>
        <style>
            .registry-container {
                max-width: 700px;
                margin: 30px auto;
                padding: 20px;
                background: #f5f5f5;
                border-radius: 12px;
                box-shadow: 0 2px 6px rgba(0,0,0,.1);
            }
        </style>
    </head>
    <body>
        <?php 
        include('../pageElements/navigation.php'); 
        ?>

      <main class="container">
            <h1>Mein Kundenprofil</h1>

            <?php 
                if (isset($_GET['success'])): 
            ?>
                <div class="alert alert-success">Ihre Daten wurden erfolgreich gespeichert.</div>
            <?php 
                elseif (isset($_GET['error'])): 
            ?>
                <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>
            <div class="container">
                <div class="registry-container">
                    <form method="POST" action="../pageElements/saveKP.php">
                        <h2>Stammdaten</h2>
                        <div>
                            <div>
                                <a>Pflichtfelder sind mit * markiert</a>
                            </div>
                            <br></br>
                            <div class="col-md-3">
                                <h5>Personen‑Informationen</h5>
                                <label class="form-label" for="anrede">Anrede: *</label>
                                <select class="form-control" id="anrede" name="anrede" required>
                                    <option value="Herr"   <?= $userData['anrede'] === 'Herr'   ? 'selected' : ''; ?>>Herr</option>
                                    <option value="Frau"   <?= $userData['anrede'] === 'Frau'   ? 'selected' : ''; ?>>Frau</option>
                                    <option value="Divers" <?= $userData['anrede'] === 'Divers' ? 'selected' : ''; ?>>Divers</option>
                                    <option value="keine_Angabe" <?= $userData['anrede'] === 'keine_Angabe' ? 'selected' : ''; ?>>Keine Angabe</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="vorname" class="form-label">Vorname: *</label>
                                <input type="text" id="vorname" name="vorname" class="form-control" maxlength="20"
                                    value="<?= htmlspecialchars($userData['vorname']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="nachname" class="form-label">Nachname: *</label>
                                <input type="text" id="nachname" name="nachname" class="form-control" maxlength="20"
                                    value="<?= htmlspecialchars($userData['nachname']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="geburtsdatum" class="form-label">Geburtsdatum:</label>
                                <input type="date" id="geburtsdatum" name="geburtsdatum" class="form-control"
                                    value="<?= htmlspecialchars($userData['geburtsdatum']); ?>">
                            </div>
                        </div>    
                        <hr></hr>
                        <div>
                            <div class="mb-3">
                                <h5>Adressdaten</h5>
                                <label for="street" class="form-label">Straße / Hausnr.: *</label>
                                <input type="text" id="street" name="street" class="form-control"
                                    value="<?= htmlspecialchars($userData['street']); ?>" required>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="plz" class="form-label">PLZ: *</label>
                                    <input type="text" id="plz" name="plz" class="form-control"
                                        value="<?= htmlspecialchars($userData['plz']); ?>" required>
                                </div>
                                <div class="col-md-8">
                                    <label for="ort" class="form-label">Ort: *</label>
                                    <input type="text" id="ort" name="ort" class="form-control"
                                        value="<?= htmlspecialchars($userData['ort']); ?>" required>
                                </div>
                            </div>
                        </div>    
                        <hr></hr>
                        <div>
                            <div class="mb-3">
                                <h5>Kontakt‑ / Zugangsdaten</h5>
                                <label for="email" class="form-label">E‑Mail‑Adresse: *</label>
                                <input type="email" id="email" name="email" class="form-control"
                                    value="<?= htmlspecialchars($userData['email']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="telefonnummer" class="form-label">Telefonnummer: *</label>
                                <input type="tel" id="telefonnummer" name="telefonnummer" class="form-control"
                                    value="<?= htmlspecialchars($userData['telefonnummer']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="username" class="form-label">Benutzername: *</label>
                                <input type="text" id="username" name="username" class="form-control" maxlength="20"
                                    value="<?= htmlspecialchars($userData['username']); ?>" required>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="password1" >Neues Passwort:</label>
                                    <input type="password" id="password1" name="password1" class="form-control"
                                        placeholder="nur ausfüllen, wenn ändern">
                                </div>
                                <div class="col-md-6">
                                    <label for="password2" >Passwort wiederholen:</label>
                                    <input type="password" id="password2" name="password2" class="form-control"
                                        placeholder="nochmals eingeben">
                                </div>
                            </div>
                        </div>
                        <hr></hr>
                        <div>
                            <h5>Zahlungsinformationen</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="kundengruppe" class="form-label">Kundengruppe: *</label>
                                    <select id="kundengruppe" name="kundengruppe" class="form-select">
                                        <option value="Privat"    <?= $userData['kundengruppe'] === 'Privat'    ? 'selected' : ''; ?>>Privat</option>
                                        <option value="Geschäft" <?= $userData['kundengruppe'] === 'Geschäft' ? 'selected' : ''; ?>>Geschäft</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="zahlungsart" class="form-label">Bevorzugte Zahlungsart: *</label>
                                    <select id="zahlungsart" name="zahlungsart" class="form-select">
                                        <option value="Lastschrift"    <?= $userData['zahlungsart'] === 'Lastschrift'    ? 'selected' : ''; ?>>Lastschrift</option>
                                        <option value="Kreditkarte" <?= $userData['zahlungsart'] === 'Kreditkarte' ? 'selected' : ''; ?>>Kreditkarte</option>
                                        <option value="PayPal"        <?= $userData['zahlungsart'] === 'PayPal'        ? 'selected' : ''; ?>>PayPal</option>
                                    </select>
                                </div>
                            </div>                
                        </div>
                        <br></br>
                        <button type="submit" class="btn btn-primary w-100">Änderungen speichern</button>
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
