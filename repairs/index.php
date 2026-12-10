
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

$errors = [];
$success = "";

$allowedStatuses = [
    "Jauns",
    "Diagnostikā",
    "Remontā",
    "Pabeigts",
    "Izsniegts klientam"
];

// Iegūstam klientu ierīces
$sql = "SELECT
            devices.id,
            users.name AS customer_name,
            devices.manufacturer,
            devices.model
        FROM devices
        INNER JOIN customers ON devices.customer_id = customers.id
        INNER JOIN users ON customers.user_id = users.id
        ORDER BY users.name ASC";

$stmt = $db->query($sql);
$devices = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Pievienojam jaunu remonta pieteikumu
if ($_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["problem_description"])) {

    $deviceId = (int)($_POST["device_id"] ?? 0);
    $problem = trim($_POST["problem_description"] ?? "");

    if ($deviceId <= 0) {
        $errors[] = "Izvēlies ierīci!";
    }

    if ($problem === "") {
        $errors[] = "Apraksti ierīces problēmu!";
    }

    $check = $db->prepare("SELECT id FROM devices WHERE id = ?");
    $check->execute([$deviceId]);

    if (!$check->fetch()) {
        $errors[] = "Izvēlētā ierīce nav atrasta!";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO repair_requests
                (device_id, problem_description, status)
                VALUES (?, ?, 'Jauns')";

        $stmt = $db->prepare($sql);
        $stmt->execute([$deviceId, $problem]);

        $success = "Remonta pieteikums veiksmīgi pievienots!";
    }
}

// Iegūstam visus remonta pieteikumus
$sql = "SELECT
            repair_requests.id,
            users.name AS customer_name,
            devices.manufacturer,
            devices.model,
            repair_requests.problem_description,
            repair_requests.status,
            repair_requests.created_at
        FROM repair_requests
        INNER JOIN devices ON repair_requests.device_id = devices.id
        INNER JOIN customers ON devices.customer_id = customers.id
        INNER JOIN users ON customers.user_id = users.id
        ORDER BY repair_requests.id DESC";

$stmt = $db->query($sql);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Remonta pieteikumi";
?>

<?php require __DIR__ . '/../includes/header.php'; ?>

<main class="container">

    <h2>Datoru remonta pieteikumi</h2>

    <h3>Izveidot jaunu pieteikumu</h3>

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
            <label>Izvēlies ierīci:</label><br>

            <select name="device_id" required>
                <option value="">Izvēlies ierīci</option>

                <?php foreach ($devices as $device): ?>
                    <option value="<?= (int)$device['id'] ?>">
                        <?= htmlspecialchars(
                            $device['customer_name'] . " - " .
                            $device['manufacturer'] . " " .
                            $device['model']
                        ) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label>Problēmas apraksts:</label><br>

            <textarea
                name="problem_description"
                rows="5"
                cols="40"
                required
            ></textarea>
        </p>

        <button type="submit">Reģistrēt pieteikumu</button>

    </form>

    <hr>

    <h3>Reģistrētie remonta pieteikumi</h3>

    <?php if (count($requests) > 0): ?>

        <table border="1" cellpadding="8" cellspacing="0" width="100%">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Klients</th>
                    <th>Ierīce</th>
                    <th>Problēma</th>
                    <th>Statuss</th>
                    <th>Datums</th>
                    <th>Mainīt statusu</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($requests as $request): ?>

                    <tr>
                        <td><?= (int)$request['id'] ?></td>

                        <td>
                            <?= htmlspecialchars($request['customer_name']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $request['manufacturer'] . " " .
                                $request['model']
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($request['problem_description']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($request['status']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($request['created_at']) ?>
                        </td>

                        <td>
                            <form method="POST" action="statuss.php">

                                <input
                                    type="hidden"
                                    name="request_id"
                                    value="<?= (int)$request['id'] ?>"
                                >

                                <select name="status" required>
                                    <?php foreach ($allowedStatuses as $status): ?>
                                        <option
                                            value="<?= htmlspecialchars($status) ?>"
                                            <?= $request['status'] === $status ? 'selected' : '' ?>
                                        >
                                            <?= htmlspecialchars($status) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <button type="submit">Saglabāt</button>

                            </form>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>

    <?php else: ?>

        <p>Pagaidām nav reģistrētu remonta pieteikumu.</p>

    <?php endif; ?>

    <p>
        <a href="../dashboard.php">Atgriezties vadības panelī</a>
    </p>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>