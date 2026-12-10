<?php
// Pieslēdzam datubāzi
require __DIR__ . '/config/database.php';

// Mainīgie paziņojumiem
$errors = [];
$success = "";

// Pārbaudām, vai forma ir nosūtīta
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Iegūstam ievadītos datus
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // Pārbaudām vārdu
    if ($name === "") {
        $errors[] = "Ievadi vārdu un uzvārdu!";
    }

    // Pārbaudām e-pastu
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Ievadi pareizu e-pasta adresi!";
    }

    // Pārbaudām paroli
    if (strlen($password) < 8) {
        $errors[] = "Parolei jābūt vismaz 8 simbolus garai!";
    }

    // Pārbaudām paroļu sakritību
    if ($password !== $confirm_password) {
        $errors[] = "Paroles nesakrīt!";
    }

    // Ja kļūdu nav, pārbaudām e-pastu datubāzē
    if (empty($errors)) {

        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errors[] = "Šāds e-pasts jau ir reģistrēts!";
        } else {

            // Droši izveidojam paroles hash
            $password_hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Saglabājam jauno lietotāju
            $sql = "INSERT INTO users (name, email, password, role)
                    VALUES (?, ?, ?, 'customer')";

            $stmt = $db->prepare($sql);

            try {
                $stmt->execute([
                    $name,
                    $email,
                    $password_hash
                ]);

                $success = "Reģistrācija veiksmīga! Tagad vari pieslēgties.";

            } catch (PDOException $e) {
                $errors[] = "Reģistrāciju neizdevās pabeigt. Mēģini vēlreiz.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reģistrācija</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>Datoru remonta sistēma</h1>
    <p>Lietotāja reģistrācija</p>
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
            <label>Vārds un uzvārds</label><br>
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
            <label>Atkārto paroli</label><br>
            <input type="password" name="confirm_password" required>
        </p>

        <button type="submit">Reģistrēties</button>

    </form>

    <p>
        Jau ir konts?
        <a href="login.php">Pieslēgties</a>
    </p>

    <p>
        <a href="index.php">Atgriezties sākumlapā</a>
    </p>
</main>

</body>
</html>