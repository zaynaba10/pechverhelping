<?php
// Zet bovenaan elke beveiligde pagina:
//   require_once __DIR__ . '/includes/auth.php';
//   checkLogin(['klant']);                 // alleen klanten
//   checkLogin(['depanneur', 'admin']);    // dépanneurs én admins
//   checkLogin();                          // iedereen die ingelogd is

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function checkLogin(array $rollen = []): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
    if (!empty($rollen) && !in_array($_SESSION['rol'], $rollen)) {
        header('Location: dashboard.php');
        exit;
    }
}
