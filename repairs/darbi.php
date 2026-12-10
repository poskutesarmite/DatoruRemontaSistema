
<?php
session_start();

// Pārbaudām, vai lietotājs ir pieslēdzies
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Pieslēdzamies datubāzei
require __DIR__ . '/../config/database.php';

$errors = [];
$success = "";

// Iegūstam remonta pieteikumus
$sql = "SELECT id, problem_description
        FROM repair_requests
        ORDER BY id DESC";

$stmt = $db->query($sql);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Pievienojam paveikto remonta darbu
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $requestId = (int)($_POST['request_id'] ?? 0);
    $description = trim($_POST['description'] ?? "");

    if ($requestId <= 0) {
        $errors[] = "Izvēlies remonta pieteikumu!";
    }

    if ($description === "") {
        $errors[] = "Ievadi paveiktā darba aprakstu!";
    }

    // Pārbaudām, vai pieteikums eksistē
    $check = $db->prepare(
        "SELECT id FROM repair_requests WHERE id = ?"
    );
    $check->execute([$requestId]);

    if (!$check->fetch()) {
        $errors[] = "Remonta pieteikums nav atrasts!";
    }

    if (empty($errors)) {

        $sql = "INSERT INTO repair_actions
                (request_id, technician_id, description)
                VALUES (?, ?, ?)";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            $requestId,
            $_SESSION['user_id'],
            $description
        ]);

        $success = "Remonta darbs veiksmīgi pievienots!";
    }
}

// Iegūstam visus reģistrētos remonta darbus
$sql = "SELECT
            repair_actions.id,
            repair_actions.request_id,
            repair_actions.description,
            repair_actions.work_date,
            users.name AS technician_name
        FROM repair_actions
        LEFT JOIN users
            ON repair_actions.technician_id = users.id
        ORDER BY repair_actions.id DESC";

$stmt = $db->query($sql);
$actions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Remonta darbu uzskaite";
?>

<?php require __DIR__ . '/../includes/header.php'; ?>

<main class="container">

    <h2>Remonta darbu uzskaite</h2>

    <h3>Pievienot paveikto darbu</h3>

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
            <label>Paveiktā darba apraksts:</label><br>

            <textarea
                name="description"
                rows="5"
                cols="45"
                required
            ></textarea>
        </p>

        <button type="submit">Pievienot remonta darbu</button>

    </form>

    <hr>

    <h3>Reģistrētie remonta darbi</h3>

    <?php if (count($actions) > 0): ?>

        <table border="1" cellpadding="8" cellspacing="0" width="100%">

            <tr>
                <th>ID</th>
                <th>Pieteikums</th>
                <th>Darba apraksts</th>
                <th>Meistars</th>
                <th>Datums</th>
            </tr>

            <?php foreach ($actions as $action): ?>

                <tr>
                    <td><?= (int)$action['id'] ?></td>
                    <td><?= (int)$action['request_id'] ?></td>
                    <td><?= htmlspecialchars($action['description']) ?></td>
                    <td>
                        <?= htmlspecialchars(
                            $action['technician_name'] ?? 'Nav norādīts'
                        ) ?>
                    </td>
                    <td><?= htmlspecialchars($action['work_date']) ?></td>
                </tr>

            <?php endforeach; ?>

        </table>

    <?php else: ?>

        <p>Remonta darbi vēl nav reģistrēti.</p>

    <?php endif; ?>

    <p>
        <a href="../dashboard.php">Atgriezties vadības panelī</a>
    </p>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>