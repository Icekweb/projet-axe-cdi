<?php
// booster.php — Ouvrir un booster : ça ajoute 5 cartes au hasard à notre collection,
// et c'est dispo une seule fois toutes les 24h. C'est le bouton de la page d'accueil
// qui envoie ici (en POST).
require __DIR__ . '/includes/auth.php';
exigerConnexion(); // page privée : faut être connecté
require __DIR__ . '/includes/db.php';

$userId = $_SESSION['user_id']; // l'id de la personne connectée

// 1) On vérifie le délai de 24h depuis le dernier booster.
//    C'est MySQL qui calcule le temps écoulé (TIMESTAMPDIFF) : comme ça pas de
//    souci de fuseau horaire entre PHP et MySQL (sinon ça donnait 26h au lieu de 24h !).
$stmt = $pdo->prepare('SELECT TIMESTAMPDIFF(SECOND, last_booster, NOW()) FROM users WHERE id = ?');
$stmt->execute([$userId]);
$secondesEcoulees = $stmt->fetchColumn(); // NULL si on n'a encore jamais ouvert de booster

if ($secondesEcoulees !== null && $secondesEcoulees < 24 * 3600) {
    // Pas encore 24h : on calcule combien d'heures il reste à attendre.
    $heures = ceil((24 * 3600 - $secondesEcoulees) / 3600);
    header('Location: index.php?msg=' . urlencode("Prochain booster disponible dans environ $heures h."));
    exit;
}

// 2) On récupère la liste de TOUS les champions depuis l'API en ligne (Data Dragon).
//    D'abord la dernière version du jeu, puis le gros fichier avec tous les champions.
$version = json_decode(file_get_contents('https://ddragon.leagueoflegends.com/api/versions.json'))[0];
$json    = file_get_contents("https://ddragon.leagueoflegends.com/cdn/$version/data/fr_FR/champion.json");
$data    = json_decode($json, true);
$ids     = array_keys($data['data']); // on garde juste les ids, ex : ['Aatrox', 'Ahri', ...]

// 3) On mélange la liste et on prend les 5 premiers : voilà notre tirage au hasard.
shuffle($ids);
$tirage = array_slice($ids, 0, 5);

// 4) On ajoute ces 5 cartes dans la collection de l'utilisateur (une ligne par carte).
$stmt = $pdo->prepare('INSERT INTO collection (user_id, champion_id) VALUES (?, ?)');
foreach ($tirage as $championId) {
    $stmt->execute([$userId, $championId]);
}

// 5) On met à jour la date du dernier booster avec l'heure actuelle (pour relancer les 24h).
$pdo->prepare('UPDATE users SET last_booster = NOW() WHERE id = ?')->execute([$userId]);

// 6) On retourne sur le profil avec un petit message qui dit ce qu'on a gagné.
header('Location: profile.php?msg=' . urlencode('Booster ouvert ! Nouvelles cartes : ' . implode(', ', $tirage)));
exit;
