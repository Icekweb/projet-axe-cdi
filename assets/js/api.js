// api.js — La "boîte à outils" du site. Toutes les fonctions pour aller chercher
// les cartes sur l'API en ligne et pour fabriquer les cartes en HTML sont ici.
// Comme ça les autres fichiers JS n'ont qu'à appeler ces fonctions.
//
// La source des données c'est Data Dragon : la base officielle et gratuite de Riot,
// pas besoin de clé API et on peut l'appeler directement depuis le navigateur.

const DDRAGON = 'https://ddragon.leagueoflegends.com'; // l'adresse de base de l'API
const LOCALE  = 'fr_FR';                               // la langue (français)

// Nos "maisons" = les classes de champions. Pour chacune : un nom FR et une couleur.
// Cette couleur sert pour le filtre, les badges, le liseré des cartes, etc.
const MAISONS = {
    'Fighter':  { nom: 'Combattant', couleur: '#c0392b' }, // rouge
    'Mage':     { nom: 'Mage',       couleur: '#2980b9' }, // bleu
    'Assassin': { nom: 'Assassin',   couleur: '#8e44ad' }, // violet
    'Marksman': { nom: 'Tireur',     couleur: '#27ae60' }, // vert
    'Support':  { nom: 'Soutien',    couleur: '#f39c12' }, // orange
    'Tank':     { nom: 'Tank',       couleur: '#16a085' }  // turquoise
};

let VERSION = null;       // la version du jeu (on la récupère une seule fois)
let CACHE_CARTES = null;  // on garde la liste des cartes en mémoire pour pas la redemander

// Récupère la dernière version du jeu (ex : "16.11.1").
// Les URLs de l'API ont besoin de ce numéro de version.
async function getVersion() {
    if (VERSION) return VERSION;                 // déjà connue ? on la renvoie direct
    const reponse = await fetch(DDRAGON + '/api/versions.json');
    const versions = await reponse.json();       // c'est une liste de versions
    VERSION = versions[0];                        // la 1re est la plus récente
    return VERSION;
}

// Récupère TOUTES les cartes (tous les champions) sous forme de tableau.
async function getToutesLesCartes() {
    if (CACHE_CARTES) return CACHE_CARTES;        // déjà chargées ? on réutilise (plus rapide)
    const v = await getVersion();
    const reponse = await fetch(`${DDRAGON}/cdn/${v}/data/${LOCALE}/champion.json`);
    const data = await reponse.json();
    // L'API renvoie un objet { Aatrox: {...}, Ahri: {...} }, on le transforme en tableau.
    CACHE_CARTES = Object.values(data.data);
    return CACHE_CARTES;
}

// Récupère UNE seule carte en détail (avec l'histoire "lore" en plus) grâce à son id.
async function getCarte(id) {
    const v = await getVersion();
    const reponse = await fetch(`${DDRAGON}/cdn/${v}/data/${LOCALE}/champion/${id}.json`);
    const data = await reponse.json();
    return data.data[id];
}

// Donne l'URL de la petite image (l'icône ronde) d'un champion.
function imageCarte(champion) {
    return `${DDRAGON}/cdn/${VERSION}/img/champion/${champion.image.full}`;
}

// Donne l'URL de la grande image (le "splash art") d'un champion.
function splashCarte(id) {
    return `${DDRAGON}/cdn/img/champion/splash/${id}_0.jpg`;
}

// Fabrique le HTML d'une carte. Sert sur l'accueil (galerie) ET sur le profil.
// Une carte = un lien <a> cliquable qui mène vers la page de détail.
function creerCarte(champion) {
    const maison = champion.tags[0]; // la 1re classe du champion, ex : 'Mage'
    // On va chercher son nom FR + sa couleur. Le "|| {...}" est une sécurité au cas où.
    const infosMaison = MAISONS[maison] || { nom: maison, couleur: '#888' };

    const lien = document.createElement('a');
    lien.className = 'carte';
    lien.href = 'carte.php?id=' + champion.id;     // clic -> page de détail de ce champion
    lien.dataset.maison = maison;                  // on marque sa maison (utile pour le filtre)
    lien.style.setProperty('--c', infosMaison.couleur); // on injecte la couleur de la maison
    lien.innerHTML = `
        <img src="${imageCarte(champion)}" alt="${champion.name}">
        <h3>${champion.name}</h3>
        <p class="titre">${champion.title}</p>
        <span class="badge">${infosMaison.nom}</span>
    `;
    return lien;
}

// Affiche une liste de cartes en les rangeant maison par maison, dans un conteneur donné.
function afficherCartes(cartes, conteneur) {
    conteneur.innerHTML = ''; // on vide d'abord (enlève le "Chargement...")

    // On parcourt les maisons dans l'ordre et on fait un bloc par maison.
    for (const cle in MAISONS) {
        const duGroupe = cartes.filter(c => c.tags[0] === cle); // les cartes de cette maison
        if (duGroupe.length === 0) continue;                    // aucune ? on passe

        const section = document.createElement('section');
        section.className = 'maison-section';
        section.dataset.maison = cle; // on marque la section (le filtre cache des sections entières)
        section.innerHTML = `<h2 style="color:${MAISONS[cle].couleur}">${MAISONS[cle].nom}</h2>`;

        // La grille flex qui contient les cartes de cette maison.
        const grille = document.createElement('div');
        grille.className = 'grille';
        duGroupe.forEach(c => grille.appendChild(creerCarte(c)));

        section.appendChild(grille);
        conteneur.appendChild(section);
    }
}
