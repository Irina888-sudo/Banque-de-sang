const recherche = document.getElementById('recherche');

if (recherche) {
    const formulaire = recherche.closest('form');
    let delai;

    recherche.addEventListener('input', () => {
        clearTimeout(delai);

        delai = setTimeout(() => {
            formulaire.requestSubmit();
        }, 500);
    });
}