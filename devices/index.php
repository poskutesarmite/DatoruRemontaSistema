<?php
session_start();

// Parbaudam, vai lietotajs ir piesledzies
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Iericu parvaldit drikst tikai administrators
if (($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: ../dashboard.php");
    exit;
}

// Piesledzamies datubazei
require __DIR__ . '/../config/database.php';

// Iegustam klientu sarakstu
$sql = "SELECT customers.id, users.name
        FROM customers
        INNER JOIN users ON customers.user_id = users.id
        ORDER BY users.name ASC";

$stmt = $db->query($sql);
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Pievienojam jaunu ierici
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $customerId = (int)($_POST["customer_id"] ?? 0);
    $manufacturer = trim($_POST["manufacturer"] ?? "");
    $model = trim($_POST["model"] ?? "");
    $serialNumber = trim($_POST["serial_number"] ?? "");
    $deviceType = trim($_POST["device_type"] ?? "");

    if ($customerId <= 0) {
        $errors[] = "Izvelies klientu!";
    }

    if ($manufacturer === "") {
        $errors[] = "Ievadi razotaju!";
    }

    if ($model === "") {
        $errors[] = "Ievadi ierices modeli!";
    }

    if ($deviceType === "") {
        $errors[] = "Izvelies ierices veidu!";
    }

    // Parbaudam, vai klients eksiste
    $check = $db->prepare("SELECT id FROM customers WHERE id = ?");
    $check->execute([$customerId]);

    if (!$check->fetch()) {
        $errors[] = "Izveletais klients nav atrasts!";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO devices
                (customer_id, manufacturer, model, serial_number, device_type)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            $customerId,
            $manufacturer,
            $model,
            $serialNumber,
            $deviceType
        ]);

        $success = "Ierice veiksmigi pievienota!";
    }
}

// Iegustam visas registretas ierices
$sql = "SELECT
            devices.id,
            users.name AS customer_name,
            devices.manufacturer,
            devices.model,
            devices.serial_number,
            devices.device_type
        FROM devices
        INNER JOIN customers ON devices.customer_id = customers.id
        INNER JOIN users ON customers.user_id = users.id
        ORDER BY devices.id DESC";

$stmt = $db->query($sql);
$devices = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Iericu uzskaite";
?>

<?php require __DIR__ . '/../includes/header.php'; ?>

<main class="container devices-lapa">

    <div class="devices-virsraksts">
        <div>
            <p class="devices-mazais">PC REMONTA CENTRS</p>
            <h1>Iericu uzskaite</h1>
            <p>Pievieno un parvaldi klientu datorus un citas ierices.</p>
        </div>

        <a href="../dashboard.php" class="devices-atpakal">
            Vadibas panelis
        </a>
    </div>

    <section class="devices-form-kartite">

        <h2>Pievienot jaunu ierici</h2>

        <p class="devices-apraksts">
            Aizpildi ierices informaciju un izvelies tas ipasnieku.
        </p>

        <?php foreach ($errors as $error): ?>
            <div class="devices-kluda">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endforeach; ?>

        <?php if ($success !== ""): ?>
            <div class="devices-veiksmigs">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="devices-forma">

            <div class="devices-lauks">
                <label for="customer_id">Klients</label>

                <select name="customer_id" id="customer_id" required>
                    <option value="">Izvelies klientu</option>

                    <?php foreach ($customers as $customer): ?>
                        <option value="<?= (int)$customer['id'] ?>">
                            <?= htmlspecialchars($customer['name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="devices-formas-grid">

                <div class="devices-lauks">
                    <label for="manufacturer">Razotajs</label>
                    <input type="text" name="manufacturer" id="manufacturer"
                           placeholder="Piemeram, Lenovo" required>
                </div>

                <div class="devices-lauks">
                    <label for="model">Modelis</label>
                    <input type="text" name="model" id="model"
                           placeholder="Piemeram, ThinkPad T480" required>
                </div>

                <div class="devices-lauks">
                    <label for="serial_number">Serijas numurs</label>
                    <input type="text" name="serial_number" id="serial_number"
                           placeholder="Ievadi serijas numuru">
                </div>

                <div class="devices-lauks">
                    <label for="device_type">Ierices veids</label>

                    <select name="device_type" id="device_type" required>
                        <option value="">Izvelies veidu</option>
                        <option value="Stacionārais dators">Stacionarais dators</option>
                        <option value="Portatīvais dators">Portativais dators</option>
                        <option value="Planšetdators">Planšetdators</option>
                        <option value="Printeris">Printeris</option>
                        <option value="Cits">Cits</option>
                    </select>
                </div>

            </div>

            <button type="submit" class="devices-poga">
                Pievienot ierici
            </button>

        </form>

    </section>

    <section class="devices-saraksts">

        <div class="devices-saraksts-virsraksts">
            <div>
                <h2>Registretas ierices</h2>
                <p>Visu sistema registreto iericu saraksts.</p>
            </div>

            <div class="devices-skaits">
                Ierices: <?= count($devices) ?>
            </div>
        </div>

        <?php if (count($devices) > 0): ?>

            <div class="devices-tabulas-rulle">
                <table class="devices-tabula">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Klients</th>
                            <th>Razotajs</th>
                            <th>Modelis</th>
                            <th>Serijas numurs</th>
                            <th>Ierices veids</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($devices as $device): ?>
                            <tr>
                                <td>#<?= (int)$device['id'] ?></td>

                                <td class="devices-klienta-vards">
                                    <?= htmlspecialchars($device['customer_name']) ?>
                                </td>

                                <td><?= htmlspecialchars($device['manufacturer']) ?></td>
                                <td><?= htmlspecialchars($device['model']) ?></td>

                                <td>
                                    <?= htmlspecialchars($device['serial_number'] ?? '') ?: 'Nav noradits' ?>
                                </td>

                                <td>
                                    <span class="devices-veids">
                                        <?= htmlspecialchars($device['device_type']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php else: ?>

            <p class="devices-tukss">
                Pagaidam nav registretu iericu.
            </p>

        <?php endif; ?>

    </section>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>