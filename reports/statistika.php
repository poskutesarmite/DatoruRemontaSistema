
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

<style>
.statistika-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 15px;
    margin: 25px 0;
}

.statistika-kartite {
    background-color: #eaf0f7;
    border-radius: 8px;
    padding: 20px;
}

.statistika-kartite h3 {
    margin-top: 0;
    font-size: 16px;
}

.statistika-kartite p {
    font-size: 26px;
    font-weight: bold;
    margin-bottom: 0;
    color: #1e3a5f;
}

.statistika-tabula {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
}

.statistika-tabula th,
.statistika-tabula td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: left;
}

.statistika-tabula th {
    background-color: #1e3a5f;
    color: white;
}

.statistika-tabula tr:nth-child(even) {
    background-color: #f0f2f5;
}
</style>

<main class="container">

    <h1>Sistēmas statistika</h1>

    <p>
        Šeit redzams datoru remonta sistēmas kopējais pārskats.
    </p>

    <h2>Galvenie rādītāji</h2>

    <div class="statistika-grid">

        <div class="statistika-kartite">
            <h3>Klientu skaits</h3>
            <p><?= $totalCustomers ?></p>
        </div>

        <div class="statistika-kartite">
            <h3>Ierīču skaits</h3>
            <p><?= $totalDevices ?></p>
        </div>

        <div class="statistika-kartite">
            <h3>Remonta pieteikumi</h3>
            <p><?= $totalRepairs ?></p>
        </div>

        <div class="statistika-kartite">
            <h3>Remonta darbi</h3>
            <p><?= $totalActions ?></p>
        </div>

        <div class="statistika-kartite">
            <h3>Rezerves daļas noliktavā</h3>
            <p><?= $totalParts ?></p>
        </div>

    </div>

    <h2>Izmaksu pārskats</h2>

    <div class="statistika-grid">

        <div class="statistika-kartite">
            <h3>Noliktavas rezerves daļu vērtība</h3>
            <p>
                <?= number_format($partsValue, 2, ',', ' ') ?> EUR
            </p>
        </div>

        <div class="statistika-kartite">
            <h3>Remontu rezerves daļu izmaksas</h3>
            <p>
                <?= number_format($totalRepairCosts, 2, ',', ' ') ?> EUR
            </p>
        </div>

    </div>

    <hr>

    <h2>Remonta pieteikumi pa statusiem</h2>

    <?php if (count($repairStatuses) > 0): ?>

        <table class="statistika-tabula">

            <tr>
                <th>Statuss</th>
                <th>Pieteikumu skaits</th>
            </tr>

            <?php foreach ($repairStatuses as $status): ?>

                <tr>
                    <td>
                        <?= htmlspecialchars($status['status']) ?>
                    </td>

                    <td>
                        <?= (int)$status['total'] ?>
                    </td>
                </tr>

            <?php endforeach; ?>

        </table>

    <?php else: ?>

        <p>Remonta pieteikumu vēl nav.</p>

    <?php endif; ?>

    <hr>

    <h2>Pēdējie remonta pieteikumi</h2>

    <?php if (count($recentRepairs) > 0): ?>

        <table class="statistika-tabula">

            <tr>
                <th>ID</th>
                <th>Klients</th>
                <th>Ierīce</th>
                <th>Problēma</th>
                <th>Statuss</th>
                <th>Izmaksas (EUR)</th>
            </tr>

            <?php foreach ($recentRepairs as $repair): ?>

                <tr>
                    <td>
                        <?= (int)$repair['id'] ?>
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

                    <td>
                        <?= htmlspecialchars($repair['problem_description']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($repair['status']) ?>
                    </td>

                    <td>
                        <?= number_format(
                            (float)$repair['estimated_cost'],
                            2,
                            ',',
                            ' '
                        ) ?>
                    </td>
                </tr>

            <?php endforeach; ?>

        </table>

    <?php else: ?>

        <p>Remonta pieteikumu vēl nav.</p>

    <?php endif; ?>

    <p>
        <a href="../dashboard.php">Atgriezties vadības panelī</a>
    </p>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>