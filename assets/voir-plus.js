
document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('voir-plus-btn'); // Récupère le bouton "Voir plus" dans le DOM
            if (!btn) return; // Si le bouton n'existe pas sur la page, on arrête

            const productLimit = 8; // Nombre de produits à afficher à chaque clic sur "Voir plus"

            btn.addEventListener('click', function () {
                // Sélectionne toutes les cartes produits cachées (avec la classe 'hidden') dans la grille
                const hidden = document.querySelectorAll('#produits-grid .produit-card.hidden');
                // Affiche les produits un par un, max 8 par clic (ou moins s'il en reste moins de 8)
                for (let i = 0; i < Math.min(productLimit, hidden.length); i++) {
                    hidden[i].classList.remove('hidden'); // Retire la classe 'hidden'
                }

                // S'il ne reste plus aucun produit caché
                if (document.querySelectorAll('#produits-grid .produit-card.hidden').length === 0) {
                    btn.remove(); // Supprime le bouton "Voir plus" du DOM
                }
            });
        });


        