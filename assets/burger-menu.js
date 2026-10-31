// Écoute les clics sur toute la page (événement délégué) pour gérer le menu mobile
document.addEventListener('click', function (e) {
    // Si le clic est sur ou dans le bouton burger (#burger-btn)
    if (e.target.closest('#burger-btn')) {
        document.getElementById('mobile-menu').classList.remove('-translate-x-full'); // Affiche le menu en le glissant depuis la gauche (enlève la translation qui le cachait)
        document.getElementById('mobile-overlay').classList.remove('opacity-0', 'pointer-events-none'); // Rend l'overlay visible et cliquable
        document.getElementById('mobile-overlay').classList.add('opacity-100', 'pointer-events-auto'); // Active l'opacité complète et les événements souris sur l'overlay
        return; // Sort de la fonction car l'action est traitée
    }

    // Si le clic est sur le bouton de fermeture OU sur l'overlay (zone sombre derrière le menu)
    if (e.target.closest('#mobile-close-btn') || e.target.closest('#mobile-overlay')) {
        document.getElementById('mobile-menu').classList.add('-translate-x-full'); // Cache le menu en le glissant hors de l'écran vers la gauche
        document.getElementById('mobile-overlay').classList.add('opacity-0', 'pointer-events-none'); // Rend l'overlay invisible et non cliquable
        document.getElementById('mobile-overlay').classList.remove('opacity-100', 'pointer-events-auto'); // Désactive l'opacité et les événements souris
        return; // Sort de la fonction car l'action est traitée
    }

    // Si le clic est sur le bouton de toggle des catégories dans le menu mobile
    let catToggle = e.target.closest('#mobile-cat-toggle');
    if (catToggle) {
        let catList = document.getElementById('mobile-cat-list'); // Récupère la liste des catégories (élément à afficher/masquer)
        let catArrow = document.getElementById('mobile-cat-arrow'); // Récupère la flèche indicateure d'état ouvert/fermé
        let isOpen = !catList.classList.contains('hidden'); // Vérifie si la liste est actuellement visible (pas de classe 'hidden' = ouvert)
        catList.classList.toggle('hidden'); // Bascule l'affichage de la liste (la montre ou la cache)
        catArrow.textContent = isOpen ? '▸' : '▾'; // Change la flèche : ▸ si on ferme, ▾ si on ouvre
    }
});
