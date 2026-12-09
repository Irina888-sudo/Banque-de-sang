const lignes = document.getElementById('lignes')
    || document.getElementById('nouvelles-lignes');
const groupes = JSON.parse(lignes.dataset.groupes);

let index = lignes.id === 'nouvelles-lignes'
    ? lignes.querySelectorAll('.ligne').length
    : 1;

const prefix = lignes.id === 'nouvelles-lignes'
    ? 'nouvelles_lignes'
    : 'lignes';

document.getElementById('ajouter-ligne').addEventListener('click', () => {
    const ligne = document.createElement('div');
    ligne.classList.add('ligne');

    const options = groupes.map(groupe =>
        `<option value="${groupe.id}">${groupe.libelle}</option>`
    ).join('');

    ligne.innerHTML = `
        <label>Groupe sanguin</label>
        <select name="${prefix}[${index}][groupe_sanguin_id]" required>
            ${options}
        </select>

        <label>Quantité (ml)</label>
        <input
            type="number"
            name="${prefix}[${index}][quantite_ml]"
            min="1"
            required
        >
    `;

    lignes.appendChild(ligne);
    index++;
});