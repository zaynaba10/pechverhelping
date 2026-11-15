<?php
require_once __DIR__ . '/classes/User.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$fout = '';

if (!empty($_POST)) {
    try {
        $user = User::login($_POST['email'], $_POST['wachtwoord']);

        if ($user === null) {
            // Zeg niet of het e-mailadres of het wachtwoord fout is: dat helpt hackers.
            $fout = 'E-mail of wachtwoord is niet juist.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user->getId();
            $_SESSION['rol'] = $user->getRol();
            $_SESSION['voornaam'] = $user->getVoornaam();

            header('Location: dashboard.php');
            exit;
        }
    } catch (Exception $e) {
        $fout = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inloggen · Pechverhelping</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="kaart">
    <h1>Inloggen</h1>

    <?php if ($fout): ?>
        <p class="fout"><?php echo htmlspecialchars($fout); ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" required
               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">

        <label for="wachtwoord">Wachtwoord</label>
        <input type="password" id="wachtwoord" name="wachtwoord" required>

        <button type="submit">Inloggen</button>
    </form>

    <p>Nog geen lid? <a href="register.php">Registreer je</a></p>
</main>
</body>
</html>
