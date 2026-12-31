
<?php
require __DIR__ . '/config/database.php';

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // Pārbaudām vārda ievadi
    if ($name === "") {
        $errors[] = "Ievadi vārdu un uzvārdu!";
    }

    // Pārbaudām e-pasta adresi
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Ievadi pareizu e-pasta adresi!";
    }

    // Pārbaudām paroles garumu
    if (strlen($password) < 8) {
        $errors[] = "Parolei jābūt vismaz 8 simbolus garai!";
    }

    // Pārbaudām paroļu sakritību
    if ($password !== $confirm_password) {
        $errors[] = "Paroles nesakrīt!";
    }

    if (empty($errors)) {

        try {
            // Pārbaudām, vai e-pasts jau eksistē
            $sql = "SELECT id FROM users WHERE email = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$email]);

            if ($stmt->fetch()) {
                $errors[] = "Šāds e-pasts jau ir reģistrēts!";
            } else {

                // Sākam datubāzes transakciju
                $db->beginTransaction();

                // Izveidojam paroles hash
                $password_hash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Saglabājam lietotāju
                $sql = "INSERT INTO users (name, email, password, role)
                        VALUES (?, ?, ?, 'customer')";

                $stmt = $db->prepare($sql);
                $stmt->execute([
                    $name,
                    $email,
                    $password_hash
                ]);

                // Iegūstam jaunizveidotā lietotāja ID
                $userId = $db->lastInsertId();

                // Izveidojam klienta ierakstu
                $sql = "INSERT INTO customers (user_id)
                        VALUES (?)";

                $stmt = $db->prepare($sql);
                $stmt->execute([$userId]);

                // Apstiprinām abas darbības
                $db->commit();

                $success = "Reģistrācija veiksmīga! Tagad vari pieslēgties.";
            }

        } catch (PDOException $e) {

            // Ierakstām īsto kļūdu Render žurnālā
            error_log("REGISTRACIJAS KLUDA: " . $e->getMessage());

            // Ja rodas kļūda, atceļam izmaiņas
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            $errors[] = "Reģistrāciju neizdevās pabeigt. Mēģini vēlreiz.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reģistrācija | Datoru Remonta Centrs</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="register-lapa">

    <nav class="login-nav">
        <a href="index.php" class="sakums-logo">
            <span>PC</span> Remonta Centrs
        </a>

        <a href="index.php" class="login-atpakal">
            ← Sākumlapa
        </a>
    </nav>

    <main class="register-konteiners">

        <div class="register-kartite">

            <div class="register-ikona">👤</div>

            <p class="login-mazais-virsraksts">
                JAUNA LIETOTĀJA REĢISTRĀCIJA
            </p>

            <h1>Izveidot kontu</h1>

            <p class="login-apraksts">
                Reģistrējies, lai varētu pieteikt datoru remontu
                un sekot līdzi saviem pieteikumiem.
            </p>

            <?php foreach ($errors as $error): ?>
                <div class="register-kluda">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endforeach; ?>

            <?php if ($success !== ""): ?>
                <div class="register-veiksmigs">
                    <?= htmlspecialchars($success) ?>
                    <br><br>
                    <a href="login.php">Pieslēgties sistēmai →</a>
                </div>
            <?php endif; ?>

            <form method="POST" class="login-forma">

                <div class="login-lauks">
                    <label for="name">Vārds un uzvārds</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Ievadi vārdu un uzvārdu"
                        value="<?= htmlspecialchars($_POST["name"] ?? "") ?>"
                        required
                    >
                </div>

                <div class="login-lauks">
                    <label for="email">E-pasta adrese</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Ievadi e-pasta adresi"
                        value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"
                        required
                    >
                </div>

                <div class="login-lauks">
                    <label for="password">Parole</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Vismaz 8 simboli"
                        required
                    >
                </div>

                <div class="login-lauks">
                    <label for="confirm_password">Atkārto paroli</label>
                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        placeholder="Ievadi paroli vēlreiz"
                        required
                    >
                </div>

                <button type="submit" class="login-poga">
                    Reģistrēties →
                </button>

            </form>

            <div class="login-registresanas">
                Jau ir konts?
                <a href="login.php">Pieslēgties</a>
            </div>

        </div>

        <p class="login-apaksraksts">
            © 2026 Datoru Remonta Centrs
        </p>

    </main>

</div>

</body>
</html>