<?php
// db.php — Ici on se connecte à la base de données MySQL.
// C'est ce fichier qui crée la variable $pdo, et toutes les autres pages
// s'en servent pour parler à la base (lire/écrire les users et les cartes).
// Si ta config MySQL est différente, c'est juste ces 4 lignes à changer.

$host   = 'localhost';   // le serveur, en local c'est toujours localhost
$dbname = 'lol_cartes';  // le nom de notre base (créée avec schema.sql)
$user   = 'root';        // l'utilisateur par défaut (XAMPP / Laragon)
$pass   = '';            // le mot de passe par défaut est vide

try {
    // On crée la connexion PDO. Le "charset=utf8mb4" c'est pour bien gérer
    // les accents et les emojis sans avoir de caractères bizarres.
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass
    );
    // On dit à PDO de balancer une erreur dès qu'un truc SQL plante.
    // Comme ça on voit le problème tout de suite au lieu d'un bug silencieux.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Si la connexion échoue (MySQL pas lancé, mauvais mot de passe...),
    // on arrête tout et on affiche le message d'erreur.
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
