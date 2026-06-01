# Projet d'axe CDI — Collection de cartes (League of Legends)

Un site pour collectionner des cartes de champions. Les données viennent de
l'API en ligne **Data Dragon** de Riot Games (gratuite, sans clé).

## Fonctionnalités

- Inscription / connexion (le site est inaccessible sans être connecté)
- Galerie : toutes les cartes classées par maison (classe du champion)
- Filtres par maison + changement de couleur du site + bouton de remise à zéro
- Bouton « Ouvrir un booster » : 5 cartes aléatoires, une fois toutes les 24h
- Page profil : les cartes que l'on possède
- Page de détail d'une carte : `carte.php?id=Aatrox`
- Sauvegarde de l'e-mail de connexion dans le `localStorage`
- Page d'accueil : hero animé, carrousel (Swiper), effet 3D (GSAP), vidéo

## Faire fonctionner le site (PHP + MySQL)

Il faut **PHP** et **MySQL** : le plus simple est d'utiliser **Laragon** ou **XAMPP**.

1. Placer le dossier dans `www` (Laragon) ou `htdocs` (XAMPP).
2. Lancer Apache et MySQL.
3. Importer `schema.sql` dans phpMyAdmin (crée la base `lol_cartes` et ses tables).
4. Vérifier les identifiants MySQL dans `includes/db.php` (par défaut : `root`, mot de passe vide).
5. Ouvrir `http://localhost/cartes/register.php` pour créer un compte.

> Remarque : ce site utilise PHP, il ne peut donc pas tourner sur GitHub Pages
> (qui ne sert que des fichiers statiques). GitHub sert ici à sauvegarder le code.

## Structure

```
index.php        Accueil (hero + carrousel + vidéo)
login.php        Connexion
register.php     Inscription
logout.php       Déconnexion
profile.php      Profil (cartes possédées)
carte.php        Détail d'une carte (?id=...)
booster.php      Ouverture d'un booster
galerie.php      Galerie : toutes les cartes par maison + filtres
schema.sql       Base de données
includes/        db.php, auth.php, header.php, footer.php
assets/css/      style.css
assets/js/       api.js, home.js, hero.js, profile.js, detail.js, login.js
```

## Données

- **carte** = champion
- **maison** = classe du champion (Combattant, Mage, Assassin, Tireur, Soutien, Tank)
- Les données (nom, classe, titre, image, histoire) viennent de Data Dragon.
