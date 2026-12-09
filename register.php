<?php
declare(strict_types=1);

require_once __DIR__ . '/classes/User.php';

$foutmelding = '';
$voornaam = '';
$achternaam = '';
$email = '';
$telefoon = '';
$succes = ($_GET['success'] ?? null) === '1';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $postValue = static function (string $key): string {
        $value = $_POST[$key] ?? '';
        if (!is_string($value)) {
            throw new InvalidArgumentException('De ingevoerde gegevens zijn ongeldig.');
        }

        return $value;
    };

    try {
        $voornaam = $postValue('voornaam');
        $achternaam = $postValue('achternaam');
        $email = $postValue('email');
        $telefoon = $postValue('telefoon');
        $wachtwoord = $postValue('wachtwoord');

        $gebruiker = (new User())
            ->setVoornaam($voornaam)
            ->setAchternaam($achternaam)
            ->setEmail($email)
            ->setTelefoon($telefoon)
            ->setWachtwoord($wachtwoord);

        if (User::emailExists($gebruiker->getEmail())) {
            throw new InvalidArgumentException('Er bestaat al een account met dit e-mailadres.');
        }

        $gebruiker->save();
        header('Location: register.php?success=1', true, 303);
        exit;
    } catch (InvalidArgumentException $exception) {
        $foutmelding = $exception->getMessage();
    } catch (PDOException $exception) {
        error_log($exception->getMessage());
        $foutmelding = 'Registreren is tijdelijk niet gelukt. Probeer het later opnieuw.';
    }
}

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Klant registreren</title>
</head>
<body>
    <main>
        <h1>Klant registreren</h1>

        <?php if ($succes): ?>
            <p role="status">Je account is aangemaakt.</p>
        <?php endif; ?>

        <?php if ($foutmelding !== ''): ?>
            <p role="alert"><?= $escape($foutmelding) ?></p>
        <?php endif; ?>

        <form action="register.php" method="post">
            <div>
                <label for="voornaam">Voornaam</label>
                <input id="voornaam" name="voornaam" type="text" maxlength="50" required
                       value="<?= $escape($voornaam) ?>">
            </div>
            <div>
                <label for="achternaam">Achternaam</label>
                <input id="achternaam" name="achternaam" type="text" maxlength="50" required
                       value="<?= $escape($achternaam) ?>">
            </div>
            <div>
                <label for="email">E-mailadres</label>
                <input id="email" name="email" type="email" maxlength="100" required
                       value="<?= $escape($email) ?>">
            </div>
            <div>
                <label for="telefoon">Telefoon</label>
                <input id="telefoon" name="telefoon" type="tel" maxlength="20"
                       value="<?= $escape($telefoon) ?>">
            </div>
            <div>
                <label for="wachtwoord">Wachtwoord</label>
                <input id="wachtwoord" name="wachtwoord" type="password" minlength="8" required>
            </div>
            <button type="submit">Account aanmaken</button>
        </form>
    </main>
</body>
</html>
