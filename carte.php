<?php
// carte.php — La page de détail d'UNE carte. On arrive ici en cliquant sur une carte.
// L'id du champion est passé dans l'URL, exemple : carte.php?id=Aatrox
require __DIR__ . '/includes/auth.php';
exigerConnexion(); // page privée

// On récupère l'id depuis l'URL ($_GET). Si y'en a pas, on met une chaîne vide.
$id = $_GET['id'] ?? '';

$titre = 'Détail de la carte';
require __DIR__ . '/includes/header.php';
?>
<main>
    <a href="index.php" class="retour">← Retour à la collection</a>
    <!-- Le JavaScript va remplir cet article avec les infos du champion -->
    <article id="detail"></article>
</main>

<!-- On passe l'id du PHP au JavaScript, qui ira chercher les détails sur l'API -->
<script>const ID_CARTE = <?= json_encode($id) ?>;</script>
<script src="assets/js/api.js"></script>
<script src="assets/js/detail.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
