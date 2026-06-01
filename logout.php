<?php
// logout.php — La déconnexion.
// On efface la session (le serveur oublie qui on était), puis on retourne au login.
require __DIR__ . '/includes/auth.php';
session_destroy();              // on détruit la session
header('Location: login.php');  // retour à la page de connexion
exit;
