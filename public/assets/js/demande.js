const lignes = document.getElementById('lignes');
const groupes = JSON.parse(lignes.dataset.groupes);

let index = 1;

document.getElementById('ajouter-ligne').addEventListener('click', () => {
    const ligne = document.createElement('div');
    ligne.classList.add('ligne');

    const options = groupes.map(groupe =>
        `<option value="${groupe.id}">${groupe.libelle}</option>`
    ).join('');

    ligne.innerHTML = `
        <label>Groupe sanguin</label>
        <select name="lignes[${index}][groupe_sanguin_id]" required>
            ${options}
        </select>

        <label>Quantité (ml)</label>
        <input type="number" name="lignes[${index}][quantite_ml]"
               min="1" required>
    `;

    lignes.appendChild(ligne);
    index++;
});