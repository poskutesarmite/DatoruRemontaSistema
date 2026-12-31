
<?php
session_start();

// Parbaudam, vai lietotajs ir piesledzies
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Klientu sarakstu drikst apskatit tikai administrators
if (($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: ../dashboard.php");
    exit;
}

// Piesledzamies datubazei
require __DIR__ . '/../config/database.php';

// Iegustam klientu sarakstu
$sql = "SELECT
            customers.id,
            users.name,
            users.email,
            customers.phone,
            customers.address
        FROM customers
        INNER JOIN users ON customers.user_id = users.id
        ORDER BY customers.id ASC";

$stmt = $db->query($sql);
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = "Klientu uzskaite";
?>

<?php require __DIR__ . '/../includes/header.php'; ?>

<main class="container customers-lapa">

    <div class="customers-virsraksts">
        <div>
            <p class="customers-mazais">PC REMONTA CENTRS</p>
            <h1>Klientu uzskaite</h1>
            <p>Registreto klientu saraksts un kontaktinformacija.</p>
        </div>

        <a href="../dashboard.php" class="customers-atpakal">
            Atpakal uz vadibas paneli
        </a>
    </div>

    <section class="customers-saraksts">

        <div class="customers-saraksts-virsraksts">
            <div>
                <h2>Registretie klienti</h2>
                <p>Visi sistema registretie klienti.</p>
            </div>

            <div class="customers-skaits">
                Klienti: <?= count($customers) ?>
            </div>
        </div>

        <?php if (count($customers) > 0): ?>

            <div class="customers-tabulas-rulle">

                <table class="customers-tabula">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Vards un uzvards</th>
                            <th>E-pasts</th>
                            <th>Talrunis</th>
                            <th>Adrese</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($customers as $customer): ?>

                            <tr>
                                <td>
                                    #<?= htmlspecialchars((string)$customer['id']) ?>
                                </td>

                                <td class="customers-vards">
                                    <?= htmlspecialchars($customer['name']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($customer['email']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($customer['phone'] ?? '') ?: 'Nav noradits' ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($customer['address'] ?? '') ?: 'Nav noradita' ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <p class="customers-tukss">
                Klientu saraksts pagaidam ir tukss.
            </p>

        <?php endif; ?>

    </section>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>