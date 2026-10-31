// Écoute tous les clics sur la page (délégation d'événement)
document.addEventListener('click', function (e) {
    
    // Vérifie si l'élément cliqué est un bouton de quantité (+/-) 
    // ou un enfant de celui-ci (ex: une icône à l'intérieur du bouton)
    let btn = e.target.closest('.qty-btn');
    if (!btn) return; // si ce n'est pas un bouton quantité, on arrête ici

    // Récupère le champ input associé à ce bouton (input quantité le plus proche)
    let input = btn.parentElement.querySelector('input[name="quantite"]');
    if (!input) return; // sécurité si l'input n'existe pas

    // Récupère la valeur d'incrémentation/décrémentation depuis l'attribut data-step du bouton
    // (ex: data-step="1" ou data-step="-1")
    let step = parseInt(btn.dataset.step, 10);

    // Récupère la valeur maximale autorisée définie dans l'attribut max de l'input
    let max = parseInt(input.max, 10);

    // Calcule la nouvelle valeur en appliquant le step à la valeur actuelle
    let value = parseInt(input.value, 10) + step;

    // Met à jour l'input uniquement si la nouvelle valeur reste dans les bornes autorisées (1 à max)
    if (value >= 1 && value <= max) {
        input.value = value;
    }
});


















