document.addEventListener('DOMContentLoaded', () => {

  const toggle = document.getElementById('menu-toggle');
  const nav = document.getElementById('navigation');

  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const ouvert = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', ouvert ? 'true' : 'false');
    });
  }

  const select = document.getElementById('abonnement');
  const prix = document.getElementById('prix-selectionne');

  if (select && prix) {
    const afficherPrix = () => {
      if (select.value === '') {
        prix.textContent = '';
      } else {
        const option = select.options[select.selectedIndex];
        prix.textContent = 'Abonnement sélectionné : ' + option.textContent;
      }
    };

    select.addEventListener('change', afficherPrix);
    afficherPrix();
  }

  const formulaire = document.getElementById('form-inscription');

  if (formulaire) {
    formulaire.addEventListener('submit', (event) => {
      const age = Number(formulaire.elements.age.value);

      if (!Number.isInteger(age) || age < 16 || age > 100) {
        event.preventDefault();
        alert("L'âge doit être compris entre 16 et 100 ans.");
      }
    });
  }

});