
<?php
session_start();

// Pārbaudām, vai lietotājs ir pieslēdzies.
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Iegūstam lietotāja vārdu.
$userName = $_SESSION['user_name'] ?? 'Lietotājs';

// Lapas nosaukums.
$pageTitle = "Vadības panelis";
?>

<?php require __DIR__ . '/includes/header.php'; ?>

<main class="container">

    <h1>Vadības panelis</h1>

    <h2>
        Sveicināts,
        <?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?>!
    </h2>

    <p>
        Tu esi veiksmīgi pieslēdzies datoru remonta sistēmai.
    </p>

    <h3>Sistēmas sadaļas</h3>

    <ul class="izvelne">

        <li>
            <a href="repairs/index.php">
                Datoru remonta pieteikumi
            </a>
        </li>

        <li>
            <a href="customers/index.php">
                Klientu uzskaite
            </a>
        </li>

        <li>
            <a href="devices/index.php">
                Ierīču uzskaite
            </a>
        </li>

        <li>
            <a href="repairs/darbi.php">
                Remonta darbu uzskaite
            </a>
        </li>

        <li>
            <a href="parts/index.php">
                Rezerves daļu uzskaite
            </a>
        </li>

        <li>
            <a href="repairs/dalas.php">
                Rezerves daļu piesaiste remontam
            </a>
        </li>

        <li>
            <a href="reports/statistika.php">
                Sistēmas statistika
            </a>
        </li>

    </ul>

    <p>
        <a href="logout.php">Iziet no sistēmas</a>
    </p>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>