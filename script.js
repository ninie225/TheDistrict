const buttons = document.querySelectorAll('.buttons button');
const cards = document.querySelectorAll('.cardDishes .card');

// Fonction pour afficher les plats selon la catégorie
function showCategory(category) {
    cards.forEach(card => {
        if (card.getAttribute('data-category') === category) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });

    // Gérer l'état actif des boutons
    buttons.forEach(btn => btn.classList.remove('active'));
    const activeBtn = document.querySelector(`.buttons button[data-category='${category}']`);
    if (activeBtn) {
        activeBtn.classList.add('active');
    }
}

// Ajouter les événements sur les boutons
buttons.forEach(button => {
    button.addEventListener('click', () => {
        const category = button.getAttribute('data-category');
        showCategory(category);
    });
});

// Affiche directement "asiatique" au chargement
document.addEventListener('DOMContentLoaded', () => {
    showCategory('asiatique');
});
