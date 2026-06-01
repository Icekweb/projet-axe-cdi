// home.js — Gère la page Galerie : afficher les cartes + le système de filtres par maison.
// (Le nom est resté "home" car au début c'était sur la page d'accueil.)

document.addEventListener('DOMContentLoaded', async () => {
    // Quand la page est prête, on récupère les deux zones qui nous intéressent.
    const barreFiltres = document.getElementById('filtres'); // où on met les boutons de filtre
    const conteneur    = document.getElementById('cartes');  // où on met les cartes

    // 1) On construit la barre de filtres (un bouton par maison).
    //    Le 1er bouton "Toutes les maisons" sert à remettre le filtre à zéro.
    barreFiltres.appendChild(creerBouton('Toutes les maisons', null));
    for (const cle in MAISONS) {
        barreFiltres.appendChild(creerBouton(MAISONS[cle].nom, cle));
    }

    // 2) On va chercher toutes les cartes sur l'API, puis on les affiche.
    conteneur.innerHTML = '<p class="chargement">Chargement des cartes…</p>';
    const cartes = await getToutesLesCartes();
    afficherCartes(cartes, conteneur);

    // ----- Fonctions internes -----

    // Crée un bouton de filtre. "maison" vaut null pour le bouton "Toutes".
    function creerBouton(texte, maison) {
        const bouton = document.createElement('button');
        bouton.className = 'btn-filtre';
        bouton.textContent = texte;
        if (maison) {
            // On colore le bouton avec la couleur de sa maison.
            bouton.style.setProperty('--c', MAISONS[maison].couleur);
        }
        // Au clic, on lance le filtre sur cette maison.
        bouton.addEventListener('click', () => filtrer(maison));
        return bouton;
    }

    // Filtre l'affichage selon la maison choisie (ou tout afficher si maison = null).
    function filtrer(maison) {
        // On change la couleur d'accent du site (variable CSS --accent).
        // Du coup la nav, les titres, etc. prennent la couleur de la maison choisie.
        const couleur = maison ? MAISONS[maison].couleur : '#c89b3c'; // doré par défaut
        document.documentElement.style.setProperty('--accent', couleur);

        // On montre seulement la section de la maison choisie, on cache les autres.
        document.querySelectorAll('.maison-section').forEach(section => {
            const visible = !maison || section.dataset.maison === maison;
            section.style.display = visible ? '' : 'none';
        });
    }
});
