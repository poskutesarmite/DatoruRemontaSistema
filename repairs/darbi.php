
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

<main class="container repair-lapa">

    <div class="repair-virsraksts">
        <div>
            <p class="repair-mazais">PC REMONTA CENTRS</p>

            <h1>Remonta darbu uzskaite</h1>

            <p>
                Reģistrē paveiktos remonta darbus un pārskati to vēsturi.
            </p>
        </div>

        <a href="../dashboard.php" class="repair-atpakal">
            ← Vadības panelis
        </a>
    </div>

    <section class="repair-form-kartite">

        <h2>Pievienot paveikto darbu</h2>

        <p class="repair-apraksts">
            Izvēlies remonta pieteikumu un apraksti paveikto darbu.
        </p>

        <?php foreach ($errors as $error): ?>
            <div class="repair-kluda">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endforeach; ?>

        <?php if ($success !== ""): ?>
            <div class="repair-veiksmigs">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="repair-forma">

            <div class="repair-lauks">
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

            <div class="repair-lauks">
                <label for="description">Paveiktā darba apraksts</label>

                <textarea
                    name="description"
                    id="description"
                    rows="5"
                    placeholder="Apraksti, kādi remonta darbi tika veikti..."
                    required
                ></textarea>
            </div>

            <button type="submit" class="repair-poga">
                + Pievienot remonta darbu
            </button>

        </form>

    </section>

    <section class="repair-saraksts">

        <div class="repair-saraksts-virsraksts">
            <div>
                <h2>Reģistrētie remonta darbi</h2>

                <p>
                    Sistēmā saglabāto remonta darbu saraksts.
                </p>
            </div>

            <div class="repair-skaits">
                Remonta darbi: <?= count($actions) ?>
            </div>
        </div>

        <?php if (count($actions) > 0): ?>

            <div class="repair-tabulas-rulle">

                <table class="repair-tabula">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pieteikums</th>
                            <th>Darba apraksts</th>
                            <th>Meistars</th>
                            <th>Datums</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($actions as $action): ?>

                            <tr>
                                <td>
                                    #<?= (int)$action['id'] ?>
                                </td>

                                <td>
                                    #<?= (int)$action['request_id'] ?>
                                </td>

                                <td class="repair-problema">
                                    <?= htmlspecialchars($action['description']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $action['technician_name'] ?? 'Nav norādīts'
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        (string)($action['work_date'] ?? '')
                                    ) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <p class="repair-tukss">
                Remonta darbi vēl nav reģistrēti.
            </p>

        <?php endif; ?>

    </section>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
