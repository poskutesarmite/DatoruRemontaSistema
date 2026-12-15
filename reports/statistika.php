
<?php
session_start();

// Pārbaudām, vai lietotājs ir pieslēdzies.
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Pieslēdzamies datubāzei.
require __DIR__ . '/../config/database.php';

// Lapas nosaukums.
$pageTitle = "Sistēmas statistika";

// Iegūstam kopējo klientu skaitu.
$totalCustomers = (int)$db->query(
    "SELECT COUNT(*) FROM customers"
)->fetchColumn();

// Iegūstam kopējo ierīču skaitu.
$totalDevices = (int)$db->query(
    "SELECT COUNT(*) FROM devices"
)->fetchColumn();

// Iegūstam kopējo remonta pieteikumu skaitu.
$totalRepairs = (int)$db->query(
    "SELECT COUNT(*) FROM repair_requests"
)->fetchColumn();

// Iegūstam kopējo reģistrēto remonta darbu skaitu.
$totalActions = (int)$db->query(
    "SELECT COUNT(*) FROM repair_actions"
)->fetchColumn();

// Iegūstam kopējo rezerves daļu atlikumu.
$totalParts = (int)$db->query(
    "SELECT COALESCE(SUM(quantity), 0) FROM parts"
)->fetchColumn();

// Aprēķinām noliktavā esošo rezerves daļu vērtību.
$partsValue = (float)$db->query(
    "SELECT COALESCE(SUM(quantity * price), 0) FROM parts"
)->fetchColumn();

// Aprēķinām visu remonta pieteikumu rezerves daļu izmaksas.
$totalRepairCosts = (float)$db->query(
    "SELECT COALESCE(SUM(estimated_cost), 0) FROM repair_requests"
)->fetchColumn();

// Iegūstam pieteikumu skaitu pa statusiem.
$sql = "SELECT status, COUNT(*) AS total
        FROM repair_requests
        GROUP BY status
        ORDER BY status";

$stmt = $db->query($sql);
$repairStatuses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Iegūstam pēdējos piecus remonta pieteikumus.
$sql = "SELECT
            repair_requests.id,
            repair_requests.problem_description,
            repair_requests.status,
            repair_requests.estimated_cost,
            repair_requests.created_at,
            devices.manufacturer,
            devices.model,
            users.name AS customer_name
        FROM repair_requests
        LEFT JOIN devices
            ON repair_requests.device_id = devices.id
        LEFT JOIN customers
            ON devices.customer_id = customers.id
        LEFT JOIN users
            ON customers.user_id = users.id
        ORDER BY repair_requests.id DESC
        LIMIT 5";

$stmt = $db->query($sql);
$recentRepairs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php require __DIR__ . '/../includes/header.php'; ?>

