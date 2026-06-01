<?php
// galerie.php — La page "Galerie". Elle montre TOUTES les cartes, rangées par maison,
// avec les filtres en haut (c'est ici qu'on retrouve toute la collection).
require __DIR__ . '/includes/auth.php';
exigerConnexion(); // page privée

$titre = 'Galerie';
require __DIR__ . '/includes/header.php';
?>
<!-- Le hero de la galerie (même style que l'accueil, mais avec un fond fixe en CSS) -->
<section class="hero-tilt galerie-hero">
    <div class="reveal-text">Tous les champions</div>
</section>

<main>
    <h2 class="section-titre">Toutes les cartes</h2>
    <!-- La barre des filtres (la liste des maisons) est créée par le JS -->
    <nav id="filtres" class="filtres" aria-label="Filtres par maison"></nav>
    <!-- Et c'est aussi le JS qui remplit cette div avec les cartes -->
    <div id="cartes"></div>
</main>

<!-- GSAP sert juste pour l'effet 3D du titre du hero -->
<script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/gsap.min.js"></script>
<script src="assets/js/api.js"></script>
<script src="assets/js/home.js"></script> <!-- gère les filtres + l'affichage des cartes -->
<script src="assets/js/hero.js"></script> <!-- gère l'effet 3D du hero -->
<?php require __DIR__ . '/includes/footer.php'; ?>
