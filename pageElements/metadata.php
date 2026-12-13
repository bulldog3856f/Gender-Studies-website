<title id="title">The cost of being different</title>
<script>
let liste = []; let obj ={}; let data; let logListe = [];

    async function fetchNavbar(){
        try {
            const response = await fetch('../fetchScripts/fetchNavbarItems.php');
            data = await response.json();

            Object.entries(data).forEach(([key,item]) => {
                if(key != "login" && key != "logout" && key != "profil"){
                obj = {name: item.name, link: item.link};
                liste.push(obj);
                // delete data[key];
                // console.log(data);
                // console.log(key);
                }else{
                    logListe.push(item);
                }
            });
            buildNavbar();
            buildFooter();
            Object.entries(data).forEach(([key,item]) => {if(key=='homepage'){setLogoLink(item.link)}});
            // setLogoLink(copyDataFull['home'].link);
        } catch (error) {
            console.error('Fehler beim Abrufen der Daten:', error);
        }
    }

    

    // console.log(liste);
    liste.forEach(eintrag => {
        if (eintrag.link == window.location.href.split("/")[(window.location.href.split("/")).length - 1]) {
            document.getElementById("title").textContent = eintrag.name;
        }
    });
</script>
<link rel="icon" type="image/x-icon" href="../images/money.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
<link rel="stylesheet" href="../styling/stylesheet.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">