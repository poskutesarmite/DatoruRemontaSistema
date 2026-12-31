
<?php
ob_start();

session_start();

require __DIR__ . '/config/database.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Meklējam lietotāju datubāzē
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Pārbaudām paroli
    if ($user && password_verify($password, $user["password"])) {

        // Atjaunojam sesijas ID
        session_regenerate_id(true);

        // Saglabājam lietotāja informāciju sesijā
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        $_SESSION["user_role"] = $user["role"];

        // Pārejam uz lietotāja paneli
        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Nepareizs e-pasts vai parole!";
    }
}
?>

<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pieslēgšanās | Datoru Remonta Centrs</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="login-lapa">

    <nav class="login-nav">
        <a href="index.php" class="sakums-logo">
            <span>PC</span> Remonta Centrs
        </a>

        <a href="index.php" class="login-atpakal">
            ← Sākumlapa
        </a>
    </nav>

    <main class="login-konteiners">

        <div class="login-kartite">

            <div class="login-ikona">🔐</div>

            <p class="login-mazais-virsraksts">
                LIETOTĀJA PIEKĻUVE
            </p>

            <h1>Pieslēgties sistēmai</h1>

            <p class="login-apraksts">
                Ievadi savu e-pasta adresi un paroli,
                lai piekļūtu datoru remonta sistēmai.
            </p>

            <?php if ($error !== ""): ?>
                <div class="login-kluda">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="login-forma">

                <div class="login-lauks">
                    <label for="email">E-pasta adrese</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Ievadi e-pasta adresi"
                        required
                    >
                </div>

                <div class="login-lauks">
                    <label for="password">Parole</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Ievadi paroli"
                        required
                    >
                </div>

                <button type="submit" class="login-poga">
                    Pieslēgties →
                </button>

            </form>

            <div class="login-registresanas">
                Nav konta?
                <a href="register.php">Reģistrēties</a>
            </div>

        </div>

        <p class="login-apaksraksts">
            © 2026 Datoru Remonta Centrs
        </p>

    </main>

</div>

</body>
</html>