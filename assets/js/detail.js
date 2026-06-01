// detail.js — Remplit la page de détail d'une carte.
// PHP nous a donné l'id du champion dans la variable globale ID_CARTE.

document.addEventListener('DOMContentLoaded', async () => {
    const conteneur = document.getElementById('detail');

    // Pas d'id dans l'URL ? On ne peut rien afficher.
    if (!ID_CARTE) {
        conteneur.innerHTML = '<p>Carte introuvable.</p>';
        return;
    }

    conteneur.innerHTML = '<p class="chargement">Chargement…</p>';

    // try/catch : si l'API plante ou si l'id n'existe pas, on tombe dans le catch.
    try {
        const c = await getCarte(ID_CARTE); // on récupère le champion en détail
        const maison = c.tags[0];
        const infosMaison = MAISONS[maison] || { nom: maison, couleur: '#c89b3c' };

        // On met la couleur du site à la couleur de la maison de ce champion.
        document.documentElement.style.setProperty('--accent', infosMaison.couleur);

        // On affiche les infos : grande image, nom, titre, maison, et l'histoire (lore).
        conteneur.innerHTML = `
            <img class="splash" src="${splashCarte(c.id)}" alt="${c.name}">
            <div class="infos">
                <h1>${c.name}</h1>
                <p class="titre">${c.title}</p>
                <span class="badge">${infosMaison.nom}</span>
                <p class="lore">${c.lore}</p>
            </div>
        `;
    } catch (e) {
        // Quelque chose s'est mal passé (id inexistant, pas de connexion...).
        conteneur.innerHTML = '<p>Carte introuvable.</p>';
    }
});
