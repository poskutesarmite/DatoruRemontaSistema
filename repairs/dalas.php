
<?php
session_start();

// Pārbaudām, vai lietotājs ir pieslēdzies.
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

$errors = [];

// Saņemam veiksmīgās darbības paziņojumu.
$success = $_SESSION['flash_success'] ?? '';
unset($_SESSION['flash_success']);

// Apstrādājam rezerves daļas pievienošanu.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $requestId = (int)($_POST['request_id'] ?? 0);
    $partId = (int)($_POST['part_id'] ?? 0);

    $quantity = filter_var(
        $_POST['quantity'] ?? null,
        FILTER_VALIDATE_INT
    );

    if ($requestId <= 0) {
        $errors[] = "Izvēlies remonta pieteikumu!";
    }

    if ($partId <= 0) {
        $errors[] = "Izvēlies rezerves daļu!";
    }

    if ($quantity === false || $quantity <= 0) {
        $errors[] = "Daudzumam jābūt veselam skaitlim, lielākam par 0!";
    }

    if (empty($errors)) {

        try {
            $db->beginTransaction();

            // Pārbaudām, vai remonta pieteikums eksistē.
            $stmt = $db->prepare(
                "SELECT id FROM repair_requests WHERE id = ?"
            );
            $stmt->execute([$requestId]);

            if (!$stmt->fetch()) {
                throw new Exception("Remonta pieteikums nav atrasts!");
            }

            // Pārbaudām rezerves daļas atlikumu.
            $stmt = $db->prepare(
                "SELECT quantity, price
                 FROM parts
                 WHERE id = ?"
            );
            $stmt->execute([$partId]);

            $part = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$part) {
                throw new Exception("Rezerves daļa nav atrasta!");
            }

            if ($quantity > (int)$part['quantity']) {
                throw new Exception("Noliktavā nav pietiekama daudzuma!");
            }

            // Samazinām noliktavas atlikumu.
            // Papildu pārbaude pasargā no negatīva atlikuma.
            $sql = "UPDATE parts
                    SET quantity = quantity - ?
                    WHERE id = ? AND quantity >= ?";

            $stmt = $db->prepare($sql);
            $stmt->execute([
                $quantity,
                $partId,
                $quantity
            ]);

            if ($stmt->rowCount() !== 1) {
                throw new Exception("Neizdevās atjaunot rezerves daļas atlikumu!");
            }

            // Pievienojam izmantoto rezerves daļu remontam.
            $sql = "INSERT INTO request_parts
                    (request_id, part_id, quantity)
                    VALUES (?, ?, ?)";

            $stmt = $db->prepare($sql);
            $stmt->execute([
                $requestId,
                $partId,
                $quantity
            ]);

            // Aprēķinām visas remontam izmantotās rezerves daļas.
            $sql = "SELECT COALESCE(
                        SUM(request_parts.quantity * parts.price), 0
                    )
                    FROM request_parts
                    INNER JOIN parts
                        ON request_parts.part_id = parts.id
                    WHERE request_parts.request_id = ?";

            $stmt = $db->prepare($sql);
            $stmt->execute([$requestId]);

            $totalCost = $stmt->fetchColumn();

            // Saglabājam izmaksas remonta pieteikumā.
            $sql = "UPDATE repair_requests
                    SET estimated_cost = ?
                    WHERE id = ?";

            $stmt = $db->prepare($sql);
            $stmt->execute([$totalCost, $requestId]);

            $db->commit();

            // Saglabājam paziņojumu sesijā.
            $_SESSION['flash_success'] =
                "Rezerves daļa veiksmīgi pievienota remontam!";

            // Pārejam uz jaunu lapas ielādi.
            // Pārlādējot lapu, forma vairs netiks nosūtīta atkārtoti.
            header("Location: dalas.php");
            exit;

        } catch (Throwable $e) {

            if ($db->inTransaction()) {
                $db->rollBack();
            }

            $errors[] = $e->getMessage();
        }
    }
}

// Iegūstam remonta pieteikumus.
$sql = "SELECT id, problem_description
        FROM repair_requests
        ORDER BY id DESC";

