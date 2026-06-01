<?php
// profile.php — La page "Mon profil" : elle montre les cartes qu'on possède.
require __DIR__ . '/includes/auth.php';
exigerConnexion(); // page privée
require __DIR__ . '/includes/db.php';

$userId = $_SESSION['user_id'];

// On va chercher dans la base les cartes de cet utilisateur.
// DISTINCT = on enlève les doublons (si on a tiré 2 fois la même carte,
// pas la peine de l'afficher 2 fois).
$stmt = $pdo->prepare('SELECT DISTINCT champion_id FROM collection WHERE user_id = ?');
$stmt->execute([$userId]);
$mesCartes = $stmt->fetchAll(PDO::FETCH_COLUMN); // un simple tableau d'ids : ['Ahri', 'Garen', ...]

$titre = 'Mon profil';
require __DIR__ . '/includes/header.php';
?>
<main>
    <h1>Mes cartes</h1>
    <?php if (isset($_GET['msg'])): // message après l'ouverture d'un booster ?>
        <p class="message"><?= htmlspecialchars($_GET['msg']) ?></p>
    <?php endif; ?>

    <!-- C'est le JavaScript qui va remplir cette div avec les cartes -->
    <div id="cartes"></div>
</main>

<!-- On passe la liste des cartes du PHP vers le JavaScript.
     json_encode transforme le tableau PHP en tableau JS utilisable. -->
<script>const MES_CARTES = <?= json_encode($mesCartes) ?>;</script>
<script src="assets/js/api.js"></script>
<script src="assets/js/profile.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
