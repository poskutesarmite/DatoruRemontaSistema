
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

<main class="container dashboard-lapa">

    <div class="dashboard-virsraksts">
        <div>
            <p class="dashboard-mazais">PC REMONTA CENTRS</p>

            <h1>Vadības panelis</h1>

            <p class="dashboard-apraksts">
                Pārvaldi datoru remonta sistēmas darbību vienuviet.
            </p>
        </div>

        <a href="logout.php" class="dashboard-iziet">
            Iziet no sistēmas →
        </a>
    </div>

    <section class="dashboard-sveiciens">

        <div class="dashboard-sveiciens-ikona">👋</div>

        <div>
            <h2>
                Sveicināts,
                <?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?>!
            </h2>

            <p>
                Tu esi veiksmīgi pieslēdzies datoru remonta sistēmai.
            </p>
        </div>

    </section>

    <section class="dashboard-sadalas">

        <div class="dashboard-sadalas-virsraksts">
            <h2>Sistēmas sadaļas</h2>
            <p>Izvēlies sadaļu, kurā vēlies strādāt.</p>
        </div>

        <div class="dashboard-kartites">

            <a href="repairs/index.php" class="dashboard-kartite">
                <div class="dashboard-ikona">🔧</div>
                <h3>Remonta pieteikumi</h3>
                <p>Pieteikumu izveide un pārvaldība.</p>
                <span>Atvērt sadaļu →</span>
            </a>

            <a href="customers/index.php" class="dashboard-kartite">
                <div class="dashboard-ikona">👥</div>
                <h3>Klientu uzskaite</h3>
                <p>Klientu informācijas pārvaldība.</p>
                <span>Atvērt sadaļu →</span>
            </a>

            <a href="devices/index.php" class="dashboard-kartite">
                <div class="dashboard-ikona">💻</div>
                <h3>Ierīču uzskaite</h3>
                <p>Datoru un citu ierīču uzskaite.</p>
                <span>Atvērt sadaļu →</span>
            </a>

            <a href="repairs/darbi.php" class="dashboard-kartite">
                <div class="dashboard-ikona">🛠️</div>
                <h3>Remonta darbi</h3>
                <p>Veikto remonta darbu uzskaite.</p>
                <span>Atvērt sadaļu →</span>
            </a>

            <a href="parts/index.php" class="dashboard-kartite">
                <div class="dashboard-ikona">⚙️</div>
                <h3>Rezerves daļas</h3>
                <p>Rezerves daļu informācijas pārvaldība.</p>
                <span>Atvērt sadaļu →</span>
            </a>

            <a href="repairs/dalas.php" class="dashboard-kartite">
                <div class="dashboard-ikona">🔩</div>
                <h3>Daļu piesaiste remontam</h3>
                <p>Rezerves daļu piesaiste remonta darbiem.</p>
                <span>Atvērt sadaļu →</span>
            </a>

            <a href="reports/statistika.php" class="dashboard-kartite">
                <div class="dashboard-ikona">📊</div>
                <h3>Sistēmas statistika</h3>
                <p>Remonta sistēmas datu pārskats.</p>
                <span>Atvērt sadaļu →</span>
            </a>

        </div>

    </section>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>