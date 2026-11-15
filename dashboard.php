<?php
require_once __DIR__ . '/includes/auth.php';
checkLogin(); // iedereen die ingelogd is

$rol = $_SESSION['rol'];
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard · Pechverhelping</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <strong>Pechverhelping</strong>
    <span>Hallo <?php echo htmlspecialchars($_SESSION['voornaam']); ?> (<?php echo htmlspecialchars($rol); ?>)</span>
    <a href="logout.php">Uitloggen</a>
</header>

<main>
    <?php if ($rol === 'klant'): ?>
        <h1>🚗 Mijn dashboard</h1>
        <p>Hier komen je voertuigen, lidmaatschappen en oproepen.</p>
        <!-- Zaynaba: voertuigen + lidmaatschap · Student 2: oproep plaatsen -->

    <?php elseif ($rol === 'depanneur'): ?>
        <h1>🔧 Open oproepen</h1>
        <p>Hier komt de lijst met open oproepen.</p>
        <!-- Student 3 -->

    <?php elseif ($rol === 'admin'): ?>
        <h1>🏢 Beheer</h1>
        <p>Hier komen de overzichten, annuleringen en de winst.</p>
        <!-- Student 4 -->
    <?php endif; ?>
</main>
</body>
</html>
