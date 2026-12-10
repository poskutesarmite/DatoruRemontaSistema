
<?php
session_start();

// Pārbaudām, vai lietotājs ir pieslēdzies
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Pieslēdzamies datubāzei
require __DIR__ . '/../config/database.php';

// Atļautie remonta statusi
$allowedStatuses = [
    "Jauns",
    "Diagnostikā",
    "Remontā",
    "Pabeigts",
    "Izsniegts klientam"
];

// Iegūstam pieteikuma ID un jauno statusu
$requestId = (int)($_POST['request_id'] ?? 0);
$newStatus = trim($_POST['status'] ?? "");

// Pārbaudām datus
if ($requestId <= 0 || !in_array($newStatus, $allowedStatuses, true)) {
    die("Nederīgi pieteikuma dati!");
}

// Pārbaudām, vai pieteikums eksistē
$check = $db->prepare(
    "SELECT id FROM repair_requests WHERE id = ?"
);
$check->execute([$requestId]);

if (!$check->fetch()) {
    die("Remonta pieteikums nav atrasts!");
}

// Atjaunojam statusu
$sql = "UPDATE repair_requests
        SET status = ?
        WHERE id = ?";

$stmt = $db->prepare($sql);
$stmt->execute([$newStatus, $requestId]);

// Atgriežamies remonta pieteikumu lapā
header("Location: index.php");
exit;