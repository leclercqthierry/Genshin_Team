import { FormValidator } from "./form-validator.js";

/**
 * Active la validation en temps réel sur plusieurs champs de formulaire.
 *
 * Cette fonction :
 * - Applique les règles de validation à chaque champ spécifié
 * - Met à jour dynamiquement les messages d'erreur
 * - Active ou désactive le bouton de soumission selon la validité du formulaire
 *
 * @param {Object} options - Options de configuration.
 * @param {string[]} options.inputNames - Liste des noms des inputs à valider.
 * @param {Object<string, Function[]>} options.rules - Objet associant chaque nom d'input à un tableau de fonctions de validation.
 * @param {string} options.submitSelector - Sélecteur CSS du bouton de soumission à désactiver si des erreurs sont présentes.
 */
export function enableRealtimeValidation({
    inputNames,
    rules,
    submitSelector,
}) {
    const submitBtn = document.querySelector(submitSelector);

    function validateAll() {
        const validator = new FormValidator();

        inputNames.forEach((name) => {
            const input = document.querySelector(`input[name="${name}"]`);
            const value = input?.value.trim();
            const touched = input?.dataset.touched === "true";
            const fieldRules = rules[name] || [];

            fieldRules.forEach((ruleFn) => {
                ruleFn(name, value, validator);
            });

            const errors = validator.getErrors();
            const errorMsg = errors[name] || "";
            const errorBox = input?.nextElementSibling;

            if (errorBox) {
                errorBox.textContent = touched ? errorMsg : "";
            }
        });

        submitBtn.disabled = validator.hasErrors();
    }

    inputNames.forEach((name) => {
        const input = document.querySelector(`input[name="${name}"]`);

        if (input) {
            input.addEventListener("input", () => {
                input.dataset.touched = "true";
                validateAll();
            });

            input.addEventListener("focus", () => {
                input.dataset.touched = "true";
                validateAll();
            });
        }
    });

    validateAll();
}
