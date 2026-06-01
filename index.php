<?php
// index.php — La page d'accueil. Elle contient : le grand hero animé (avec le fond
// qui change tout seul), le bouton booster, le carrousel "à la une" et la vidéo.
require __DIR__ . '/includes/auth.php';
exigerConnexion(); // page privée : il faut être connecté pour la voir

$titre = 'Accueil';
// La page d'accueil utilise la librairie Swiper, donc on ajoute son CSS dans le <head>.
// On passe par $head_extra, que header.php affichera au bon endroit.
$head_extra = '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">';
require __DIR__ . '/includes/header.php';
?>
<!-- Le hero : grande bannière en plein écran.
     .hero-bg = la couche d'image de fond (c'est le JS qui la change toutes les 6s)
     .reveal-text = le gros titre qui s'incline en 3D quand on bouge la souris -->
<section class="hero-tilt">
    <div class="hero-bg"></div>
    <div class="reveal-text">Constituez votre collection de légendes</div>
</section>

<main>
    <section class="hero">
        <!-- Le bouton booster est un formulaire qui envoie vers booster.php (du PHP) -->
        <form method="post" action="booster.php">
            <button type="submit" class="btn-booster">🎁 Ouvrir un booster (5 cartes)</button>
        </form>
        <?php if (isset($_GET['msg'])): // message (ex : "prochain booster dans X h") ?>
            <p class="message"><?= htmlspecialchars($_GET['msg']) ?></p>
        <?php endif; ?>
    </section>

    <!-- Le carrousel : c'est le JS (hero.js) qui ajoute les images dedans -->
    <h2 class="section-titre">À la une</h2>
    <div class="swiper monCarrousel">
        <div class="swiper-wrapper"><!-- les slides sont ajoutées par JS --></div>
        <div class="swiper-button-next"></div>   <!-- flèche suivant -->
        <div class="swiper-button-prev"></div>   <!-- flèche précédent -->
        <div class="swiper-pagination"></div>    <!-- les petits points en bas -->
    </div>

    <!-- La vidéo cinématique, intégrée depuis YouTube -->
    <h2 class="section-titre">Cinématique</h2>
    <div class="video-container">
        <iframe
            src="https://www.youtube.com/embed/e3D7Fj1PsWk"
            title="Salvation (ft. Forts) | For Demacia 2026 Season 1 Cinematic"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen></iframe>
    </div>
</main>

<!-- On charge les librairies externes : Swiper (le carrousel) et GSAP (les animations) -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/gsap.min.js"></script>

<!-- Puis nos propres scripts : api.js (les fonctions) et hero.js (le hero + carrousel) -->
<script src="assets/js/api.js"></script>
<script src="assets/js/hero.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
