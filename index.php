<?php
// Iekļaujam datubāzes savienojumu
require __DIR__ . '/config/database.php';
?>
<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datoru remonta sistēma</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <h1>Datoru remonta pieteikumu sistēma</h1>
        <p>Vienkārša un ērta datoru remonta pārvaldība</p>
    </header>

    <main>
        <h2>Laipni lūdzam!</h2>
        <p>Šajā sistēmā iespējams pieteikt datoru remontam un sekot līdzi remonta gaitai.</p>

        <div class="izvelne">
            <a href="login.php">Pieslēgties</a>
            <a href="register.php">Reģistrēties</a>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Datoru remonta sistēma</p>
    </footer>

</body>
</html>