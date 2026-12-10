<?php
require __DIR__ . '/config/database.php';

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // Parbaudam varda ievadi
    if ($name === "") {
        $errors[] = "Ievadi vardu un uzvardu!";
    }

    // Parbaudam e-pasta adresi
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Ievadi pareizu e-pasta adresi!";
    }

    // Parbaudam paroles garumu
    if (strlen($password) < 8) {
        $errors[] = "Parolei jabut vismaz 8 simbolus garai!";
    }

    // Parbaudam paroļu sakritibu
    if ($password !== $confirm_password) {
        $errors[] = "Paroles nesakrīt!";
    }

    if (empty($errors)) {

        try {
            // Parbaudam, vai e-pasts jau eksiste
            $sql = "SELECT id FROM users WHERE email = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$email]);

            if ($stmt->fetch()) {
                $errors[] = "Sads e-pasts jau ir registrēts!";
            } else {

                // Sakam datubazes transakciju
                $db->beginTransaction();

                // Izveidojam paroles hash
                $password_hash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Saglabajam lietotaju
                $sql = "INSERT INTO users (name, email, password, role)
                        VALUES (?, ?, ?, 'customer')";

                $stmt = $db->prepare($sql);
                $stmt->execute([
                    $name,
                    $email,
                    $password_hash
                ]);

                // Iegustam jaunizveidota lietotaja ID
                $userId = $db->lastInsertId();

                // Izveidojam klienta ierakstu
                $sql = "INSERT INTO customers (user_id)
                        VALUES (?)";

                $stmt = $db->prepare($sql);
                $stmt->execute([$userId]);

                // Apstiprinam abas darbibas
                $db->commit();

                $success = "Registracija veiksmiga! Tagad vari pieslegties.";
            }

        } catch (PDOException $e) {

            // Ja rodas kluda, atcelam izmainas
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            $errors[] = "Registraciju neizdevas pabeigt. Megini velreiz.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registracija</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>Datoru remonta sistema</h1>
    <p>Lietotaja registracija</p>
</header>

<main>
    <h2>Izveidot kontu</h2>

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
            <label>Vards un uzvards</label><br>
            <input type="text" name="name" required>
        </p>

        <p>
            <label>E-pasta adrese</label><br>
            <input type="email" name="email" required>
        </p>

        <p>
            <label>Parole</label><br>
            <input type="password" name="password" required>
        </p>

        <p>
            <label>Atkarto paroli</label><br>
            <input type="password" name="confirm_password" required>
        </p>

        <button type="submit">Registrēties</button>

    </form>

    <p>
        Jau ir konts?
        <a href="login.php">Pieslegties</a>
    </p>

    <p>
        <a href="index.php">Atgriezties sakumlapa</a>
    </p>
</main>

</body>
</html>