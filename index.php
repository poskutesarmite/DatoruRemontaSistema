
<?php
// Pievienojam datubāzes savienojumu
require __DIR__ . '/config/database.php';
?>
<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Datoru Remonta Centrs</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="sakums">

    <nav class="sakums-nav">
        <a href="index.php" class="sakums-logo">
            <span>PC</span> Remonta Centrs
        </a>

        <div class="sakums-links">
            <a href="#pakalpojumi">Pakalpojumi</a>
            <a href="#par-mums">Par mums</a>
            <a href="login.php">Pieslēgties</a>
            <a href="register.php" class="sakums-nav-poga">
                Reģistrēties
            </a>
        </div>
    </nav>

    <section class="sakums-hero">

        <div class="sakums-hero-teksts">
            <p class="sakums-mazais-virsraksts">
                <span>●</span> Datoru remonta un apkopes sistēma
            </p>

            <h1>
                Tavam datoram<br>
                <span>jauna dzīve!</span>
            </h1>

            <p class="sakums-apraksts">
                Ērti piesaki datora remontu, pārvaldi savus
                pieteikumus un seko līdzi remonta statusam
                vienuviet.
            </p>

            <div class="sakums-pogas">
                <a href="register.php" class="sakums-poga-galvena">
                    Pieteikties sistēmā →
                </a>

                <a href="login.php" class="sakums-poga-otra">
                    Pieslēgties
                </a>
            </div>
        </div>

        <div class="sakums-attels">
            <div class="sakums-datora-kartite">
                <div class="sakums-datora-ikona">💻</div>
                <h3>Datora apkope</h3>
                <p>Rūpes par tava datora darbību</p>
                <div class="sakums-statuss">
                    <span></span> Sistēma gatava darbam
                </div>
            </div>
        </div>

    </section>

    <section class="sakums-pakalpojumi" id="pakalpojumi">
        <div class="sakums-sadalas-virsraksts">
            <p>MŪSU IESPĒJAS</p>
            <h2>Ko piedāvā mūsu sistēma?</h2>
            <span>
                Viss nepieciešamais datoru remonta pieteikumu pārvaldībai.
            </span>
        </div>

        <div class="sakums-kartites">

            <div class="sakums-kartite">
                <div class="sakums-kartite-ikona">🔧</div>
                <h3>Remonta pieteikumi</h3>
                <p>
                    Izveido datora remonta pieteikumu
                    un iesniedz nepieciešamo informāciju.
                </p>
            </div>

            <div class="sakums-kartite">
                <div class="sakums-kartite-ikona">📋</div>
                <h3>Remonta statusi</h3>
                <p>
                    Pārbaudi savu pieteikumu un
                    seko līdzi remonta procesa gaitai.
                </p>
            </div>

            <div class="sakums-kartite">
                <div class="sakums-kartite-ikona">🖥️</div>
                <h3>Ierīču pārvaldība</h3>
                <p>
                    Pievieno savas ierīces un
                    pārvaldi ar tām saistīto informāciju.
                </p>
            </div>

        </div>
    </section>

    <section class="sakums-par-mums" id="par-mums">
        <h2>Vienkārša un ērta remonta pārvaldība</h2>
        <p>
            Mūsu sistēma palīdz klientiem un administratoriem
            organizēt datoru remonta pieteikumus vienuviet.
            Informācija ir pārskatāma un ērti pieejama.
        </p>

        <a href="register.php" class="sakums-poga-galvena">
            Sākt darbu →
        </a>
    </section>

    <footer class="sakums-footer">
        <p>© 2026 Datoru Remonta Centrs</p>
        <p>Datoru remonta pieteikumu pārvaldības sistēma</p>
    </footer>

</div>

</body>
</html>