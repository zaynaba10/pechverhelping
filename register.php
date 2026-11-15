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
        if ($_POST['wachtwoord'] !== $_POST['wachtwoord_herhaal']) {
            throw new Exception('De twee wachtwoorden zijn niet gelijk.');
        }

        $user = new User();
        $user->setVoornaam($_POST['voornaam'])
             ->setAchternaam($_POST['achternaam'])
             ->setEmail($_POST['email'])
             ->setTelefoon($_POST['telefoon'])
             ->setWachtwoord($_POST['wachtwoord']); // rol is standaard 'klant'
        $user->save();

        // Meteen inloggen na registreren
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user->getId();
        $_SESSION['rol'] = $user->getRol();
        $_SESSION['voornaam'] = $user->getVoornaam();

        header('Location: dashboard.php');
        exit;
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
    <title>Registreren · Pechverhelping</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="kaart">
    <h1>Word lid</h1>

    <?php if ($fout): ?>
        <p class="fout"><?php echo htmlspecialchars($fout); ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="voornaam">Voornaam</label>
        <input type="text" id="voornaam" name="voornaam" required
               value="<?php echo htmlspecialchars($_POST['voornaam'] ?? ''); ?>">

        <label for="achternaam">Achternaam</label>
        <input type="text" id="achternaam" name="achternaam" required
               value="<?php echo htmlspecialchars($_POST['achternaam'] ?? ''); ?>">

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" required
               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">

        <label for="telefoon">Telefoon</label>
        <input type="tel" id="telefoon" name="telefoon"
               value="<?php echo htmlspecialchars($_POST['telefoon'] ?? ''); ?>">

        <label for="wachtwoord">Wachtwoord (min. 8 tekens)</label>
        <input type="password" id="wachtwoord" name="wachtwoord" required minlength="8">

        <label for="wachtwoord_herhaal">Herhaal wachtwoord</label>
        <input type="password" id="wachtwoord_herhaal" name="wachtwoord_herhaal" required minlength="8">

        <button type="submit">Registreren</button>
    </form>

    <p>Al een account? <a href="login.php">Log in</a></p>
</main>
</body>
</html>