$stmt = $db->query($sql);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Iegūstam aktuālo rezerves daļu atlikumu.
$sql = "SELECT id, name, quantity, price
        FROM parts
        ORDER BY name ASC";

$stmt = $db->query($sql);
$parts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Iegūstam remonta pieteikumu izmaksas.
$sql = "SELECT
            id,
            problem_description,
            status,
            estimated_cost
        FROM repair_requests
        ORDER BY id DESC";

$stmt = $db->query($sql);
$repairCosts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Iegūstam izmantotās rezerves daļas.
$sql = "SELECT
            request_parts.request_id,
            parts.name,
            request_parts.quantity,
            parts.price,
            request_parts.quantity * parts.price AS total
        FROM request_parts
        INNER JOIN parts
            ON request_parts.part_id = parts.id
        ORDER BY request_parts.request_id DESC";

$stmt = $db->query($sql);
$usedParts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Remonta rezerves daļas";
?>

<?php require __DIR__ . '/../includes/header.php'; ?>

<main class="container">

    <h2>Rezerves daļu piesaiste remontam</h2>

    <h3>Pievienot rezerves daļu pieteikumam</h3>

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

    <form method="POST" action="dalas.php">

        <p>
            <label>Remonta pieteikums:</label><br>

            <select name="request_id" required>
                <option value="">Izvēlies pieteikumu</option>

                <?php foreach ($requests as $request): ?>
                    <option value="<?= (int)$request['id'] ?>">
                        <?= (int)$request['id'] ?> -
                        <?= htmlspecialchars($request['problem_description']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </p>

        <p>
            <label>Rezerves daļa:</label><br>

            <select name="part_id" required>
                <option value="">Izvēlies rezerves daļu</option>

                <?php foreach ($parts as $part): ?>
                    <option value="<?= (int)$part['id'] ?>">
                        <?= htmlspecialchars($part['name']) ?>
                        (Atlikums: <?= (int)$part['quantity'] ?>,
                        Cena: <?= number_format((float)$part['price'], 2, ',', ' ') ?> EUR)
                    </option>
                <?php endforeach; ?>

            </select>
        </p>

        <p>
            <label>Izmantotais daudzums:</label><br>

            <input
                type="number"
                name="quantity"
                min="1"
                required
            >
        </p>

        <button type="submit">
            Pievienot rezerves daļu remontam
        </button>

    </form>

    <hr>

    <h3>Remonta pieteikumu izmaksas</h3>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">

        <tr>
            <th>ID</th>
            <th>Problēma</th>
            <th>Statuss</th>
            <th>Rezerves daļu izmaksas (EUR)</th>
        </tr>

        <?php foreach ($repairCosts as $repair): ?>

            <tr>
                <td><?= (int)$repair['id'] ?></td>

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

    <hr>

    <h3>Izmantotās rezerves daļas</h3>

    <?php if (count($usedParts) > 0): ?>

        <table border="1" cellpadding="8" cellspacing="0" width="100%">

            <tr>
                <th>Pieteikums</th>
                <th>Rezerves daļa</th>
                <th>Daudzums</th>
                <th>Vienības cena (EUR)</th>
                <th>Kopā (EUR)</th>
            </tr>

            <?php foreach ($usedParts as $used): ?>

                <tr>
                    <td><?= (int)$used['request_id'] ?></td>

                    <td>
                        <?= htmlspecialchars($used['name']) ?>
                    </td>

                    <td><?= (int)$used['quantity'] ?></td>

                    <td>
                        <?= number_format(
                            (float)$used['price'],
                            2,
                            ',',
                            ' '
                        ) ?>
                    </td>

                    <td>
                        <?= number_format(
                            (float)$used['total'],
                            2,
                            ',',
                            ' '
                        ) ?>
                    </td>
                </tr>

            <?php endforeach; ?>

        </table>

    <?php else: ?>

        <p>Remonta pieteikumiem vēl nav pievienotas rezerves daļas.</p>

    <?php endif; ?>

    <p>
        <a href="../dashboard.php">Atgriezties vadības panelī</a>
    </p>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>