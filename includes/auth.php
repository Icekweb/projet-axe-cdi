<?php
// auth.php — Tout ce qui concerne la connexion (la "session").
// La session, c'est la mémoire du serveur : elle permet de se souvenir
// QUI est connecté pendant qu'on navigue de page en page.

// On démarre la session, mais une seule fois (sinon PHP râle).
// session_status() nous dit si elle est déjà lancée ou pas.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Petite fonction qui répond : "est-ce qu'on est connecté ?"
// On considère qu'on l'est si on a un user_id rangé dans la session.
function estConnecte() {
    return isset($_SESSION['user_id']);
}

// On met cette fonction tout en haut des pages privées.
// Si la personne n'est PAS connectée, on la renvoie direct vers le login.
// (C'est l'exigence : impossible d'utiliser l'appli sans être connecté.)
function exigerConnexion() {
    if (!estConnecte()) {
        header('Location: login.php'); // on redirige
        exit;                          // et on stoppe le reste de la page
    }
}
