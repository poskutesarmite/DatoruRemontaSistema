
<?php
session_start();

// Parbaudam, vai lietotajs ir piesledzies
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Rezerves dalas parvaldit drikst tikai administrators
if (($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: ../dashboard.php");
    exit;
}

// Piesledzamies datubazei
require __DIR__ . '/../config/database.php';

$errors = [];
$success = "";

// Pievienojam jaunu rezerves dalu
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? "");
    $description = trim($_POST['description'] ?? "");

    $quantity = filter_var(
        $_POST['quantity'] ?? null,
        FILTER_VALIDATE_INT
    );

    $price = filter_var(
        $_POST['price'] ?? null,
        FILTER_VALIDATE_FLOAT
    );

    if ($name === "") {
        $errors[] = "Ievadi rezerves dalas nosaukumu!";
    }

    if ($quantity === false || $quantity === null || $quantity < 0) {
        $errors[] = "Daudzumam jabut veselam skaitlim, kas nav mazaks par 0!";
    }

    if ($price === false || $price === null || $price < 0) {
        $errors[] = "Cena nedrikst but negativa!";
    }

    if (empty($errors)) {

        $sql = "INSERT INTO parts
                (name, description, quantity, price)
                VALUES (?, ?, ?, ?)";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            $name,
            $description,
            $quantity,
            $price
        ]);

        $success = "Rezerves dala veiksmigi pievienota!";
    }
}

// Iegustam visas rezerves dalas
$sql = "SELECT id, name, description, quantity, price
        FROM parts
        ORDER BY name ASC";

$stmt = $db->query($sql);
$parts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Rezerves dalu uzskaite";
?>

<?php require __DIR__ . '/../includes/header.php'; ?>

<main class="container stock-lapa">

    <div class="stock-virsraksts">
        <div>
            <p class="stock-mazais">PC REMONTA CENTRS</p>

            <h1>Rezerves dalu noliktava</h1>

            <p>
                Parvaldi rezerves dalu krajumu, daudzumu un cenas.
            </p>
        </div>

        <a href="../dashboard.php" class="stock-atpakal">
            Vadibas panelis
        </a>
    </div>

    <section class="stock-form-kartite">

        <h2>Pievienot jaunu rezerves dalu</h2>

        <p class="stock-apraksts">
            Ievadi rezerves dalas informaciju, aprakstu, daudzumu un cenu.
        </p>

        <?php foreach ($errors as $error): ?>
            <div class="stock-kluda">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endforeach; ?>

        <?php if ($success !== ""): ?>
            <div class="stock-veiksmigs">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="stock-forma">

            <div class="stock-lauks">
                <label for="name">Rezerves dalas nosaukums</label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    placeholder="Piemeram, SSD disks"
                    required
                >
            </div>

            <div class="stock-lauks">
                <label for="description">Apraksts</label>

                <textarea
                    name="description"
                    id="description"
                    rows="3"
                    placeholder="Papildu informacija par rezerves dalu"
                ></textarea>
            </div>

            <div class="stock-formas-grid">

                <div class="stock-lauks">
                    <label for="quantity">Daudzums noliktava</label>

                    <input
                        type="number"
                        name="quantity"
                        id="quantity"
                        min="0"
                        placeholder="Piemeram, 10"
                        required
                    >
                </div>

                <div class="stock-lauks">
                    <label for="price">Vienas vienibas cena (EUR)</label>

                    <input
                        type="number"
                        name="price"
                        id="price"
                        min="0"
                        step="0.01"
                        placeholder="Piemeram, 45.00"
                        required
                    >
                </div>

            </div>

            <button type="submit" class="stock-poga">
                Pievienot rezerves dalu
            </button>

        </form>

    </section>

    <section class="stock-saraksts">

        <div class="stock-saraksts-virsraksts">
            <div>
                <h2>Rezerves dalas noliktava</h2>

                <p>
                    Visu registreto rezerves dalu saraksts.
                </p>
            </div>

            <div class="stock-skaits">
                Rezerves dalas: <?= count($parts) ?>
            </div>
        </div>

        <?php if (count($parts) > 0): ?>

            <div class="stock-tabulas-rulle">

                <table class="stock-tabula">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nosaukums</th>
                            <th>Apraksts</th>
                            <th>Daudzums</th>
                            <th>Cena (EUR)</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($parts as $part): ?>

                            <tr>
                                <td>
                                    #<?= (int)$part['id'] ?>
                                </td>

                                <td class="stock-nosaukums">
                                    <?= htmlspecialchars($part['name']) ?>
                                </td>

                                <td class="stock-apraksta-teksts">
                                    <?= htmlspecialchars($part['description'] ?? '') ?>
                                </td>

                                <td>
                                    <span class="stock-daudzums">
                                        <?= (int)$part['quantity'] ?> gab.
                                    </span>
                                </td>

                                <td class="stock-cena">
                                    <?= number_format(
                                        (float)$part['price'],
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

            <p class="stock-tukss">
                Noliktava vel nav registreta neviena rezerves dala.
            </p>

        <?php endif; ?>

    </section>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>