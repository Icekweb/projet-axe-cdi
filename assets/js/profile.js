// profile.js — Affiche, sur la page profil, uniquement les cartes qu'on possède.
// PHP nous a passé la liste de nos cartes dans la variable globale MES_CARTES.

document.addEventListener('DOMContentLoaded', async () => {
    const conteneur = document.getElementById('cartes');

    // Si on n'a aucune carte, on affiche juste un petit message et on s'arrête.
    if (!MES_CARTES || MES_CARTES.length === 0) {
        conteneur.innerHTML = '<p>Vous ne possédez aucune carte. Ouvrez un booster depuis l\'accueil !</p>';
        return;
    }

    // On récupère toutes les cartes de l'API, puis on garde seulement les nôtres.
    conteneur.innerHTML = '<p class="chargement">Chargement de vos cartes…</p>';
    const toutes    = await getToutesLesCartes();
    // includes() vérifie si l'id de la carte fait partie de notre liste MES_CARTES.
    const possedees = toutes.filter(carte => MES_CARTES.includes(carte.id));
    afficherCartes(possedees, conteneur); // même affichage (par maison) que la galerie
});
