// login.js — Garde l'e-mail en mémoire dans le navigateur (localStorage).
// Le but : si on recharge la page (ou si on ferme/rouvre), l'e-mail qu'on était
// en train d'écrire est toujours là, on n'a pas à le retaper.

document.addEventListener('DOMContentLoaded', () => {
    const champEmail = document.getElementById('email');
    if (!champEmail) return; // pas de champ e-mail sur cette page : on ne fait rien

    // Au chargement : on remet l'e-mail qu'on avait sauvegardé la dernière fois.
    const sauvegarde = localStorage.getItem('email');
    if (sauvegarde) {
        champEmail.value = sauvegarde;
    }

    // À chaque touche tapée dans le champ, on enregistre la nouvelle valeur.
    // (localStorage garde l'info même après avoir fermé le navigateur.)
    champEmail.addEventListener('input', () => {
        localStorage.setItem('email', champEmail.value);
    });
});
