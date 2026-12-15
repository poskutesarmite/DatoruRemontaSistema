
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

<main class="container parts-lapa">

    <div class="parts-virsraksts">
        <div>
            <p class="parts-mazais">PC REMONTA CENTRS</p>

            <h1>Rezerves daļu uzskaite</h1>

            <p>
                Piesaisti rezerves daļas remonta pieteikumiem
                un pārskati remonta izmaksas.
            </p>
        </div>

        <a href="../dashboard.php" class="parts-atpakal">
            ← Vadības panelis
        </a>
    </div>

    <section class="parts-form-kartite">

        <h2>Pievienot rezerves daļu remontam</h2>

        <p class="parts-apraksts">
            Izvēlies remonta pieteikumu, rezerves daļu un nepieciešamo daudzumu.
        </p>

        <?php foreach ($errors as $error): ?>
            <div class="parts-kluda">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endforeach; ?>

        <?php if ($success !== ""): ?>
            <div class="parts-veiksmigs">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="dalas.php" class="parts-forma">

            <div class="parts-lauks">
                <label for="request_id">Remonta pieteikums</label>

                <select name="request_id" id="request_id" required>
                    <option value="">Izvēlies pieteikumu</option>

                    <?php foreach ($requests as $request): ?>
                        <option value="<?= (int)$request['id'] ?>">
                            <?= (int)$request['id'] ?> -
                            <?= htmlspecialchars($request['problem_description']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="parts-lauks">
                <label for="part_id">Rezerves daļa</label>

                <select name="part_id" id="part_id" required>
                    <option value="">Izvēlies rezerves daļu</option>

                    <?php foreach ($parts as $part): ?>
                        <option value="<?= (int)$part['id'] ?>">
                            <?= htmlspecialchars($part['name']) ?>
                            (Atlikums: <?= (int)$part['quantity'] ?>,
                            Cena: <?= number_format((float)$part['price'], 2, ',', ' ') ?> EUR)
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="parts-lauks">
                <label for="quantity">Izmantotais daudzums</label>

                <input
                    type="number"
                    name="quantity"
                    id="quantity"
                    min="1"
                    placeholder="Ievadi daudzumu"
                    required
                >
            </div>

            <button type="submit" class="parts-poga">
                + Pievienot rezerves daļu remontam
            </button>

        </form>

    </section>

    <section class="parts-saraksts">

        <div class="parts-saraksts-virsraksts">
            <div>
                <h2>Remonta pieteikumu izmaksas</h2>

                <p>
                    Rezerves daļu izmaksas katram remonta pieteikumam.
                </p>
            </div>

            <div class="parts-skaits">
                Pieteikumi: <?= count($repairCosts) ?>
            </div>
        </div>

        <?php if (count($repairCosts) > 0): ?>

            <div class="parts-tabulas-rulle">

                <table class="parts-tabula">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Problēma</th>
                            <th>Statuss</th>
                            <th>Rezerves daļu izmaksas (EUR)</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($repairCosts as $repair): ?>

                            <tr>
                                <td>
                                    #<?= (int)$repair['id'] ?>
                                </td>

                                <td class="parts-problema">
                                    <?= htmlspecialchars($repair['problem_description']) ?>
                                </td>

                                <td>
                                    <span class="parts-statuss">
                                        <?= htmlspecialchars($repair['status']) ?>
                                    </span>
                                </td>

                                <td class="parts-cena">
                                    <?= number_format(
                                        (float)$repair['estimated_cost'],
                                        2,
                                        ',',
                                        ' '
                                    ) ?> EUR
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <p class="parts-tukss">
                Pagaidām nav reģistrētu remonta pieteikumu.
            </p>

        <?php endif; ?>

    </section>

    <section class="parts-saraksts">

        <div class="parts-saraksts-virsraksts">
            <div>
                <h2>Izmantotās rezerves daļas</h2>

                <p>
                    Pārskats par remontiem piesaistītajām rezerves daļām.
                </p>
            </div>

            <div class="parts-skaits">
                Ieraksti: <?= count($usedParts) ?>
            </div>
        </div>

        <?php if (count($usedParts) > 0): ?>

            <div class="parts-tabulas-rulle">

                <table class="parts-tabula">

                    <thead>
                        <tr>
                            <th>Pieteikums</th>
                            <th>Rezerves daļa</th>
                            <th>Daudzums</th>
                            <th>Vienības cena (EUR)</th>
                            <th>Kopā (EUR)</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($usedParts as $used): ?>

                            <tr>
                                <td>
                                    #<?= (int)$used['request_id'] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($used['name']) ?>
                                </td>

                                <td>
                                    <?= (int)$used['quantity'] ?>
                                </td>

                                <td>
                                    <?= number_format(
                                        (float)$used['price'],
                                        2,
                                        ',',
                                        ' '
                                    ) ?> EUR
                                </td>

                                <td class="parts-cena">
                                    <?= number_format(
                                        (float)$used['total'],
                                        2,
                                        ',',
                                        ' '
                                    ) ?> EUR
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <p class="parts-tukss">
                Remonta pieteikumiem vēl nav pievienotas rezerves daļas.
            </p>

        <?php endif; ?>

    </section>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
