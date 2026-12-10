
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require __DIR__ . '/../config/database.php';

$errors = [];
$success = "";

// Pievienojam jaunu rezerves daļu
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
        $errors[] = "Ievadi rezerves daļas nosaukumu!";
    }

    if ($quantity === false || $quantity < 0) {
        $errors[] = "Daudzumam jābūt veselam skaitlim, kas nav mazāks par 0!";
    }

    if ($price === false || $price < 0) {
        $errors[] = "Cena nedrīkst būt negatīva!";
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

        $success = "Rezerves daļa veiksmīgi pievienota!";
    }
}

// Iegūstam visas rezerves daļas
$sql = "SELECT id, name, description, quantity, price
        FROM parts
        ORDER BY name ASC";

$stmt = $db->query($sql);
$parts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Rezerves daļu uzskaite";
?>

<?php require __DIR__ . '/../includes/header.php'; ?>

<main class="container">

    <h2>Rezerves daļu uzskaite</h2>

    <h3>Pievienot jaunu rezerves daļu</h3>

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
            <label>Rezerves daļas nosaukums:</label><br>
            <input type="text" name="name" required>
        </p>

        <p>
            <label>Apraksts:</label><br>
            <textarea name="description" rows="3"></textarea>
        </p>

        <p>
            <label>Daudzums noliktavā:</label><br>
            <input type="number" name="quantity" min="0" required>
        </p>

        <p>
            <label>Vienas vienības cena (EUR):</label><br>
            <input type="number" name="price" min="0" step="0.01" required>
        </p>

        <button type="submit">Pievienot rezerves daļu</button>

    </form>

    <hr>

    <h3>Rezerves daļas noliktavā</h3>

    <?php if (count($parts) > 0): ?>

        <table border="1" cellpadding="8" cellspacing="0" width="100%">

            <tr>
                <th>ID</th>
                <th>Nosaukums</th>
                <th>Apraksts</th>
                <th>Daudzums</th>
                <th>Cena (EUR)</th>
            </tr>

            <?php foreach ($parts as $part): ?>

                <tr>
                    <td><?= (int)$part['id'] ?></td>
                    <td><?= htmlspecialchars($part['name']) ?></td>
                    <td><?= htmlspecialchars($part['description'] ?? '') ?></td>
                    <td><?= (int)$part['quantity'] ?></td>
                    <td><?= number_format((float)$part['price'], 2, ',', ' ') ?></td>
                </tr>

            <?php endforeach; ?>

        </table>

    <?php else: ?>

        <p>Noliktavā vēl nav reģistrētu rezerves daļu.</p>

    <?php endif; ?>

    <p>
        <a href="../dashboard.php">Atgriezties vadības panelī</a>
    </p>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>