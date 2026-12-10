<?php
session_start();

// Pārbaudām, vai lietotājs ir pieslēdzies
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Pieslēdzamies datubāzei
require __DIR__ . '/../config/database.php';

// Iegūstam klientu sarakstu ierīces pievienošanai
$sql = "SELECT customers.id, users.name
        FROM customers
        INNER JOIN users ON customers.user_id = users.id
        ORDER BY users.name ASC";

$stmt = $db->query($sql);
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Pievienojam jaunu ierīci
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $customerId = (int)($_POST["customer_id"] ?? 0);
    $manufacturer = trim($_POST["manufacturer"] ?? "");
    $model = trim($_POST["model"] ?? "");
    $serialNumber = trim($_POST["serial_number"] ?? "");
    $deviceType = trim($_POST["device_type"] ?? "");

    if ($customerId <= 0) {
        $errors[] = "Izvēlies klientu!";
    }

    if ($manufacturer === "") {
        $errors[] = "Ievadi ražotāju!";
    }

    if ($model === "") {
        $errors[] = "Ievadi ierīces modeli!";
    }

    if ($deviceType === "") {
        $errors[] = "Izvēlies ierīces veidu!";
    }

    // Pārbaudām, vai izvēlētais klients eksistē
    $check = $db->prepare("SELECT id FROM customers WHERE id = ?");
    $check->execute([$customerId]);

    if (!$check->fetch()) {
        $errors[] = "Izvēlētais klients nav atrasts!";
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

        $success = "Ierīce veiksmīgi pievienota!";
    }
}

// Iegūstam visas reģistrētās ierīces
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

$pageTitle = "Ierīču uzskaite";
?>

<?php require __DIR__ . '/../includes/header.php'; ?>

<main class="container">
    <h2>Ierīču uzskaite</h2>

    <h3>Pievienot jaunu ierīci</h3>

    <?php foreach ($errors as $error): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endforeach; ?>

    <?php if ($success !== ""): ?>
        <p style="color: green;">
            <?= htmlspecialchars($success) ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <p>
            <label>Klients:</label><br>
            <select name="customer_id" required>
                <option value="">Izvēlies klientu</option>

                <?php foreach ($customers as $customer): ?>
                    <option value="<?= (int)$customer['id'] ?>">
                        <?= htmlspecialchars($customer['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label>Ražotājs:</label><br>
            <input type="text" name="manufacturer" required>
        </p>

        <p>
            <label>Modelis:</label><br>
            <input type="text" name="model" required>
        </p>

        <p>
            <label>Sērijas numurs:</label><br>
            <input type="text" name="serial_number">
        </p>

        <p>
            <label>Ierīces veids:</label><br>
            <select name="device_type" required>
                <option value="">Izvēlies veidu</option>
                <option value="Stacionārais dators">Stacionārais dators</option>
                <option value="Portatīvais dators">Portatīvais dators</option>
                <option value="Planšetdators">Planšetdators</option>
                <option value="Printeris">Printeris</option>
                <option value="Cits">Cits</option>
            </select>
        </p>

        <button type="submit">Pievienot ierīci</button>
    </form>

    <hr>

    <h3>Reģistrētās ierīces</h3>

    <?php if (count($devices) > 0): ?>
        <table border="1" cellpadding="8" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Klients</th>
                    <th>Ražotājs</th>
                    <th>Modelis</th>
                    <th>Sērijas numurs</th>
                    <th>Ierīces veids</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($devices as $device): ?>
                    <tr>
                        <td><?= (int)$device['id'] ?></td>
                        <td><?= htmlspecialchars($device['customer_name']) ?></td>
                        <td><?= htmlspecialchars($device['manufacturer']) ?></td>
                        <td><?= htmlspecialchars($device['model']) ?></td>
                        <td><?= htmlspecialchars($device['serial_number'] ?? '') ?></td>
                        <td><?= htmlspecialchars($device['device_type']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Pagaidām nav reģistrētu ierīču.</p>
    <?php endif; ?>

    <p>
        <a href="../dashboard.php">Atgriezties vadības panelī</a>
    </p>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>