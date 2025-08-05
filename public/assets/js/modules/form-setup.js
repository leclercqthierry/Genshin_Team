import { FormValidator } from "./form-validator.js";

/**
 * Initialise la validation et la soumission d'un formulaire HTML.
 *
 * @param {Object} options - Les options de configuration du formulaire.
 * @param {string} options.formSelector - Sélecteur CSS du formulaire à cibler.
 * @param {string} options.inputName - Nom de l'input à valider.
 * @param {string} options.actionEdit - Valeur à définir dans l'attribut `data-action` du formulaire si la validation réussit.
 * @param {Array<Function>} options.rules - Tableau de fonctions de validation. Chaque fonction reçoit (inputName, inputValue, validator).
 */
export function setupForm({ formSelector, inputName, actionEdit, rules }) {
    const validator = new FormValidator();

    const form = document.querySelector(formSelector);
    const input = form?.querySelector(`input[name="${inputName}"]`);
    const errorBox = input?.nextElementSibling;

    form?.addEventListener("submit", (e) => {
        e.preventDefault();

        rules.forEach((ruleFn) => {
            ruleFn(inputName, input.value.trim(), validator);
        });

        const errors = validator.getErrors();
        const error = errors[inputName] || "";

        if (errorBox) {
            errorBox.textContent = error;
        }

        if (!validator.hasErrors()) {
            form.dataset.action = actionEdit;
            form.submit(); // ou déclenche logique JS
        }
    });
}
