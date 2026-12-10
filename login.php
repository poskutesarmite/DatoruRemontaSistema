
<?php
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

        // Saglabājam lietotāja informāciju sesijā
        session_regenerate_id(true);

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
    <title>Pieslēgšanās</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>Datoru remonta sistēma</h1>
    <p>Lietotāja pieslēgšanās</p>
</header>

<main>

    <h2>Pieslēgties sistēmai</h2>

    <?php if ($error !== ""): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <p>
            <label>E-pasta adrese</label><br>
            <input type="email" name="email" required>
        </p>

        <p>
            <label>Parole</label><br>
            <input type="password" name="password" required>
        </p>

        <button type="submit">Pieslēgties</button>

    </form>

    <p>
        Nav konta?
        <a href="register.php">Reģistrēties</a>
    </p>

    <p>
        <a href="index.php">Atgriezties sākumlapā</a>
    </p>

</main>

</body>
</html>