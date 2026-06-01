<?php
// header.php — Le haut de page commun à TOUTES les pages.
// Il ouvre le <html>, le <head> et la barre de navigation.
// Du coup on l'écrit une seule fois ici au lieu de le recopier partout.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <!-- Pour que le site s'affiche bien sur téléphone -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Le titre de l'onglet : chaque page met sa propre variable $titre -->
    <title><?= isset($titre) ? htmlspecialchars($titre) : 'Mes Cartes' ?></title>
    <!-- Notre feuille de style principale -->
    <link rel="stylesheet" href="assets/css/style.css">
    <?php
        // Certaines pages ont besoin d'un CSS en plus (ex : la page d'accueil
        // charge le CSS de Swiper). Elles le mettent dans $head_extra.
        if (isset($head_extra)) echo $head_extra;
    ?>
</head>
<body>
    <!-- La barre de navigation en haut (rangée en ligne grâce au flex) -->
    <header class="entete">
        <a href="index.php" class="logo">⚔️ Mes Cartes</a>
        <nav class="nav-liens">
            <?php if (isset($_SESSION['user_id'])): // les liens n'apparaissent que si on est connecté ?>
                <a href="index.php">Accueil</a>
                <a href="profile.php">Mon profil</a>
                <a href="galerie.php">Galerie</a>
                <!-- On affiche l'e-mail de la personne connectée -->
                <span class="user"><?= htmlspecialchars($_SESSION['email']) ?></span>
                <a href="logout.php" class="deconnexion">Déconnexion</a>
            <?php endif; ?>
        </nav>
    </header>
