
<?php
session_start();

// Pārbaudām, vai lietotājs ir pieslēdzies
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Iegūstam lietotāja vārdu
$userName = $_SESSION['user_name'] ?? 'Lietotājs';
?>

<?php require __DIR__ . '/includes/header.php'; ?>

<main class="container">
    <h1>Vadības panelis</h1>

    <h2>Sveicināts, <?= htmlspecialchars($userName) ?>!</h2>

    <p>Tu esi veiksmīgi pieslēdzies datoru remonta sistēmai.</p>

    <h3>Sistēmas sadaļas</h3>

    <ul>
        <li>Datoru remonta pieteikumi</li>
        <li>Klientu uzskaite</li>
        <li>Ierīču uzskaite</li>
        <li>Remonta darbu uzskaite</li>
        <li>Statistika</li>
    </ul>

    <p>
        <a href="logout.php">Iziet no sistēmas</a>
    </p>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>