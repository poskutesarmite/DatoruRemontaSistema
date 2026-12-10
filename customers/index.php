<?php
session_start();

// Parbaudam, vai lietotajs ir piesledzies
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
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

<main>
    <h2>Klientu uzskaite</h2>
    <p>Registrēto klientu saraksts</p>

    <?php if (count($customers) > 0): ?>
        <table border="1" cellpadding="10" cellspacing="0" width="100%">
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
                        <td><?= htmlspecialchars((string)$customer['id']) ?></td>
                        <td><?= htmlspecialchars($customer['name']) ?></td>
                        <td><?= htmlspecialchars($customer['email']) ?></td>
                        <td><?= htmlspecialchars($customer['phone'] ?? '') ?></td>
                        <td><?= htmlspecialchars($customer['address'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Klientu saraksts pagaidām ir tukšs.</p>
    <?php endif; ?>

    <p><a href="../dashboard.php">Atgriezties vadības panelī</a></p>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>