<main class="container stats-lapa">

    <div class="stats-virsraksts">

        <div>
            <p class="stats-mazais">PC REMONTA CENTRS</p>

            <h1>Sistēmas statistika</h1>

            <p>
                Šeit redzams datoru remonta sistēmas kopējais pārskats.
            </p>
        </div>

        <a href="../dashboard.php" class="stats-atpakal">
            ← Vadības panelis
        </a>

    </div>

    <section class="stats-sadala">

        <div class="stats-sadala-virsraksts">
            <h2>Galvenie rādītāji</h2>

            <p>
                Sistēmā reģistrētie klienti, ierīces un remonta darbi.
            </p>
        </div>

        <div class="stats-kartites">

            <div class="stats-kartite">
                <div class="stats-ikona">👥</div>
                <h3>Klientu skaits</h3>
                <p class="stats-vertiba"><?= $totalCustomers ?></p>
            </div>

            <div class="stats-kartite">
                <div class="stats-ikona">💻</div>
                <h3>Ierīču skaits</h3>
                <p class="stats-vertiba"><?= $totalDevices ?></p>
            </div>

            <div class="stats-kartite">
                <div class="stats-ikona">📋</div>
                <h3>Remonta pieteikumi</h3>
                <p class="stats-vertiba"><?= $totalRepairs ?></p>
            </div>

            <div class="stats-kartite">
                <div class="stats-ikona">🔧</div>
                <h3>Remonta darbi</h3>
                <p class="stats-vertiba"><?= $totalActions ?></p>
            </div>

            <div class="stats-kartite">
                <div class="stats-ikona">📦</div>
                <h3>Rezerves daļas noliktavā</h3>
                <p class="stats-vertiba"><?= $totalParts ?></p>
                <span class="stats-piezime">Kopējais daudzums gabalos</span>
            </div>

        </div>

    </section>

    <section class="stats-sadala">

        <div class="stats-sadala-virsraksts">
            <h2>Izmaksu pārskats</h2>

            <p>
                Noliktavas rezerves daļu vērtība un remontu izmaksas.
            </p>
        </div>

        <div class="stats-izmaksu-kartites">

            <div class="stats-izmaksu-kartite">
                <div class="stats-ikona">🏷️</div>

                <h3>Noliktavas rezerves daļu vērtība</h3>

                <p class="stats-nauda">
                    <?= number_format($partsValue, 2, ',', ' ') ?> EUR
                </p>
            </div>

            <div class="stats-izmaksu-kartite">
                <div class="stats-ikona">💶</div>

                <h3>Remontu rezerves daļu izmaksas</h3>

                <p class="stats-nauda">
                    <?= number_format($totalRepairCosts, 2, ',', ' ') ?> EUR
                </p>
            </div>

        </div>

    </section>

    <section class="stats-saraksts">

        <div class="stats-saraksta-virsraksts">
            <h2>Remonta pieteikumi pa statusiem</h2>

            <p>
                Pieteikumu sadalījums pēc to pašreizējā statusa.
            </p>
        </div>

        <?php if (count($repairStatuses) > 0): ?>

            <div class="stats-tabulas-rulle">

                <table class="stats-tabula">

                    <thead>
                        <tr>
                            <th>Statuss</th>
                            <th>Pieteikumu skaits</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($repairStatuses as $status): ?>

                            <tr>
                                <td>
                                    <span class="stats-statuss">
                                        <?= htmlspecialchars($status['status']) ?>
                                    </span>
                                </td>

                                <td class="stats-skaits">
                                    <?= (int)$status['total'] ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <p class="stats-tukss">
                Remonta pieteikumu vēl nav.
            </p>

        <?php endif; ?>

    </section>

    <section class="stats-saraksts">

        <div class="stats-saraksta-virsraksts">
            <h2>Pēdējie remonta pieteikumi</h2>

            <p>
                Pēdējie pieci sistēmā reģistrētie remonta pieteikumi.
            </p>
        </div>

        <?php if (count($recentRepairs) > 0): ?>

            <div class="stats-tabulas-rulle">

                <table class="stats-tabula stats-remontu-tabula">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Klients</th>
                            <th>Ierīce</th>
                            <th>Problēma</th>
                            <th>Statuss</th>
                            <th>Izmaksas (EUR)</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($recentRepairs as $repair): ?>

                            <tr>
                                <td>
                                    #<?= (int)$repair['id'] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $repair['customer_name'] ?? 'Nav norādīts'
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        trim(
                                            ($repair['manufacturer'] ?? '') . ' ' .
                                            ($repair['model'] ?? '')
                                        ) ?: 'Nav norādīts'
                                    ) ?>
                                </td>

                                <td class="stats-problema">
                                    <?= htmlspecialchars($repair['problem_description']) ?>
                                </td>

                                <td>
                                    <span class="stats-statuss">
                                        <?= htmlspecialchars($repair['status']) ?>
                                    </span>
                                </td>

                                <td class="stats-naudas-lauks">
                                    <?= number_format(
                                        (float)$repair['estimated_cost'],
                                        2,
                                        ',',
                                        ' '
                                    ) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <p class="stats-tukss">
                Remonta pieteikumu vēl nav.
            </p>

        <?php endif; ?>

    </section>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
