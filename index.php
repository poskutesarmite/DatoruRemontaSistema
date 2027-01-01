<?php
require __DIR__ . '/config/database.php';
?>
<!DOCTYPE html>
<html lang="lv">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Datoru Remonta Centrs</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
    background: #080f1e;
    color: white;
    line-height: 1.6;
}

a {
    color: white;
    text-decoration: none;
}

header {
    background: #101d33;
    padding: 20px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.logo {
    font-size: 24px;
    font-weight: bold;
    color: #38bdf8;
}

nav {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

nav a:hover {
    color: #38bdf8;
}

.hero {
    padding: 90px 7%;
    text-align: center;
    background: linear-gradient(135deg, #102746, #080f1e);
}

.hero h1 {
    font-size: 46px;
    margin: 20px 0;
}

.hero h1 span {
    color: #38bdf8;
}

.hero p {
    color: #cbd5e1;
    max-width: 700px;
    margin: 0 auto 25px;
}

.poga {
    display: inline-block;
    background: #0284c7;
    padding: 12px 25px;
    border-radius: 7px;
    margin: 5px;
    font-weight: bold;
}

.poga:hover {
    background: #0369a1;
}

section {
    padding: 65px 7%;
}

.virsraksts {
    text-align: center;
    margin-bottom: 35px;
}

.virsraksts h2 {
    font-size: 30px;
    color: #38bdf8;
    margin-bottom: 10px;
}

.kartites {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 20px;
}

.kartite {
    background: #14243c;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #263d5c;
}

.kartite h3 {
    color: #38bdf8;
    margin-bottom: 12px;
}

.kartite p {
    color: #cbd5e1;
}

.cena {
    color: #38bdf8;
    font-weight: bold;
    margin-top: 12px;
}

#kontakti {
    background: #101d33;
    text-align: center;
}

footer {
    background: #060b15;
    padding: 25px;
    text-align: center;
    color: #94a3b8;
}

@media (max-width: 600px) {
    .hero h1 {
        font-size: 32px;
    }

    header {
        justify-content: center;
    }

    nav {
        justify-content: center;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">PC Remonta Centrs</div>

    <nav>
        <a href="#sakums">Sākums</a>
        <a href="#pakalpojumi">Pakalpojumi</a>
        <a href="#komplektesana">Komplektēšana</a>
        <a href="#cenradis">Cenrādis</a>
        <a href="#kontakti">Kontakti</a>
        <a href="login.php">Klientu zona</a>
    </nav>
</header>

<div class="hero" id="sakums">
    <h1>Tavam datoram <span>jauna dzīve!</span></h1>
    <p>
        Datoru diagnostika, remonts, apkope un komplektēšana.
        Palīdzēsim izvēlēties piemērotākos risinājumus tavam datoram.
    </p>
    <a href="#pakalpojumi" class="poga">Mūsu pakalpojumi</a>
    <a href="register.php" class="poga">Pieteikt remontu</a>
</div>

<section id="pakalpojumi">
    <div class="virsraksts">
        <h2>Mūsu pakalpojumi</h2>
        <p>Palīdzība dažādās datoru tehniskajās problēmās.</p>
    </div>

    <div class="kartites">
        <div class="kartite">
            <h3>🔧 Datoru diagnostika</h3>
            <p>Noskaidrojam datora darbības traucējumu iemeslus.</p>
        </div>

        <div class="kartite">
            <h3>💻 Datoru remonts</h3>
            <p>Meklējam un novēršam datora tehniskās problēmas.</p>
        </div>

        <div class="kartite">
            <h3>🧹 Datoru tīrīšana</h3>
            <p>Datora iekšējā tīrīšana un dzesēšanas sistēmas apkope.</p>
        </div>

        <div class="kartite">
            <h3>⚙️ Komponenšu nomaiņa</h3>
            <p>Palīdzam nomainīt vai uzlabot datora komponentes.</p>
        </div>
    </div>
</section>

<section id="komplektesana">
    <div class="virsraksts">
        <h2>Datoru konfigurēšana un komplektēšana</h2>
        <p>Palīdzam izvēlēties datoram piemērotas komponentes.</p>
    </div>

    <div class="kartites">
        <div class="kartite">
            <h3>Procesors (CPU)</h3>
            <p>Datora veiktspējai piemērota procesora izvēle.</p>
        </div>

        <div class="kartite">
            <h3>Mātesplate</h3>
            <p>Procesoram un pārējām komponentēm piemērota plate.</p>
        </div>

        <div class="kartite">
            <h3>Operatīvā atmiņa (RAM)</h3>
            <p>Atmiņas izvēle un tās apjoma palielināšana.</p>
        </div>

        <div class="kartite">
            <h3>SSD disks</h3>
            <p>Datu glabāšanas un datora darbības uzlabošana.</p>
        </div>

        <div class="kartite">
            <h3>Videokarte (GPU)</h3>
            <p>Videokartes izvēle un nomaiņa.</p>
        </div>

        <div class="kartite">
            <h3>Datora salikšana</h3>
            <p>Komponenšu montāža un datora sagatavošana darbam.</p>
        </div>
    </div>
</section>

<section id="cenradis">
    <div class="virsraksts">
        <h2>Pakalpojumu cenrādis</h2>
        <p>Cenas tiks precizētas pēc pakalpojumu un darba apjoma izvērtēšanas.</p>
    </div>

    <div class="kartites">
        <div class="kartite">
            <h3>Datora diagnostika</h3>
            <p>Problēmas un datora stāvokļa pārbaude.</p>
            <div class="cena">Cena pēc vienošanās</div>
        </div>

        <div class="kartite">
            <h3>Datora tīrīšana</h3>
            <p>Datora tīrīšanas un apkopes darbi.</p>
            <div class="cena">Cena pēc vienošanās</div>
        </div>

        <div class="kartite">
            <h3>Komponenšu nomaiņa</h3>
            <p>Detaļu nomaiņas un uzstādīšanas darbi.</p>
            <div class="cena">Cena pēc vienošanās</div>
        </div>
    </div>
</section>

<section>
    <div class="virsraksts">
        <h2>Kā pieteikt remontu?</h2>
    </div>

    <div class="kartites">
        <div class="kartite">
            <h3>1. Reģistrējies</h3>
            <p>Izveido savu klienta kontu sistēmā.</p>
        </div>

        <div class="kartite">
            <h3>2. Piesaki remontu</h3>
            <p>Apraksti datora problēmu un iesniedz pieteikumu.</p>
        </div>

        <div class="kartite">
            <h3>3. Seko līdzi</h3>
            <p>Klientu zonā pārbaudi remonta pieteikuma statusu.</p>
        </div>
    </div>

    <div style="text-align:center; margin-top:30px;">
        <a href="register.php" class="poga">Reģistrēties</a>
        <a href="login.php" class="poga">Pieslēgties</a>
    </div>
</section>

<section id="kontakti">
    <div class="virsraksts">
        <h2>Kontakti</h2>
        <p>Datoru Remonta Centrs</p>
    </div>

    <p>Kontaktpersona: Sarmīte Poškute</p>
    <p>E-pasts: poskutesarmite@gmail.com</p>
    <p>Tālrunis: 22244488</p>
</section>

<footer>
    <p>© 2027 Datoru Remonta Centrs</p>
    <p>Datoru remonts, apkope un komplektēšana</p>
</footer>

</body>
</html>