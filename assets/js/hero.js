// hero.js — Tout ce qui anime le hero : le fond qui change, l'effet 3D du titre,
// et le carrousel Swiper de la page d'accueil.

document.addEventListener('DOMContentLoaded', async () => {
    initEffet3D(); // l'effet 3D du titre (présent sur tous les heros)

    // Le fond animé et le carrousel ont besoin des données de l'API.
    // On ne les charge que si la page contient vraiment ces éléments
    // (la galerie a un hero mais ni carrousel ni fond animé, donc on s'arrête là).
    const aBesoinDeDonnees = document.querySelector('.monCarrousel') || document.querySelector('.hero-bg');
    if (!aBesoinDeDonnees) return;

    const cartes = await getToutesLesCartes();
    initFondRotatif(cartes); // le fond du hero qui change tout seul
    initCarrousel(cartes);   // le carrousel "à la une"
});

// ===== Le fond du hero qui change automatiquement de champion =====
function initFondRotatif(cartes) {
    const fond = document.querySelector('.hero-tilt .hero-bg');
    if (!fond) return; // pas de fond animé sur cette page

    // On tire 6 champions au hasard pour le diaporama (on mélange puis on coupe à 6).
    const choix = [...cartes].sort(() => Math.random() - 0.5).slice(0, 6).map(c => c.id);
    let index = 0;

    // Petite fonction qui met l'image d'un champion en fond.
    function appliquer(id) {
        // Image du champion + un voile sombre par-dessus pour qu'on lise bien le titre.
        fond.style.backgroundImage =
            `linear-gradient(rgba(14,16,21,0.45), rgba(14,16,21,0.85)), url('${splashCarte(id)}')`;
    }

    appliquer(choix[0]); // on met tout de suite le premier fond

    // Toutes les 6 secondes : on fait disparaître (fondu), on change l'image, on réaffiche.
    setInterval(() => {
        fond.style.opacity = '0';
        setTimeout(() => {
            index = (index + 1) % choix.length; // champion suivant (et on revient à 0 à la fin)
            appliquer(choix[index]);
            fond.style.opacity = '1';
        }, 800); // 800ms = la durée du fondu défini dans le CSS de .hero-bg
    }, 6000);
}

// ===== L'effet 3D : le titre s'incline en suivant la souris (avec GSAP) =====
function initEffet3D() {
    const hero = document.querySelector('.hero-tilt');
    // Si pas de hero sur la page, ou si GSAP n'est pas chargé, on ne fait rien.
    if (!hero || typeof gsap === 'undefined') return;

    // On donne de la "perspective" au conteneur, sinon la 3D ne se voit pas.
    gsap.set('.hero-tilt', { perspective: 650 });

    // quickTo = des fonctions toutes prêtes pour animer en douceur chaque propriété.
    const rotX = gsap.quickTo('.reveal-text', 'rotationX', { ease: 'power3' });
    const rotY = gsap.quickTo('.reveal-text', 'rotationY', { ease: 'power3' });
    const transX = gsap.quickTo('.reveal-text', 'x', { ease: 'power3' });
    const transY = gsap.quickTo('.reveal-text', 'y', { ease: 'power3' });

    // Quand on bouge la souris sur le hero, on incline le titre selon la position.
    hero.addEventListener('pointermove', (e) => {
        rotX(gsap.utils.interpolate(15, -15, e.y / window.innerHeight));
        rotY(gsap.utils.interpolate(-15, 15, e.x / window.innerWidth));
        transX(gsap.utils.interpolate(-30, 30, e.x / window.innerWidth));
        transY(gsap.utils.interpolate(-30, 30, e.y / window.innerHeight));
    });

    // Quand la souris part, on remet le titre droit.
    hero.addEventListener('pointerleave', () => {
        rotX(0); rotY(0); transX(0); transY(0);
    });
}

// ===== Le carrousel Swiper : 8 champions au hasard avec leur grande image =====
function initCarrousel(cartes) {
    const wrapper = document.querySelector('.monCarrousel .swiper-wrapper');
    if (!wrapper) return; // pas de carrousel sur cette page

    // On tire 8 champions au hasard.
    const melange = [...cartes].sort(() => Math.random() - 0.5).slice(0, 8);

    // On crée une slide par champion (l'image renvoie vers sa page de détail).
    melange.forEach(c => {
        const slide = document.createElement('div');
        slide.className = 'swiper-slide';
        slide.innerHTML = `
            <a href="carte.php?id=${c.id}">
                <img src="${splashCarte(c.id)}" alt="${c.name}">
                <span class="slide-nom">${c.name}</span>
            </a>
        `;
        wrapper.appendChild(slide);
    });

    // On lance Swiper SEULEMENT après avoir ajouté les slides (sinon il ne les voit pas).
    new Swiper('.monCarrousel', {
        slidesPerView: 1,   // une seule image visible à la fois
        spaceBetween: 0,
        loop: true,         // boucle infinie
        autoHeight: true,   // la hauteur s'adapte à l'image (donc affichée en entier)
        navigation: {       // les flèches gauche/droite
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev'
        },
        pagination: {       // les petits points cliquables
            el: '.swiper-pagination',
            clickable: true
        }
    });
}
